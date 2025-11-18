<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function create(Event $event)
    {
        return view('registrations.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'attendee_name' => ['required', 'string', 'max:255'],
            'attendee_email' => ['required', 'email', 'max:255'],
            'year_level' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $registrationCount = $event->registrations()->count();

        if ($registrationCount >= $event->capacity) {
            return back()->withErrors(['capacity' => 'This event is already full.'])->withInput();
        }

        Registration::create($validated + ['event_id' => $event->id]);

        return redirect()->route('events.show', $event)->with('status', 'You are registered for this event!');
    }
}
