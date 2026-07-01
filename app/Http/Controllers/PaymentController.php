<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\MidtransSignatureService;
use App\Services\NotificationService;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    private MidtransSignatureService $signatureService;

    public function __construct(
        private NotificationService $notifService,
        private TicketService $ticketService
    ) {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$clientKey    = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        $this->signatureService = new MidtransSignatureService(config('services.midtrans.server_key'));
    }

    public function status(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        $booking->load(['trip', 'departure', 'payment']);
        return view('customer.payment.status', compact('booking'));
    }

    public function getToken(Request $request)
    {
        $request->validate(['booking_id' => 'required|exists:bookings,id']);

        $booking = Booking::with('user', 'trip')->findOrFail($request->booking_id);
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->status !== 'pending', 400, 'Booking ini sudah tidak bisa dibayar.');

        // Reuse payment yang masih pending untuk booking ini, jangan buat baru terus-menerus
        $payment = $booking->payments()->where('status', 'pending')->latest()->first();

        if (!$payment) {
            $payment = Payment::create([
                'booking_id'        => $booking->id,
                'midtrans_order_id' => 'TRP-' . $booking->booking_code . '-' . time(),
                'amount'            => $booking->total_price,
                'status'            => 'pending',
            ]);
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $payment->midtrans_order_id,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email'      => $booking->user->email,
                'phone'      => $booking->contact_phone,
            ],
            'item_details' => [
                [
                    'id'       => $booking->trip->id,
                    'price'    => (int) $booking->price_per_person,
                    'quantity' => $booking->total_participants,
                    'name'     => substr($booking->trip->title, 0, 50),
                ],
            ],
        ];

        if ($booking->discount_amount > 0) {
            $params['item_details'][] = [
                'id'       => 'DISCOUNT',
                'price'    => -(int) $booking->discount_amount,
                'quantity' => 1,
                'name'     => 'Diskon Promo',
            ];
        }

        try {
            $snapToken = Snap::getSnapToken($params);
            $payment->update(['transaction_id' => $snapToken]);
            return response()->json(['token' => $snapToken, 'client_key' => config('services.midtrans.client_key')]);
        } catch (\Exception $e) {
            Log::channel('payments')->error('Midtrans getToken failed', ['error' => $e->getMessage(), 'booking_id' => $booking->id]);
            return response()->json(['error' => 'Gagal memproses pembayaran. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Endpoint ini dipanggil oleh server Midtrans (bukan oleh browser user),
     * sehingga WAJIB diverifikasi signature-nya sebelum dipercaya.
     * Tanpa ini, siapapun bisa POST payload palsu dan menandai booking "paid".
     */
    public function notification(Request $request)
    {
        $payload = $request->all();

        if (!$this->signatureService->isValid($payload)) {
            Log::channel('payments')->warning('Midtrans notification rejected: invalid signature', [
                'order_id' => $payload['order_id'] ?? 'unknown',
                'ip'       => $request->ip(),
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId           = $payload['order_id'];
        $transactionStatus = $payload['transaction_status'];
        $fraudStatus       = $payload['fraud_status'] ?? null;
        $paymentType       = $payload['payment_type'] ?? null;

        try {
            DB::transaction(function () use ($orderId, $transactionStatus, $fraudStatus, $paymentType, $payload) {
                // Lock payment row untuk mencegah notifikasi duplikat diproses bersamaan
                $payment = Payment::where('midtrans_order_id', $orderId)->lockForUpdate()->first();

                if (!$payment) {
                    Log::channel('payments')->warning('Midtrans notification: payment not found', ['order_id' => $orderId]);
                    return;
                }

                $newStatus = $this->resolveStatus($transactionStatus, $fraudStatus);

                // Idempotency guard: kalau status sudah final dan notifikasi baru
                // tidak membawa perubahan berarti, jangan proses ulang.
                // Midtrans bisa mengirim notifikasi yang sama lebih dari sekali.
                if ($payment->status === 'paid' && $newStatus === 'paid') {
                    Log::channel('payments')->info('Midtrans notification: already processed, skipping', ['order_id' => $orderId]);
                    return;
                }

                $payment->update([
                    'payment_method'    => $paymentType,
                    'midtrans_response' => $payload,
                    'status'            => $newStatus,
                    'paid_at'           => $newStatus === 'paid' ? now() : $payment->paid_at,
                ]);

                $booking = Booking::where('id', $payment->booking_id)->lockForUpdate()->first();

                if (!$booking) {
                    return;
                }

                if ($newStatus === 'paid' && $booking->status === 'pending') {
                    $booking->update(['status' => 'paid']);

                    // Generate ticket dulu (async), baru kirim email setelah ticket job selesai,
                    // supaya email pembayaran sukses sudah menyertakan link e-ticket yang valid.
                    \App\Jobs\GenerateTicketJob::withChain([
                        new \App\Jobs\SendPaymentSuccessEmailJob($booking->id),
                    ])->dispatch($booking->id);

                    $this->notifService->send(
                        $booking->user,
                        'Pembayaran Berhasil!',
                        "Pembayaran untuk booking {$booking->booking_code} berhasil. E-ticket kamu sudah tersedia.",
                        'success',
                        route('customer.bookings.show', $booking)
                    );

                    Log::channel('payments')->info('Booking paid via Midtrans', ['booking_code' => $booking->booking_code]);
                } elseif ($newStatus === 'failed' && $booking->status === 'pending') {
                    app(\App\Services\BookingService::class)->releaseQuota($booking);
                    $booking->update(['status' => 'cancelled']);

                    Log::channel('payments')->info('Booking cancelled (payment failed)', ['booking_code' => $booking->booking_code]);
                } elseif ($newStatus === 'refunded') {
                    $booking->update(['status' => 'refunded']);
                }
            });

            return response()->json(['message' => 'OK'], 200);
        } catch (\Exception $e) {
            Log::channel('payments')->error('Midtrans notification processing error', [
                'order_id' => $orderId,
                'error'    => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Internal error'], 500);
        }
    }

    private function resolveStatus(string $transactionStatus, ?string $fraudStatus): string
    {
        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'challenge' ? 'pending' : 'paid';
        }

        return match ($transactionStatus) {
            'settlement' => 'paid',
            'pending'    => 'pending',
            'cancel', 'deny', 'expire' => 'failed',
            'refund', 'partial_refund' => 'refunded',
            default => 'pending',
        };
    }
}
