<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Trip;
use App\Rules\SafeImageUpload;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Trip $trip)
    {
        // Cari booking completed milik user untuk trip ini yang BELUM direview.
        // Sebelumnya ada bug: whereDoesntHave('participants', closure kosong) adalah no-op,
        // sehingga tidak benar-benar mencegah review ganda di level query.
        $reviewedBookingIds = Review::where('user_id', auth()->id())
            ->where('trip_id', $trip->id)
            ->pluck('booking_id');

        $booking = Booking::where('user_id', auth()->id())
            ->where('trip_id', $trip->id)
            ->where('status', 'completed')
            ->whereNotIn('id', $reviewedBookingIds)
            ->first();

        if (!$booking) {
            return redirect()->route('trips.show', $trip)
                ->with('info', 'Kamu belum punya trip yang selesai untuk direview, atau sudah memberikan review sebelumnya.');
        }

        return view('customer.reviews.create', compact('trip', 'booking'));
    }

    public function store(Trip $trip, Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'required|string|min:10|max:1000',
            'image'      => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048', new SafeImageUpload],
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->trip_id !== $trip->id, 400, 'Booking tidak sesuai dengan trip ini.');
        abort_if($booking->status !== 'completed', 400, 'Hanya trip yang sudah selesai yang bisa direview.');

        // Cegah review ganda untuk booking yang sama — pengecekan terakhir di level DB
        // sebagai pertahanan kedua selain pengecekan di method create().
        $alreadyReviewed = Review::where('booking_id', $booking->id)->exists();
        abort_if($alreadyReviewed, 400, 'Booking ini sudah pernah direview.');

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reviews', 'public');
        }

        Review::create([
            'user_id'    => auth()->id(),
            'trip_id'    => $trip->id,
            'booking_id' => $booking->id,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
            'image'      => $imagePath,
            'status'     => 'pending',
        ]);

        return redirect()->route('trips.show', $trip)
            ->with('success', 'Review kamu berhasil dikirim dan sedang menunggu persetujuan.');
    }
}
