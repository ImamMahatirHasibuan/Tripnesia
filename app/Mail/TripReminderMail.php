<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TripReminderMail extends Mailable implements \Illuminate\Contracts\Queue\ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking, public int $daysBefore)
    {
        $this->booking->loadMissing(['trip', 'departure']);
    }

    public function envelope(): Envelope
    {
        $label = $this->daysBefore === 1 ? 'Besok' : "H-{$this->daysBefore}";

        return new Envelope(
            subject: "Pengingat: Trip Kamu {$label} - {$this->booking->trip->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trip-reminder',
            with: [
                'booking'    => $this->booking,
                'daysBefore' => $this->daysBefore,
            ],
        );
    }
}
