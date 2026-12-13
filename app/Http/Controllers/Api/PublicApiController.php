<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Schedule;
use App\Models\Participant;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    public function landingData()
    {
        return response()->json([
            'schedules' => Schedule::orderBy('day', 'asc')->get(),
            'events'    => Event::latest('date')->get(),
        ]);
    }

    public function showEvent($id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Event tidak ditemukan'], 404);
        }
        return response()->json($event);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $participant = Participant::create($validated);

        return response()->json([
            'message' => 'Pendaftaran berhasil!',
            'data'    => $participant
        ], 201);
    }

    public function joinActivity(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'nullable|email',
            'phone'         => 'required|string|max:20',
            'jenis_kelamin' => 'nullable|in:L,P',
            'event_id'      => 'nullable|exists:events,id',
            'schedule_id'   => 'nullable|exists:schedules,id',
        ]);

        $participant = Participant::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'] ?? null,
            'phone'         => $validated['phone'],
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'event_id'      => $validated['event_id'] ?? null,
            'schedule_id'   => $validated['schedule_id'] ?? null,
        ]);

        return response()->json([
            'message' => 'Berhasil bergabung!',
            'data'    => $participant
        ], 201);
    }
}