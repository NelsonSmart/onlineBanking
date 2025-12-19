@extends('admin.inc.base')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="row">
            <main class="col-md-9 ml-sm-auto col-lg-10 px-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Recipient Management</h1>
                </div>
                <div class="alert alert-info" role="alert">
                    Manage recipients, view their details, and perform administrative tasks.
                </div>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h2 class="mb-4">Registered Recipients</h2>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @php
                    $recipients = \App\Models\Recipient::paginate(10);
                @endphp
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>Account Type</th>
                            <th>Routing Number</th>
                            <th>Added By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recipients as $recipient)
                            <tr>
                                <td>{{ $recipient->name }}</td>
                                <td>{{ $recipient->email }}</td>
                                <td>{{ $recipient->account_number }}</td>
                                <td>{{ $recipient->bank_name ?? 'MIB' }}</td>
                                <td>{{ $recipient->type }}</td>
                                <td>{{ $recipient->bank_code ?? 'empty'}}</td>
                                <td>{{ $recipient->user->firstname }} {{ $recipient->user->lastname }}</td>
                                <td>

                                    <form action="{{ route('admin.recipients.delete', $recipient->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm m-2">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($recipients->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $recipients->links() }}
                    </div>
                @endif
                @if($recipients->count() === 0)
                    <div class="alert alert-warning" role="alert">
                        No recipients found. You can add new recipients using the form below.
                    </div>
                @endif
            </div>

            </main>
        </div>
    </div>
</div>
</div>


@endsection
