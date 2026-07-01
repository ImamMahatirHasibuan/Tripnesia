<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredTrips = Trip::active()
            ->with(['images', 'reviews', 'upcomingDepartures'])
            ->orderByDesc('is_bestseller')
            ->orderByDesc('is_featured')
            ->take(6)
            ->get();

        $popularDestinations = Trip::active()
            ->select('destination', 'location')
            ->selectRaw('COUNT(*) as trip_count')
            ->groupBy('destination', 'location')
            ->orderByDesc('trip_count')
            ->take(8)
            ->get();

        $totalStats = [
            'travelers'    => 10000,
            'destinations' => Trip::active()->distinct('destination')->count('destination'),
            'trips'        => Trip::active()->count(),
            'rating'       => 4.8,
        ];

        return view('customer.home', compact('featuredTrips', 'popularDestinations', 'totalStats'));
    }

    public function dashboard()
    {
        $user = auth()->user();

        $activeBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'paid', 'confirmed'])
            ->with(['trip', 'departure'])
            ->latest()
            ->take(5)
            ->get();

        $completedTrips = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalSpent = Booking::where('user_id', $user->id)
            ->whereIn('status', ['paid', 'confirmed', 'completed'])
            ->sum('total_price');

        $wishlistCount = $user->wishlists()->count();

        return view('customer.dashboard', compact(
            'activeBookings', 'completedTrips', 'totalSpent', 'wishlistCount'
        ));
    }
}
