@extends('layouts.app')

@section('title', 'Register - CareerConnect')

@section('content')
<div class="container" style="max-width:400px; margin:80px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.2);">
    <h2 style="text-align:center; color:#0d6efd; margin-bottom:25px;">Create Account</h2>

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">
        <input type="email" name="email" placeholder="Email" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">
        <input type="password" name="password" placeholder="Password" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">
        <select name="user_type" required style="width:100%; padding:12px; margin-bottom:20px; border-radius:5px; border:1px solid #ccc;">
            <option value="">Select Account Type</option>
            <option value="jobseeker">Job Seeker</option>
            <option value="employer">Employer</option>
        </select>
        <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; border:none; border-radius:5px;">Register</button>
    </form>

    <p style="text-align:center; margin-top:15px;">Already have an account? <a href="{{ url('/login') }}" style="color:#0d6efd; font-weight:bold;">Login here</a></p>
</div>
@endsection
