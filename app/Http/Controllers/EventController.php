<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Services\EventService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Event;

class EventController extends Controller
{
    use AuthorizesRequests;

    public function __construct(protected EventService $eventService)
    {
        //
    }

    /**
     * Display a listing of events.
     */
    public function index()
    {
        $events = Event::ordered()->paginate(10);
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(StoreEventRequest $request)
    {
        $event = $this->eventService->createEvent($request->validated()); // ✅ attaches user_id
        return redirect()->route('events.show', $event)
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified event.
     * Implicit model binding handles 404 naturally.
     */
    public function show(Event $event)
    {
        $this->authorize('view', $event);

        $status = $event->event_date->isPast() ? 'Passed' : 'Upcoming';

        return view('events.show', compact('event', 'status'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(StoreEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
        ]);

        $event->update($validated);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
