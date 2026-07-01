<?php

namespace App\Http\Controllers\TourLeader;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Participant;
use App\Models\Trip;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ParticipantController extends Controller
{
    public function index(Trip $trip)
    {
        abort_if($trip->tour_leader_id !== auth()->id(), 403);

        $bookings = Booking::where('trip_id', $trip->id)
            ->whereIn('status', ['paid', 'confirmed', 'completed'])
            ->with(['user', 'participants', 'departure'])
            ->get();

        return view('tourleader.participants.index', compact('trip', 'bookings'));
    }

    public function updateAttendance(Participant $participant)
    {
        $participant->update(['is_attended' => !$participant->is_attended]);
        return response()->json(['attended' => $participant->is_attended]);
    }

    public function qrCheckin(Trip $trip)
    {
        abort_if($trip->tour_leader_id !== auth()->id(), 403);
        $checkinUrl = route('tourleader.participants.checkin');
        $qrCode     = base64_encode(QrCode::format('png')->size(300)->generate($checkinUrl . '?trip=' . $trip->id));
        return view('tourleader.participants.qr-checkin', compact('trip', 'qrCode'));
    }

    public function checkin(Request $request)
    {
        $request->validate(['ticket_number' => 'required|string']);

        $ticket = \App\Models\Ticket::where('ticket_number', $request->ticket_number)
            ->with('booking.participants')
            ->first();

        if (!$ticket) {
            return response()->json(['success' => false, 'message' => 'Tiket tidak ditemukan.']);
        }

        $booking = $ticket->booking;
        $booking->participants()->update(['is_attended' => true]);
        $booking->update(['status' => 'confirmed']);

        return response()->json([
            'success'  => true,
            'message'  => 'Check-in berhasil!',
            'booking'  => $booking->booking_code,
            'passenger' => $booking->participants->pluck('name'),
        ]);
    }
}
