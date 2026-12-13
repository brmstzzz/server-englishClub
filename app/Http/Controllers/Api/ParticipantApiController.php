<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Participant::latest('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $perPage = $request->input('per_page', 10);
        return response()->json($query->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        return response()->json(Participant::create($validated), 201);
    }

    public function show($id)
    {
        return response()->json(Participant::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $participant = Participant::findOrFail($id);
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $participant->update($validated);
        return response()->json($participant);
    }

    public function destroy($id)
    {
        Participant::findOrFail($id)->delete();
        return response()->json(['message' => 'Participant dihapus']);
    }
}