<?php

namespace App\Jobs;

use App\Mail\PaymentSuccessMail;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendPaymentSuccessEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public int $bookingId)
    {
    }

    public function handle(): void
    {
        $booking = Booking::with('user')->find($this->bookingId);

        if (!$booking) {
            Log::warning('SendPaymentSuccessEmailJob: booking not found', ['booking_id' => $this->bookingId]);
            return;
        }

        Mail::to($booking->user->email)->send(new PaymentSuccessMail($booking));
    }
}
