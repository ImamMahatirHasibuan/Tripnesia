<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\TicketService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * GenerateTicketJob
 *
 * Memindahkan proses generate QR code + PDF tiket (yang relatif berat dan
 * butuh I/O ke storage) ke background queue, sehingga webhook Midtrans
 * bisa segera merespon "OK" tanpa menunggu rendering PDF selesai.
 * Ini penting karena Midtrans punya timeout untuk webhook response.
 */
class GenerateTicketJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(public int $bookingId)
    {
    }

    public function handle(TicketService $ticketService): void
    {
        $booking = Booking::find($this->bookingId);

        if (!$booking) {
            Log::warning('GenerateTicketJob: booking not found', ['booking_id' => $this->bookingId]);
            return;
        }

        try {
            $ticketService->generate($booking);
            Log::info('GenerateTicketJob: ticket generated', ['booking_code' => $booking->booking_code]);
        } catch (\Exception $e) {
            Log::error('GenerateTicketJob failed', [
                'booking_id' => $this->bookingId,
                'error'      => $e->getMessage(),
            ]);
            throw $e; // biarkan job retry sesuai $tries
        }
    }
}
