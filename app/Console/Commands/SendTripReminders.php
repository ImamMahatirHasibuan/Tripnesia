<?php

namespace App\Console\Commands;

use App\Mail\TripReminderMail;
use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTripReminders extends Command
{
    protected $signature = 'bookings:send-reminders';

    protected $description = 'Mengirim email reminder H-7 dan H-1 untuk booking yang sudah dikonfirmasi';

    public function handle(): int
    {
        $sent = 0;

        foreach ([7, 1] as $daysBefore) {
            $targetDate = now()->addDays($daysBefore)->toDateString();

            $bookings = Booking::whereIn('status', ['paid', 'confirmed'])
                ->whereHas('departure', function ($q) use ($targetDate) {
                    $q->whereDate('departure_date', $targetDate);
                })
                ->with(['user', 'trip', 'departure'])
                ->get();

            foreach ($bookings as $booking) {
                try {
                    Mail::to($booking->user->email)->queue(new TripReminderMail($booking, $daysBefore));
                    $sent++;
                } catch (\Exception $e) {
                    Log::error('Failed to send trip reminder', [
                        'booking_id' => $booking->id,
                        'error'      => $e->getMessage(),
                    ]);
                }
            }
        }

        $this->info("Berhasil mengirim {$sent} email reminder.");
        return self::SUCCESS;
    }
}
