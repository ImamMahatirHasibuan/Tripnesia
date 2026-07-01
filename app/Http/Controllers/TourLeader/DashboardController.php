<?php

namespace App\Http\Controllers\TourLeader;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trip;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $trips = Trip::where('tour_leader_id', $user->id)->withCount('bookings')->get();

        $totalParticipants = Booking::whereHas('trip', fn($q) => $q->where('tour_leader_id', $user->id))
            ->whereIn('status', ['paid', 'confirmed', 'completed'])
            ->sum('total_participants');

        $upcomingTrips = Trip::where('tour_leader_id', $user->id)
            ->whereHas('upcomingDepartures')
            ->with('upcomingDepartures')
            ->get();

        return view('tourleader.dashboard', compact('trips', 'totalParticipants', 'upcomingTrips'));
    }
}
