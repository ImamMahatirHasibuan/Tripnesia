<?php

namespace App\Http\Controllers\TourLeader;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripDocumentation;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::where('tour_leader_id', auth()->id())->with('departures')->get();
        return view('tourleader.trips.index', compact('trips'));
    }

    public function show(Trip $trip)
    {
        abort_if($trip->tour_leader_id !== auth()->id(), 403);
        $trip->load(['departures', 'bookings.participants', 'documentations']);
        return view('tourleader.trips.show', compact('trip'));
    }

    public function updateStatus(Request $request, Trip $trip)
    {
        abort_if($trip->tour_leader_id !== auth()->id(), 403);
        $request->validate(['status' => 'required|in:active,inactive']);
        $trip->update(['status' => $request->status]);
        return back()->with('success', 'Status trip diperbarui.');
    }

    public function uploadDoc(Request $request, Trip $trip)
    {
        abort_if($trip->tour_leader_id !== auth()->id(), 403);
        $request->validate([
            'departure_id' => 'required|exists:trip_departures,id',
            'file'         => 'required|file|max:10240',
            'caption'      => 'nullable|string|max:200',
        ]);
        $path = $request->file('file')->store('trip-docs', 'public');
        TripDocumentation::create([
            'trip_id'      => $trip->id,
            'departure_id' => $request->departure_id,
            'file_path'    => $path,
            'caption'      => $request->caption,
        ]);
        return back()->with('success', 'Dokumentasi berhasil diupload.');
    }
}
