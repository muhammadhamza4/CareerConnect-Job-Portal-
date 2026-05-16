@extends('layouts.app')

@section('content')
<div class="container" style="max-width:400px; margin:80px auto;">
    <div style="background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,.2);">

        <h3 style="text-align:center; color:#dc3545; margin-bottom:20px;">
            Admin Login
        </h3>

        @if(session('error'))
            <p style="color:red; text-align:center;">
                {{ session('error') }}
            </p>
        @endif

        <form method="POST" action="{{ url('/admin/login') }}">
            @csrf

            <input type="email" name="email" placeholder="Admin Email" required
                style="width:100%; padding:12px; margin-bottom:15px;">

            <input type="password" name="password" placeholder="Password" required
                style="width:100%; padding:12px; margin-bottom:20px;">

            <button type="submit"
                style="width:100%; padding:12px; background:#dc3545; color:white; border:none;">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
