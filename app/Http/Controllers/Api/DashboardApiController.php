<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Schedule;
use App\Models\Participant;

class DashboardApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'totalEvents'       => Event::count(),
            'totalSchedules'    => Schedule::count(),
            'totalParticipants' => Participant::count(),
            'latestSchedules'   => Schedule::latest()->take(5)->get(),
        ]);
    }
}