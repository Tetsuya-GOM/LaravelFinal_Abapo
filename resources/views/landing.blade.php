@extends('layouts.app')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h1 class="display-5 fw-bold mb-3">Machine Lab</h1>
        <p class="lead mb-4">
            Track industrial machines, schedule lab sessions, and log maintenance events in one place.
        </p>
        <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg me-2">Browse Machine Events</a>
        <a href="{{ route('clubs.index') }}" class="btn btn-outline-primary btn-lg">View Machine Labs</a>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <img src="https://images.pexels.com/photos/327509/pexels-photo-327509.jpeg" class="card-img-top" alt="Industrial machine lab">
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Next Highlight</h5>
                <p class="text-muted mb-1">Check the Machine Events page to see upcoming maintenance and training sessions.</p>
                <p class="mb-0 small text-muted">Tip: Try registering a technician for an event to see the full workflow.</p>
            </div>
        </div>
    </div>
</div>
@endsection
