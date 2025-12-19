@extends('admin.inc.base')
@section('content')

    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <main class="col-md-9 ml-sm-auto col-lg-10 px-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Dashboard</h1>
                    </div>
                    <div class="alert alert-info" role="alert">
                        Welcome to the Marks International Bank Admin Dashboard. Here you can manage users, transactions, and more.
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">System Overview</h2>
                        </div>
                    </div>
                    @php
                        $totalUsers = \App\Models\User::count();
                        $totalTransactions = \App\Models\Transaction::count();
                        $totalCards = \App\Models\Card::count();
                        $totalRecipients = \App\Models\Recipient::count();
                        $recentTransactions = \App\Models\Transaction::with('account')->orderBy('created_at', 'desc')->take(5)->paginate(5);
                    @endphp
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card text-white bg-primary mb-3">
                                <div class="card-header">Total Users</div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $totalUsers }}</h5>
                                    <p class="card-text">Total registered users in the system.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-success mb-3">
                                <div class="card-header">Total Transactions</div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $totalTransactions }}</h5>
                                    <p class="card-text">Total transactions processed in the system.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-warning mb-3">
                                <div class="card-header">Total Cards</div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $totalCards }}</h5>
                                    <p class="card-text">Total cards issued to users.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-info mb-3">
                                <div class="card-header">Total Recipients</div>
                                <div class="card-body">
                                    <h5 class="card-title">{{ $totalRecipients }}</h5>
                                    <p class="card-text">Total recipients added by users.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="mb-4">Recent Transactions</h2>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Transaction ID</th>
                                        <th scope="col">User</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $transaction)
                                        <tr>
                                            <td>{{ $transaction->reference }}</td>
                                            <td>{{ $transaction->account->user->firstname }} {{ $transaction->account->user->lastname }}</td>
                                            <td>${{ number_format($transaction->amount, 2) }}</td>
                                            <td>{{ ucfirst($transaction->type) }}</td>
                                            <td>{{ $transaction->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                @if($transaction->status == 'completed')
                                                    <span class="badge text-success">Completed</span>
                                                @elseif($transaction->status == 'pending')
                                                    <span class="text text-warning">Pending</span>
                                                @else
                                                    <span class="text text-danger">Failed</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Pagination -->
                            @if($recentTransactions->hasPages())
                                <nav class="mt-4">
                                    {{ $recentTransactions->links('pagination::bootstrap-5') }}
                                </nav>
                            @endif

                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
@endsection
