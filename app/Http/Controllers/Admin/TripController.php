<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripDeparture;
use App\Models\TripImage;
use App\Models\User;
use App\Rules\SafeImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::with(['tourLeader'])->withCount('bookings');

        if ($request->filled('q')) {
            $query->where('title', 'like', "%{$request->q}%")
                ->orWhere('destination', 'like', "%{$request->q}%");
        }
        if ($request->filled('status')) $query->where('status', $request->status);

        $trips   = $query->latest()->paginate(15);
        $leaders = User::where('role', 'tour_leader')->get();

        return view('admin.trips.index', compact('trips', 'leaders'));
    }

    public function create()
    {
        $leaders = User::where('role', 'tour_leader')->get();
        return view('admin.trips.create', compact('leaders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'destination'   => 'required|string|max:100',
            'location'      => 'required|string|max:100',
            'price'         => 'required|numeric|min:0',
            'quota'         => 'required|integer|min:1',
            'duration'      => 'required|integer|min:1',
            'description'   => 'required|string',
            'meeting_point' => 'nullable|string|max:200',
            'type'          => 'required|in:open_trip,private_trip',
            'status'        => 'required|in:active,inactive,draft',
            'tour_leader_id' => 'nullable|exists:users,id',
            'is_featured'   => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'has_promo'     => 'nullable|boolean',
            'promo_price'   => 'nullable|numeric|min:0',
            'itinerary'     => 'nullable|array',
            'facilities'    => 'nullable|array',
            'thumbnail'     => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048', new SafeImageUpload],
            'images.*'      => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048', new SafeImageUpload],
        ], [], [
            'thumbnail' => 'thumbnail',
        ]);

        // Batasi maksimal 5 foto tambahan per request agar tidak membebani storage
        if ($request->hasFile('images') && count($request->file('images')) > 5) {
            return back()->withInput()->with('error', 'Maksimal 5 foto tambahan per trip.');
        }

        $data['slug'] = Str::slug($request->title) . '-' . time();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('trips/thumbnails', 'public');
        }

        $trip = Trip::create($data);

        // Save additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                TripImage::create([
                    'trip_id' => $trip->id,
                    'image'   => $img->store('trips/images', 'public'),
                    'order'   => $i,
                ]);
            }
        }

        return redirect()->route('admin.trips.index')->with('success', 'Trip berhasil ditambahkan!');
    }

    public function edit(Trip $trip)
    {
        $trip->load(['images', 'departures']);
        $leaders = User::where('role', 'tour_leader')->get();
        return view('admin.trips.edit', compact('trip', 'leaders'));
    }

    public function update(Request $request, Trip $trip)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'destination'   => 'required|string|max:100',
            'location'      => 'required|string|max:100',
            'price'         => 'required|numeric|min:0',
            'quota'         => 'required|integer|min:1',
            'duration'      => 'required|integer|min:1',
            'description'   => 'required|string',
            'meeting_point' => 'nullable|string|max:200',
            'type'          => 'required|in:open_trip,private_trip',
            'status'        => 'required|in:active,inactive,draft',
            'tour_leader_id' => 'nullable|exists:users,id',
            'is_featured'   => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'has_promo'     => 'nullable|boolean',
            'promo_price'   => 'nullable|numeric|min:0',
            'itinerary'     => 'nullable|array',
            'facilities'    => 'nullable|array',
            'thumbnail'     => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048', new SafeImageUpload],
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('trips/thumbnails', 'public');
        }

        $trip->update($data);

        return redirect()->route('admin.trips.index')->with('success', 'Trip berhasil diperbarui!');
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('admin.trips.index')->with('success', 'Trip berhasil dihapus.');
    }

    public function toggleStatus(Trip $trip)
    {
        $trip->update(['status' => $trip->status === 'active' ? 'inactive' : 'active']);
        return back()->with('success', 'Status trip diperbarui.');
    }

    public function addDeparture(Request $request, Trip $trip)
    {
        $request->validate([
            'departure_date' => 'required|date|after:today',
            'return_date'    => 'required|date|after_or_equal:departure_date',
            'quota_available' => 'required|integer|min:1',
        ]);

        TripDeparture::create([
            'trip_id'         => $trip->id,
            'departure_date'  => $request->departure_date,
            'return_date'     => $request->return_date,
            'quota_available' => $request->quota_available,
            'status'          => 'open',
        ]);

        return back()->with('success', 'Jadwal keberangkatan ditambahkan.');
    }

    public function deleteDeparture(Trip $trip, TripDeparture $departure)
    {
        $departure->delete();
        return back()->with('success', 'Jadwal keberangkatan dihapus.');
    }
}
