@extends('layouts.app')

@section('title', 'Login - CareerConnect')

@section('content')
<div class="container" style="max-width:400px; margin:80px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.2);">
    <h2 style="text-align:center; color:#0d6efd; margin-bottom:25px;">Login</h2>

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc;">
        <input type="password" name="password" placeholder="Password" required style="width:100%; padding:12px; margin-bottom:20px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; border:none; border-radius:5px;">Login</button>
    </form>

    <p style="text-align:center; margin-top:15px;">Don't have an account? <a href="{{ url('/register') }}" style="color:#0d6efd; font-weight:bold;">Register here</a></p>
</div>
@endsection
