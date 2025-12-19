<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Card;
use App\Models\Recipient;
use App\Models\Dispute;
/**
 * AdminController handles administrative tasks and routes.
 */

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all users, accounts, and transactions for admin view
            $users = User::all();
            $accounts = Account::all();
            $transactions = Transaction::orderBy('created_at', 'desc')->paginate(10);
            return view('admin.dashboard', compact('users', 'accounts', 'transactions'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    /**
     * Show the admin user management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageUsers(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all users for admin management
            $users = User::all();
            return view('admin.users', compact('users'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }

    }
    /**
     * Show the admin account management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageAccounts(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all accounts for admin management
            $accounts = Account::with('user')->get();
            return view('admin.accounts', compact('accounts'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    /**
     * Show the admin transaction management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageTransactions(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all transactions for admin management
            $transactions = Transaction::orderBy('created_at', 'desc')->paginate(10);
            return view('admin.transactions', compact('transactions'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    /**
     * Show the admin card management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageCards(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all cards for admin management
            $cards = Card::with('user')->get();
            return view('admin.cards', compact('cards'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    /**
     * Show the admin recipient management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageRecipients(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all recipients for admin management
            $recipients = Recipient::with('user')->get();
            return view('admin.recipients', compact('recipients'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    /**
     * Show the admin dispute management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageDisputes(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch all disputes for admin management
            $disputes = Dispute::with('transaction')->orderBy('created_at', 'desc')->paginate(10);
            return view('admin.disputes', compact('disputes'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }

    public function userDetail(Request $request, $id)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Fetch user details by ID
            $user = User::findOrFail($id);
            return view('admin.user-detail', compact('user'));
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    /**
     * Delete a user by ID.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteUser(Request $request, $id)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Find the user by ID and delete
            $user = User::findOrFail($id);
            $user->delete();
            return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    public function approveTransaction(Request $request, $id)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Find the transaction by ID
            $transaction = Transaction::findOrFail($id);
            // Update the transaction status to 'success'
            if($transaction->type == 'credit') {
                // If the transaction is a credit, update the user's account balance
                $account = $transaction->account;
                $account->balance += $transaction->amount;
                $account->save();
            } elseif ($transaction->type == 'debit') {
                // If the transaction is a debit, update the user's account balance
                $account = $transaction->account;
               // $account->balance -= $transaction->amount;
               // $account->save();
            }
            $transaction->update(['status' => 'completed']);
            return redirect()->back()->with('success', 'Transaction approved successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    public function rejectTransaction(Request $request, $id)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Find the transaction by ID
            $transaction = Transaction::findOrFail($id);
            // Update the transaction status to 'rejected'
            $transaction->update(['status' => 'failed']);
            return redirect()->back()->with('success', 'Transaction rejected successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    public function deleteTransaction(Request $request, $id)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Find the transaction by ID and delete
            $transaction = Transaction::findOrFail($id);
            $transaction->delete();
            return redirect()->route('admin.transactions')->with('success', 'Transaction deleted successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    public function fundAccount(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Validate the request data
            $request->validate([
                'account_id' => 'required|exists:accounts,id',
                'amount' => 'required|numeric|min:1',
            ]);

            // Find the account by ID
            $account = Account::findOrFail($request->account_id);
            // Update the account balance
            $account->balance += $request->amount;
            $account->save();

            // Create a new transaction record
            // Transaction::create([
            //     'account_id' => $account->id,
            //     'amount' => $request->amount,
            //     'type' => 'credit',
            //     'status' => 'completed',
            //     'description' => 'Admin funded account'
            // ]);

            return redirect()->back()->with('success', 'Account funded successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    public function removeFund(Request $request)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Validate the request data
            $request->validate([
                'account_id' => 'required|exists:accounts,id',
                'amount' => 'required|numeric|min:1',
            ]);

            // Find the account by ID
            $account = Account::findOrFail($request->account_id);
            // Update the account balance
            $account->balance -= $request->amount;
            $account->save();

            // Create a new transaction record
            // Transaction::create([
            //     'account_id' => $account->id,
            //     'amount' => $request->amount,
            //     'type' => 'debit',
            //     'status' => 'completed',
            //     'description' => 'Admin removed fund from account'
            // ]);

            return redirect()->back()->with('success', 'Fund removed successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    public function deleteRecipient(Request $request, $id)
    {
        // Check if the user is an admin
        if (Auth::user()->is_admin) {
            // Find the recipient by ID and delete
            $recipient = Recipient::findOrFail($id);
            $recipient->delete();
            return redirect()->route('admin.recipients')->with('success', 'Recipient deleted successfully.');
        } else {
            // If not an admin, redirect to the home page or show an error
            return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
        }
    }
    // public function updateTransaction(Request $request, $id)
    // {
    //     // Check if the user is an admin
    //     if (Auth::user()->is_admin) {
    //         // Find the transaction by ID
    //         $transaction = Transaction::findOrFail($id);
    //         // Update the transaction with request data
    //         $transaction->update(['status' =>'sccuess']);
    //         return redirect()->route('admin.transactions')->with('success', 'Transaction updated successfully.');
    //     } else {
    //         // If not an admin, redirect to the home page or show an error
    //         return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
    //     }
    // }



}
