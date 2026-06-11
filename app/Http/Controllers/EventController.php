<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();

        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'nullable',
            'event_date' => 'nullable|date',
            'description' => 'nullable',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverPath = null;

        if ($request->hasFile('cover_image')) {
            $coverPath = $request
                ->file('cover_image')
                ->store('covers', 'public');
        }

        Event::create([
            'name' => $request->name,
            'location' => $request->location,
            'event_date' => $request->event_date,
            'description' => $request->description,
            'cover_image' => $coverPath,
        ]);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event berhasil dibuat');
    }

    public function show(Event $event)
    {
        $photos = $event->photos()
            ->when(request('bib'), function ($query) {
                $query->where(
                    'bib_number',
                    'LIKE',
                    '%' . request('bib') . '%'
                );
            })
            ->latest()
            ->get();

        return view('events.show', compact('event', 'photos'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'nullable',
            'event_date' => 'nullable|date',
            'description' => 'nullable',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $coverPath = $event->cover_image;

        if ($request->hasFile('cover_image')) {
            $coverPath = $request
                ->file('cover_image')
                ->store('covers', 'public');
        }

        $event->update([
            'name' => $request->name,
            'location' => $request->location,
            'event_date' => $request->event_date,
            'description' => $request->description,
            'cover_image' => $coverPath,
        ]);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event berhasil diperbarui');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event berhasil dihapus');
    }
}