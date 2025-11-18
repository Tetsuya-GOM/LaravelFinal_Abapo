<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Club;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('club')->orderBy('event_date')->paginate(10);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $clubs = Club::orderBy('name')->get();

        return view('events.create', compact('clubs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'club_id' => ['required', 'exists:clubs,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        Event::create($validated);

        return redirect()->route('events.index')->with('status', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $event->load(['club', 'registrations']);

        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $clubs = Club::orderBy('name')->get();

        return view('events.edit', compact('event', 'clubs'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'club_id' => ['required', 'exists:clubs,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $event->update($validated);

        return redirect()->route('events.show', $event)->with('status', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('status', 'Event deleted successfully.');
    }
}
