@extends('layouts.app')

@section('content')
<h1 class="mb-3">Edit Event</h1>

<form action="{{ route('events.update', $event) }}" method="POST" class="card shadow-sm">
    @csrf
    @method('PUT')
    <div class="card-body">
        <div class="mb-3">
            <label for="club_id" class="form-label">Club</label>
            <select name="club_id" id="club_id" class="form-select @error('club_id') is-invalid @enderror">
                @foreach ($clubs as $club)
                    <option value="{{ $club->id }}" @selected(old('club_id', $event->club_id) == $club->id)>{{ $club->name }}</option>
                @endforeach
            </select>
            @error('club_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" class="form-control @error('title') is-invalid @enderror">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $event->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="location" class="form-label">Location</label>
                <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" class="form-control @error('location') is-invalid @enderror">
                @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="event_date" class="form-label">Date & Time</label>
                <input type="datetime-local" name="event_date" id="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}" class="form-control @error('event_date') is-invalid @enderror">
                @error('event_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" name="capacity" id="capacity" value="{{ old('capacity', $event->capacity) }}" class="form-control @error('capacity') is-invalid @enderror" min="1">
                @error('capacity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Update Event</button>
    </div>
</form>
@endsection
