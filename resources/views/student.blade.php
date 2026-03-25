@extends('layouts.app')

@section('content')

<div class="card shadow-sm p-4 mb-4">
    <h2 class="text-secondary mb-3">Student Information</h2>

    <div class="mb-3">
        <p class="mb-1"><strong>Name:</strong> {{ $name }}</p>
        <p class="mb-1"><strong>Course:</strong> {{ $course }}</p>
    </div>

    <div class="mb-3">
        <p class="fw-bold text-success">@upper('hello student')</p>
        <p class="text-muted">@lower('HELLO STUDENT')</p>
    </div>

    <h3 class="text-secondary mb-2">Subjects</h3>

    @if($isEnrolled)
        <ul class="list-group list-group-flush">
            @foreach($subjects as $subject)
                <li class="list-group-item">{{ $subject }}</li>
            @endforeach
        </ul>
    @else
        <p class="text-danger">You are not enrolled.</p>
    @endif
</div>

@endsection