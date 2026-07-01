<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class TicketService
{
    public function generate(Booking $booking): Ticket
    {
        $existing = $booking->ticket;
        if ($existing) return $existing;

        $ticketNumber = Ticket::generateNumber();

        // Generate QR code
        $qrData    = json_encode(['booking_code' => $booking->booking_code, 'ticket' => $ticketNumber]);
        $qrContent = base64_encode(QrCode::format('png')->size(200)->generate($qrData));
        $qrPath    = 'tickets/qr/' . $ticketNumber . '.png';
        Storage::disk('public')->put($qrPath, base64_decode($qrContent));

        // Generate PDF
        $booking->load(['user', 'trip', 'departure', 'participants']);
        $pdf     = Pdf::loadView('pdf.ticket', compact('booking', 'ticketNumber', 'qrContent'));
        $pdfPath = 'tickets/pdf/' . $ticketNumber . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());

        return Ticket::create([
            'booking_id'    => $booking->id,
            'ticket_number' => $ticketNumber,
            'qr_code'       => $qrPath,
            'pdf_path'      => $pdfPath,
        ]);
    }

    public function downloadPdf(Booking $booking)
    {
        $ticket = $booking->ticket ?? $this->generate($booking);
        $path   = storage_path('app/public/' . $ticket->pdf_path);

        if (!file_exists($path)) {
            $this->generate($booking);
            $ticket->refresh();
        }

        return response()->download($path, 'e-ticket-' . $booking->booking_code . '.pdf');
    }
}
