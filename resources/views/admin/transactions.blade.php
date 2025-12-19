@extends('admin.inc.base')
@section('content')

    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <main class="col-md-9 ml-sm-auto col-lg-10 px-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Transaction</h1>
                    </div>
                    <div class="alert alert-info" role="alert">
                        Manage transactions, view, approve and reject, and perform administrative tasks.
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h2 class="mb-4">All Transactions</h2>
                        </div>
                    </div>

                     @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($transactions->count())
                    <table class="table table-striped">
                        <thead>
                            <tr>

                                <th>Account</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>

                                    <td>{{ $transaction->account->name }}</td>
                                    <td>{{ $transaction->type }}</td>
                                    <td>${{ number_format($transaction->amount, 2) }}</td>
                                    <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                    <td>{{ ucfirst($transaction->status) }}</td>
                                    <td>{{ $transaction->reference }}</td>
                                    <td>
                                        <a href="{{ route('admin.transactions.delete', $transaction->id ) }}" class="btn btn-danger btn-sm">Delete</a>
                                        @if($transaction->status !== 'completed')
                                            <form action="{{ route('admin.transactions.approve', $transaction->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-success btn-sm m-2">Complete</button>
                                            </form>
                                            <form action="{{ route('admin.transactions.reject', $transaction->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-danger bg-warning btn-sm m-2">Reject</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                        <div class="alert alert-warning" role="alert">
                            No recent transactions found for this user.
                        </div>
                    @endif
                    @if($transactions->hasPages())
                        <nav class="mt-4">
                            {{ $transactions->links('pagination::bootstrap-5') }}
                        </nav>
                    @endif
                </main>
            </div>
        </div>
    </div>

@endsection
