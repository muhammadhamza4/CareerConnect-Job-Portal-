@extends('layouts.app')

@section('title', 'My Applications')

@section('content')
<div class="container mt-4">
    <h3>My Applied Jobs</h3>

    @if($applications->isEmpty())
        <p>You have not applied to any jobs yet.</p>
    @else
        <ul class="list-group">
            @foreach($applications as $app)
                <li class="list-group-item">
                    <strong>{{ $app->job->title }}</strong> - {{ $app->job->location }}
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
