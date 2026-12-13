<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventApiController extends Controller
{
    public function index()
    {
        return response()->json(Event::withCount('participants')->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'required',
            'date'        => 'required|date',
        ]);

        $event = Event::create($validated);
        return response()->json($event, 201);
    }

    public function show($id)
    {
        return response()->json(Event::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $validated = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'required',
            'date'        => 'required|date',
        ]);

        $event->update($validated);
        return response()->json($event);
    }

    public function destroy($id)
    {
        Event::findOrFail($id)->delete();
        return response()->json(['message' => 'Event dihapus']);
    }

    public function participants($id)
    {
        $event = Event::findOrFail($id);
        $participants = $event->participants()->latest()->get();

        return response()->json([
            'event'        => $event,
            'participants' => $participants,
        ]);
    }
}