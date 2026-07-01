<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Mail\BookingCreatedMail;
use App\Models\Booking;
use App\Models\Promo;
use App\Models\Trip;
use App\Services\BookingService;
use App\Services\NotificationService;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function __construct(
        private NotificationService $notifService,
        private TicketService $ticketService,
        private BookingService $bookingService
    ) {}

    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['trip', 'departure', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create(Trip $trip, Request $request)
    {
        $departureId = $request->departure_id;
        $departure   = $departureId
            ? $trip->upcomingDepartures()->findOrFail($departureId)
            : $trip->upcomingDepartures()->first();

        abort_if(!$departure, 404, 'Tidak ada jadwal keberangkatan tersedia.');

        return view('customer.bookings.create', compact('trip', 'departure'));
    }

    public function store(Trip $trip, Request $request)
    {
        $validated = $request->validate([
            'departure_id'              => 'required|exists:trip_departures,id',
            'total_participants'        => 'required|integer|min:1|max:20',
            'contact_phone'             => 'required|string|max:20',
            'emergency_contact'         => 'nullable|string|max:100',
            'notes'                     => 'nullable|string|max:500',
            'participants'              => 'required|array|min:1',
            'participants.*.name'       => 'required|string|max:100',
            'participants.*.gender'     => 'required|in:male,female',
            'participants.*.phone'      => 'nullable|string|max:20',
            'participants.*.id_number'  => 'nullable|string|max:20',
            'promo_code'                => 'nullable|string|max:50',
        ]);

        // Jumlah peserta yang dikirim wajib sama dengan total_participants yang diklaim
        if (count($validated['participants']) !== (int) $validated['total_participants']) {
            return back()->withInput()->with('error', 'Jumlah data peserta tidak sesuai.');
        }

        try {
            // BookingService menangani row-locking pada kuota agar tidak terjadi
            // overbooking ketika dua user booking bersamaan pada kuota terakhir.
            $booking = $this->bookingService->createBooking(
                $trip,
                (int) $validated['departure_id'],
                $validated,
                auth()->id()
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->notifService->send(
            auth()->user(),
            'Booking Berhasil!',
            "Booking {$booking->booking_code} berhasil dibuat. Segera lakukan pembayaran dalam 24 jam.",
            'success'
        );

        Mail::to(auth()->user()->email)->queue(new BookingCreatedMail($booking));

        return redirect()->route('payment.status', $booking)
            ->with('success', 'Booking berhasil! Silakan lakukan pembayaran dalam 24 jam.');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        $booking->load(['trip', 'departure', 'participants', 'payment', 'ticket']);
        return view('customer.bookings.show', compact('booking'));
    }

    public function history()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->whereIn('status', ['completed', 'cancelled', 'refunded'])
            ->with(['trip', 'departure'])
            ->latest()
            ->paginate(10);

        return view('customer.bookings.history', compact('bookings'));
    }

    public function ticket(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if(!in_array($booking->status, ['paid', 'confirmed', 'completed']), 403);

        $booking->load(['trip', 'departure', 'participants', 'ticket']);

        if (!$booking->ticket) {
            $this->ticketService->generate($booking);
            $booking->refresh();
        }

        return view('customer.bookings.ticket', compact('booking'));
    }

    public function ticketPdf(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        return $this->ticketService->downloadPdf($booking);
    }

    public function validatePromo(Request $request)
    {
        $request->validate([
            'code'   => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
        ]);

        $promo = Promo::where('code', $request->code)->first();

        if (!$promo || !$promo->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak valid atau sudah kadaluarsa.']);
        }

        $amount = (float) $request->amount;

        if ($amount < $promo->min_purchase) {
            return response()->json([
                'valid'   => false,
                'message' => 'Minimal pembelian Rp' . number_format($promo->min_purchase, 0, ',', '.') . ' untuk promo ini.',
            ]);
        }

        $discount = $promo->calculateDiscount($amount);

        return response()->json([
            'valid'    => true,
            'message'  => 'Promo berhasil! Diskon ' . ($promo->type === 'percentage' ? $promo->discount . '%' : 'Rp' . number_format($promo->discount, 0, ',', '.')),
            'discount' => $discount,
        ]);
    }
}
