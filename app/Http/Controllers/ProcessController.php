<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Recipient;
use App\Models\User;
use App\Models\Account;
use App\Models\Card;
use App\Models\Transaction;



class ProcessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function addBank(Request $request)
    {

        $currentUser = Auth::user();


         $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'bank_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'bank_code' => 'required|string|max:20',
            'nickname' => 'nullable|string|max:255',

        ]);
        // Check if the bank account already exists for the user
        $existingBank = Recipient::where('user_id', $currentUser->id)
            ->where('account_number', $request->account_number)
            ->where('bank_name', $request->bank_name)
            ->where('type', 'bank_account')
            ->first();
        if ($existingBank) {
            return redirect()->back()->with('message', 'Bank account already exists');
        }
        // Create a new bank account recipient
        $recipient = new Recipient();
        $recipient->user_id = $currentUser->id;
        $recipient->name = isset($request->nickname) ? $request->nickname : $request->name;
        $recipient->email = $request->email;
        $recipient->account_number = $request->account_number;
        $recipient->bank_name = $request->bank_name;
        $recipient->bank_code = $request->bank_code;
        $recipient->type = 'bank_account';
        $recipient->save();

        return redirect()->back()->with('message', 'Bank added successfully');
    }

    public function addRecipient(Request $request)
    {
       $currentUser = Auth::user();
        // Validate the request
        // Ensure either email or username is provided, but not both
        $request->validate([
            'email' => 'required_without:username|email|max:255',
            'username' => 'required_without:email|string|max:255',

        ]);

        $user = User::where('email', $request->email)->orWhere('username', $request->username)->first();

        // Check if the recipient already exists
        $existingRecipient = Recipient::where('user_id', $currentUser->id)
            ->where(function ($query) use ($request) {
                $query->where('email', $request->email);
            })
            ->first();

        if ($existingRecipient) {
            return redirect()->back()->with('message', 'Recipient already exists');
        }

        $userAccount = $user->account ?? null;

        // Create a new recipient
        $recipient = new Recipient();
        $recipient->user_id = $currentUser->id;
        $recipient->email = $request->email;
        $recipient->name = isset($request->nickname) ? $request->nickname : $user->firstname . " " . $user->lastname;
        $recipient->account_number = $userAccount->number ?? null;
        $recipient->type = 'user';
        $recipient->save();



        return redirect()->back()->with('message', 'Recipient added successfully');


        //return response()->json(['message' => 'Recipient added successfully']);
    }

    public function transferInte(Request $request)
    {


        // Validate the request
        $request->validate([
            'recipient_id' => 'required|exists:recipients,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $recipient = Recipient::findOrFail($request->recipient_id);
        $user = Auth::user();
        $account = $user->account;

        // Check if the user has sufficient balance
        if ($account->balance < $request->amount) {
            return redirect()->back()->withErrors(['insufficient_balance' => 'Insufficient balance for this transfer.']);
        }

        // Create a new transaction
        $transaction = new Transaction();
        $transaction->account_id = $account->id;
        $transaction->reference = 'INT-' . strtoupper(uniqid());
        $transaction->amount = $request->amount;
        $transaction->type = 'debit';
        $transaction->status = 'pending';
        $transaction->description = $request->description;
        $transaction->recipient_name = $recipient->name;
        $transaction->recipient_account = $recipient->account_number;
        $transaction->sender_name = $user->firstname . " " . $user->lastname;
        $transaction->sender_account = $account->number;
        $transaction->metadata = json_encode(['recipient_id' => $recipient->id]);
        $transaction->save();

        // Update account balance
        $account->balance -= $request->amount;
        $account->save();

        return redirect()->back()->with('message', 'Transfer initiated successfully.');
    }

    public function transferExte(Request $request)
    {
        // Validate the request
        $request->validate([
            'bank_recipient_id' => 'required|exists:recipients,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $recipient = Recipient::findOrFail($request->bank_recipient_id);
        $user = Auth::user();
        $account = $user->account;

        // Check if the user has sufficient balance
        if ($account->balance < $request->amount) {
            return redirect()->back()->withErrors(['insufficient_balance' => 'Insufficient balance for this transfer.']);
        }

        // Create a new transaction
        $transaction = new Transaction();
        $transaction->account_id = $account->id;
        $transaction->reference = 'EXT-' . strtoupper(uniqid());
        $transaction->amount = $request->amount;
        $transaction->type = 'debit';
        $transaction->status = 'pending';
        $transaction->description = $request->description;
        $transaction->recipient_name = $recipient->name;
        $transaction->recipient_account = $recipient->account_number;
        $transaction->sender_name = $user->firstname . " " . $user->lastname;
        $transaction->sender_account = $account->number;
        $transaction->metadata = json_encode(['recipient_id' => $recipient->id,
            'bank_name' => $recipient->bank_name,
            'bank_code' => $recipient->bank_code,
        ]);

        $transaction->save();

        // Update account balance
        $account->balance -= $request->amount;
        $account->save();

        return redirect()->back()->with('message', 'External transfer initiated successfully.');
    }

    public function transfer(Request $request)
    {
        // Validate the request
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'swift_code' => 'required|string|max:20',
            'amount' => 'required|numeric|min:50',
            'purpose' => 'required|string|max:255',

        ]);
        // Here you can implement the logic for transferring funds
        // For example, you can create a new transaction record and update the user's account balance
        $user = Auth::user();
        $account = $user->account;
        // Check if the user has sufficient balance
        if ($account->balance < $request->amount + 15) { // Assuming a fee of $15 for the transfer
            return redirect()->back()->withErrors(['insufficient_balance' => 'Insufficient balance for this transfer.']);
        }
        // Create a new transaction
        $transaction = new Transaction();
        $transaction->account_id = $account->id;
        $transaction->reference = 'TRF-' . strtoupper(uniqid());
        $transaction->amount = $request->amount + 15;
        $transaction->type = 'debit';
        $transaction->status = 'pending';
        $transaction->description = 'Transfer to ' . $request->recipient_name;
        $transaction->recipient_name = $request->recipient_name;
        $transaction->recipient_account = $request->account_number;
        $transaction->sender_name = $user->firstname . " " . $user->lastname;
        $transaction->sender_account = $account->number;
        $transaction->metadata = json_encode([
            'country' => $request->country,
            'bank_name' => $request->bank_name,
            'swift_code' => $request->swift_code,
            'purpose' => $request->purpose,
        ]);
        $transaction->save();
        // Update account balance
        $account->balance -= $request->amount;
        $account->save();
        return redirect()->back()->with('message', 'Transfer initiated successfully.');
    }

    public function deposit(Request $request)
    {
        // Validate the request
        $request->validate([
            'amount' => 'required|numeric|min:10',
            'depositMethod' => 'required|string|in:usdt,bank,bitcoin,paypal',
        ]);

        $user = Auth::user();
        $account = $user->account;

        // Create a new transaction for the deposit
        $transaction = new Transaction();
        $transaction->account_id = $account->id;
        $transaction->reference = 'DEP-' . strtoupper(uniqid());
        $transaction->amount = $request->amount;
        $transaction->type = 'credit';
        $transaction->status = 'pending';
        $transaction->description = 'Deposit via ' . ucfirst($request->depositMethod);
        $transaction->sender_name = $user->firstname . " " . $user->lastname;

        if($request->depositMethod === 'usdt') {
            $transaction->recipient_account = env('USDT_ADDRESS');
        } elseif ($request->depositMethod === 'bitcoin') {
            $transaction->recipient_account = env('BTC_ADDRESS');
        } elseif ($request->depositMethod === 'paypal') {
            $transaction->recipient_account = 'PayPal Account'; // Replace with actual PayPal account logic
        } else {
            $transaction->recipient_account = 'Bank Account'; // Replace with actual bank account logic
        }
        $transaction->recipient_name = 'Deposit Account'; // Replace with actual recipient name logic
        $transaction->metadata = json_encode(['depositMethod' => $request->depositMethod]);
        $transaction->save();

        // Update account balance
        // $account->balance += $request->amount;
        // $account->save();

        return redirect()->back()->with('message', 'Deposit initiated successfully.');
    }




}
