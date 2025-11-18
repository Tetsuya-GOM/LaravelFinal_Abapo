@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Machine Events</h1>
    <a href="{{ route('events.create') }}" class="btn btn-primary">Log Machine Event</a>
</div>

@if ($events->isEmpty())
    <p class="text-muted">No machine events logged yet. Create a maintenance or training session to get started.</p>
@else
    <div class="table-responsive bg-white shadow-sm rounded">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Machine Lab</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Capacity</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->club->name }}</td>
                        <td>{{ $event->event_date->format('M d, Y g:i A') }}</td>
                        <td>{{ $event->location }}</td>
                        <td>{{ $event->registrations->count() ?? 0 }}/{{ $event->capacity }}</td>
                        <td class="text-end">
                            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $events->links() }}
    </div>
@endif
@endsection
