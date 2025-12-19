@extends('admin.inc.base')
@section('content')

    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <main class="col-md-9 ml-sm-auto col-lg-10 px-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">User Management</h1>
                    </div>
                    <div class="alert alert-info" role="alert">
                        Manage users, view their details, and perform administrative tasks.
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">{{ $user->firstname }} {{$user->lastname}}</h2>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Role:</strong> {{ $user->is_admin ? 'Admin' : 'User' }}</p>
                            <p><strong>Created At:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Account Balance:</strong> ${{ number_format($user->account->balance, 2) }}</p>

                        </div>
                        <div class="col-lg-6 col-md-12">
                            <form action="{{ route('admin.transactions.fund') }}" method="post">
                                @csrf
                                <input type="hidden" name="account_id" value="{{ $user->account->id }}">
                                <div class="form-group">
                                    <label for="amount">Add Funds to Account</label>
                                    <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount to add" required>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">Add Funds</button>
                            </form>
                        </div>
                        <div class="col-lg-6 col-md-12">
                            <form action="{{ route('admin.transactions.remove.fund') }}" method="post">
                                @csrf
                                <input type="hidden" name="account_id" value="{{ $user->account->id }}">
                                <div class="form-group">
                                    <label for="amount">Remove Funds from Account</label>
                                    <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount to remove" required>
                                </div>
                                <button type="submit" class="btn btn-warning mt-2">Remove Funds</button>
                            </form>
                        </div>

                    </div>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">Recent Transactions</h2>
                        </div>
                    </div>


                    @php
                        $recentTransactions = $user->transactions()->with('account')->orderBy('created_at', 'desc')->take(5)->paginate(5);
                    @endphp
                    @if($recentTransactions->count())
                    <table class="table table-striped">
                        <thead>
                            <tr>

                                <th>Account</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>status</th>
                                <th>Reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $transaction)
                                <tr>

                                    <td>{{ $transaction->account->name }}</td>
                                    <td>{{ $transaction->type }}</td>
                                    <td>${{ number_format($transaction->amount, 2) }}</td>
                                    <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                    <td>{{ $transaction->status }}</td>
                                    <td>{{ $transaction->reference }}</td>
                                    <td>
                                        <a href="{{ route('history.detail', $transaction->id) }}" class="btn btn-info btn-sm">View</a>
                                        @if($transaction->status !== 'completed')
                                            <form action="{{ route('admin.transactions.approve', $transaction->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-success btn-sm m-2">Complete</button>
                                            </form>
                                            <form action="{{ route('admin.transactions.reject', $transaction->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-danger btn-sm m-2">Reject</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($recentTransactions->hasPages())
                                <nav class="mt-4">
                                    {{ $recentTransactions->links('pagination::bootstrap-5') }}
                                </nav>
                     @endif



                    @else
                        <div class="alert alert-warning" role="alert">
                            No recent transactions found for this user.
                        </div>
                    @endif

                </div>

                </main>
            </div>
        </div>
    </div>

@endsection
