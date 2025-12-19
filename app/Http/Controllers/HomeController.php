<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Card;
use App\Models\Recipient;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(request $request)
    {
        return view('home');
    }

    public function deposit(request $request)
    {
        return view('users.deposit');
    }
    public function send(request $request)
    {
        return view('users.transfer');
    }
    public function transactions(request $request)
    {
        $transactions = Transaction::where('account_id', Auth::user()->account->id)->orderBy('created_at', 'desc')->paginate(10);
        return view('users.history', compact('transactions'));
    }
    public function transactionsDetail(request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
         //return response()->json($transaction);


        return view('users.history-detail', compact('transaction'));
    }
    public function profile(request $request)
    {
        return view('users.profile');
    }
    public function card(request $request)
    {
        return view('users.card');
    }
}
