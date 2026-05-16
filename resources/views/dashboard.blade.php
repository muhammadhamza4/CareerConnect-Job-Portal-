@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 900px; margin: 50px auto;">

    <h2 style="color:#0d6efd;">Welcome, {{ $userName }}</h2>

    <!-- Logout button -->
    <div style="margin-bottom: 20px;">
        <a href="{{ url('/logout') }}"
           style="display:inline-block; padding:10px 15px; background:#dc3545; color:white; text-decoration:none; border-radius:5px;">
            Logout
        </a>
    </div>

    @if($userType === 'employer')
        <div style="margin-top:30px;">
            <h3>Employer Dashboard</h3>
            <p>You can post and manage job listings.</p>

            <a href="{{ url('/jobs/create') }}"
               style="display:inline-block; padding:12px 20px; background:#0d6efd; color:white; text-decoration:none; border-radius:5px;">
                Post a New Job
            </a>
        </div>

    @elseif($userType === 'jobseeker')
        <div style="margin-top:30px;">
            <h3>Job Seeker Dashboard</h3>
            <p>Browse and apply for available jobs.</p>

            <a href="{{ url('/jobs') }}"
               style="display:inline-block; padding:12px 20px; background:#198754; color:white; text-decoration:none; border-radius:5px;">
                View Jobs
            </a>

            <a href="{{ url('/applied-jobs') }}"
               style="display:inline-block; padding:12px 20px; background:#0d6efd; color:white; text-decoration:none; border-radius:5px; margin-left:10px;">
                My Applied Jobs
            </a>
        </div>
    @endif

</div>
@endsection
