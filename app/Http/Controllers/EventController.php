<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // List semua event
    public function index()
    {
        $events = Event::orderBy('start_date', 'desc')->paginate(10);

        return view('events.index', compact('events'));
    }

    // Form tambah event
    public function create()
    {
        return view('events.create');
    }

    // Simpan event baru
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'location'    => 'nullable|string|max:255',
        ]);

        Event::create($request->only('name', 'description', 'start_date', 'end_date', 'location'));

        return redirect()->route('events.index')->with('success', 'Event berhasil dibuat.');
    }

    // Form edit event
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // Update event
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'location'    => 'nullable|string|max:255',
        ]);

        $event->update($request->only('name', 'description', 'start_date', 'end_date', 'location'));

        return redirect()->route('events.index')->with('success', 'Event berhasil diupdate.');
    }

    // Hapus event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }
}
