@extends('layouts.app')

@section('content')
<h1 class="mb-3">Technician Registration for {{ $event->title }}</h1>

<form action="{{ route('registrations.store', $event) }}" method="POST" class="card shadow-sm">
    @csrf
    <div class="card-body">
        <div class="mb-3">
            <label for="attendee_name" class="form-label">Technician Name</label>
            <input type="text" name="attendee_name" id="attendee_name" value="{{ old('attendee_name') }}" class="form-control @error('attendee_name') is-invalid @enderror">
            @error('attendee_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="attendee_email" class="form-label">Email</label>
            <input type="email" name="attendee_email" id="attendee_email" value="{{ old('attendee_email') }}" class="form-control @error('attendee_email') is-invalid @enderror">
            @error('attendee_email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="year_level" class="form-label">Role / Level</label>
            <select name="year_level" id="year_level" class="form-select @error('year_level') is-invalid @enderror">
                <option value="">-- Select role --</option>
                @foreach (['Junior Tech', 'Senior Tech', 'Engineer I', 'Engineer II'] as $year)
                    <option value="{{ $year }}" @selected(old('year_level') == $year)>{{ $year }}</option>
                @endforeach
            </select>
            @error('year_level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes (optional)</label>
            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        @if ($errors->has('capacity'))
            <div class="alert alert-warning">{{ $errors->first('capacity') }}</div>
        @endif
    </div>
    <div class="card-footer d-flex justify-content-between">
        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary">Back to event</a>
        <button type="submit" class="btn btn-success">Confirm Registration</button>
    </div>
</form>
@endsection
