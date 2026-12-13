<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleApiController extends Controller
{
    public function index()
    {
        return response()->json(Schedule::withCount('participants')->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:200',
            'day'      => 'required|date',
            'time'     => 'required',
            'activity' => 'required|string|max:255',
        ]);

        $schedule = Schedule::create($validated);
        return response()->json($schedule, 201);
    }

    public function show($id)
    {
        return response()->json(Schedule::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        $validated = $request->validate([
            'title'    => 'required|string|max:200',
            'day'      => 'required|date',
            'time'     => 'required',
            'activity' => 'required|string|max:255',
        ]);

        $schedule->update($validated);
        return response()->json($schedule);
    }

    public function destroy($id)
    {
        Schedule::findOrFail($id)->delete();
        return response()->json(['message' => 'Schedule dihapus']);
    }

    public function participants($id)
    {
        $schedule = Schedule::findOrFail($id);
        $participants = $schedule->participants()->latest()->get();

        return response()->json([
            'schedule'     => $schedule,
            'participants' => $participants,
        ]);
    }
}