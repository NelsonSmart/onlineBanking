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
                            <h2 class="mb-4">Registered Users</h2>
                        </div>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @php
                        $users = \App\Models\User::paginate(10);
                    @endphp
                    <table class="table table-striped">
                        <thead>
                            <tr>

                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>

                                    <td>{{ $user->firstname }} {{$user->lastname}}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->is_admin ? 'Admin' : 'User' }}</td>
                                    <td>
                                        <a href="{{ route('admin.user.show', $user->id) }}" class="btn btn-info btn-sm">View</a>
                                        @if(!$user->is_admin)
                                            <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm m-2">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                     @if($users->hasPages())
                                <nav class="mt-4">
                                    {{ $users->links('pagination::bootstrap-5') }}
                                </nav>
                     @endif

                   </div>
                </main>
            </div>
        </div>
    </div>

@endsection
