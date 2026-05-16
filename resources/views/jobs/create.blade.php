@extends('layouts.app')

@section('title', 'Post a Job - CareerConnect')

@section('content')
<div class="form-container">
    <h2 style="text-align:center; color:#0d6efd; margin-bottom:25px;">Post a New Job</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ url('/jobs') }}">
        @csrf
        <input type="text" name="title" placeholder="Job Title" required>
        <input type="text" name="location" placeholder="Location" required>
        <input type="text" name="salary" placeholder="Salary (Optional)">
        <textarea name="description" placeholder="Job Description" rows="5" required></textarea>
        <button type="submit" class="btn btn-primary">Post Job</button>
    </form>
</div>
@endsection
