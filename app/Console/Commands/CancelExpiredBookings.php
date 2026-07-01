<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\BookingService;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CancelExpiredBookings extends Command
{
    protected $signature = 'bookings:cancel-expired';

    protected $description = 'Membatalkan booking pending yang sudah melewati batas waktu pembayaran (24 jam) dan mengembalikan kuota';

    public function handle(BookingService $bookingService, NotificationService $notifService): int
    {
        $expired = Booking::where('status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->with('user')
            ->get();

        if ($expired->isEmpty()) {
            $this->info('Tidak ada booking expired.');
            return self::SUCCESS;
        }

        $count = 0;

        foreach ($expired as $booking) {
            try {
                $bookingService->releaseQuota($booking);
                $booking->update(['status' => 'cancelled']);

                $notifService->send(
                    $booking->user,
                    'Booking Dibatalkan',
                    "Booking {$booking->booking_code} dibatalkan otomatis karena tidak ada pembayaran dalam 24 jam.",
                    'warning'
                );

                $count++;
            } catch (\Exception $e) {
                Log::error('Failed to cancel expired booking', [
                    'booking_id' => $booking->id,
                    'error'      => $e->getMessage(),
                ]);
            }
        }

        $this->info("Berhasil membatalkan {$count} booking expired.");
        Log::info("CancelExpiredBookings: {$count} bookings cancelled");

        return self::SUCCESS;
    }
}
