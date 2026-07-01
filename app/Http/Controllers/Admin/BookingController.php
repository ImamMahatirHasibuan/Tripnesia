<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'trip', 'departure', 'payment']);

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('q')) {
            $query->where('booking_code', 'like', "%{$request->q}%")
                ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$request->q}%"));
        }

        $bookings = $query->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'trip', 'departure', 'participants', 'payments', 'ticket']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:pending,paid,confirmed,completed,cancelled,refunded']);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Status booking diperbarui.');
    }
}
