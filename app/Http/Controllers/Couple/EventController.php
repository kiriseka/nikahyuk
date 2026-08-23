<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Show the list of events for the couple.
     */
    public function index(Request $request, Couple $couple): View
    {
        $events = $couple->events()->get();

        return view('couple.events.index', compact('couple', 'events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create(Request $request, Couple $couple): View
    {
        return view('couple.events.create', compact('couple'));
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_time' => ['required', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $couple->events()->create($validated);

        return redirect()->route('couple.events.index', $couple)
            ->with('success', 'Acara berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an event.
     */
    public function edit(Request $request, Couple $couple, Event $event): View
    {
        abort_unless($event->couple_id === $couple->id, 404);

        return view('couple.events.edit', compact('couple', 'event'));
    }

    /**
     * Update an existing event.
     */
    public function update(Request $request, Couple $couple, Event $event): RedirectResponse
    {
        abort_unless($event->couple_id === $couple->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_time' => ['required', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $event->update($validated);

        return redirect()->route('couple.events.index', $couple)
            ->with('success', 'Acara berhasil diperbarui.');
    }

    /**
     * Delete an event.
     */
    public function destroy(Request $request, Couple $couple, Event $event): RedirectResponse
    {
        abort_unless($event->couple_id === $couple->id, 404);

        $event->delete();

        return redirect()->route('couple.events.index', $couple)
            ->with('success', 'Acara berhasil dihapus.');
    }
}
