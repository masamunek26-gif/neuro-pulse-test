<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::latest()->get();
        return view('welcome', compact('participants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'is_vip_teacher' => 'required|boolean',
            'score' => 'required|integer',
            'total' => 'required|integer',
            'time_spent' => 'required|string',
        ]);

        Participant::create($validated);

        return response()->json([
            'status' => 'ok',
            'all' => Participant::latest()->get(),
        ]);
    }

    public function destroyAll()
    {
        Participant::truncate();
        return response()->json(['status' => 'cleared']);
    }
}