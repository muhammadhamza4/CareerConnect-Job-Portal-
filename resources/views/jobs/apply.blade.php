@extends('layouts.app')

@section('title', 'Apply Job')

@section('content')
<div class="form-container">
    <h3>Apply for: {{ $job->title }}</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ url('/jobs/apply/'.$job->id) }}">
        @csrf
        <p><strong>Location:</strong> {{ $job->location }}</p>
        <p><strong>Salary:</strong> {{ $job->salary ?? 'Negotiable' }}</p>
        <p><strong>Description:</strong> {{ $job->description }}</p>

        <button type="submit" class="btn btn-success">Apply</button>
    </form>
</div>
@endsection
