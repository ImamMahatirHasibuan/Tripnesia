<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::active()->with(['images', 'upcomingDepartures', 'reviews']);

        // Search
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($q2) use ($q) {
                $q2->where('title', 'like', "%{$q}%")
                    ->orWhere('destination', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }

        // Filter by destination
        if ($request->filled('destination')) {
            $query->where('destination', $request->destination);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by duration
        if ($request->filled('duration')) {
            $query->where('duration', $request->duration);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereHas('departures', function ($q) use ($request) {
                $q->where('departure_date', '>=', $request->date)
                    ->where('status', 'open');
            });
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        match($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating'     => $query->withAvg(['reviews' => fn($q) => $q->where('status', 'approved')], 'rating')->orderByDesc('reviews_avg_rating'),
            'popular'    => $query->withCount('bookings')->orderByDesc('bookings_count'),
            default      => $query->latest(),
        };

        $trips        = $query->paginate(12)->withQueryString();
        $destinations = Trip::active()->distinct()->pluck('destination')->sort();

        return view('customer.trips.index', compact('trips', 'destinations'));
    }

    // Halaman Destinasi - grid per kota/pulau
    public function destinations()
    {
        $destinations = Trip::active()
            ->select('destination', 'location')
            ->selectRaw('COUNT(*) as trip_count')
            ->selectRaw('MIN(price) as min_price')
            ->groupBy('destination', 'location')
            ->orderByDesc('trip_count')
            ->get()
            ->map(function ($d) {
                $d->thumbnail = Trip::active()
                    ->where('destination', $d->destination)
                    ->whereNotNull('thumbnail')
                    ->value('thumbnail');
                $d->avg_rating = Trip::active()
                    ->where('destination', $d->destination)
                    ->withAvg(['reviews' => fn($q) => $q->where('status', 'approved')], 'rating')
                    ->get()
                    ->avg('reviews_avg_rating');
                return $d;
            });

        return view('customer.destinations.index', compact('destinations'));
    }

    // Halaman detail per destinasi - list trip di destinasi itu
    public function destinationDetail(string $destination, Request $request)
    {
        $trips = Trip::active()
            ->where('destination', $destination)
            ->with(['images', 'upcomingDepartures', 'reviews'])
            ->when($request->filled('sort'), function ($q) use ($request) {
                match ($request->sort) {
                    'price_asc'  => $q->orderBy('price', 'asc'),
                    'price_desc' => $q->orderBy('price', 'desc'),
                    'rating'     => $q->withAvg(['reviews' => fn($r) => $r->where('status', 'approved')], 'rating')
                                      ->orderByDesc('reviews_avg_rating'),
                    default      => $q->latest(),
                };
            }, fn ($q) => $q->latest())
            ->paginate(9)
            ->withQueryString();

        $location = Trip::active()->where('destination', $destination)->value('location');

        abort_if($trips->isEmpty(), 404);

        return view('customer.destinations.show', compact('trips', 'destination', 'location'));
    }

    public function show(Trip $trip)
    {
        $trip->load(['images', 'upcomingDepartures', 'reviews.user', 'tourLeader']);

        $relatedTrips = Trip::active()
            ->where('id', '!=', $trip->id)
            ->where('destination', $trip->destination)
            ->take(3)
            ->get();

        $isWishlisted = $trip->isWishlistedBy(auth()->user());

        return view('customer.trips.show', compact('trip', 'relatedTrips', 'isWishlisted'));
    }

    public function search(Request $request)
    {
        $trips = Trip::active()
            ->where('title', 'like', "%{$request->q}%")
            ->orWhere('destination', 'like', "%{$request->q}%")
            ->take(5)
            ->get(['id', 'title', 'destination', 'slug', 'thumbnail']);

        return response()->json($trips);
    }
}
