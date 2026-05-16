@extends('layouts.app')

@section('title', 'Contact Us - CareerConnect')

@section('content')
<div class="container" style="max-width: 500px; margin: 80px auto;">

    <div style="
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.15);
    ">
        <h2 style="text-align:center; color:#0d6efd; margin-bottom:25px;">
            Contact Us
        </h2>

        {{-- Success Message --}}
        @if(session('success'))
            <div style="color: green; text-align:center; margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div style="color: red; text-align:center; margin-bottom:15px;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ url('/contact') }}">
            @csrf

            <input
                type="text"
                name="name"
                placeholder="Your Name"
                required
                style="
                    width:100%;
                    padding:12px;
                    margin-bottom:15px;
                    border:1px solid #ccc;
                    border-radius:5px;
                "
            >

            <input
                type="email"
                name="email"
                placeholder="Your Email"
                required
                style="
                    width:100%;
                    padding:12px;
                    margin-bottom:15px;
                    border:1px solid #ccc;
                    border-radius:5px;
                "
            >

            <textarea
                name="message"
                placeholder="Your Message"
                required
                rows="5"
                style="
                    width:100%;
                    padding:12px;
                    margin-bottom:20px;
                    border:1px solid #ccc;
                    border-radius:5px;
                    resize:none;
                "
            ></textarea>

            <button
                type="submit"
                style="
                    width:100%;
                    padding:12px;
                    background:#0d6efd;
                    color:white;
                    border:none;
                    border-radius:5px;
                    font-size:16px;
                    cursor:pointer;
                "
            >
                Send Message
            </button>
        </form>

        <p style="text-align:center; margin-top:20px;">
            We usually respond within 24 hours.
        </p>
    </div>

</div>
@endsection
