@extends('layouts.app')

@section('content')
<div class="container" style="margin:50px auto; max-width:1100px;">

    <h2 style="color:#dc3545;">Admin Dashboard</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <hr>

    <h4>Users</h4>
    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Type</th>
            <th>Action</th>
        </tr>

        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->user_type }}</td>
            <td>
                <a href="{{ url('/admin/user/delete/'.$user->id) }}"
                   onclick="return confirm('Delete this user?')"
                   style="color:red;">
                    Delete
                </a>
            </td>
        </tr>
        @endforeach
    </table>

    <hr>

    <h4>Jobs</h4>
    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Location</th>
            <th>Action</th>
        </tr>

        @foreach($jobs as $job)
        <tr>
            <td>{{ $job->id }}</td>
            <td>{{ $job->title }}</td>
            <td>{{ $job->location }}</td>
            <td>
                <a href="{{ url('/admin/job/delete/'.$job->id) }}"
                   onclick="return confirm('Delete this job?')"
                   style="color:red;">
                    Delete
                </a>
            </td>
        </tr>
        @endforeach
    </table>

    <br>
    <a href="{{ url('/admin/logout') }}">Logout</a>

</div>
@endsection
