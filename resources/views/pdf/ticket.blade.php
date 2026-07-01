<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #fff; color: #111827; font-size: 13px; }

        .ticket { max-width: 560px; margin: 20px auto; border: 1px solid #E5E7EB; border-radius: 12px; overflow: hidden; }

        .header { background: #111827; color: #fff; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; }
        .header-brand { font-size: 18px; font-weight: 700; }
        .header-ticket { text-align: right; }
        .header-ticket .label { font-size: 10px; opacity: 0.6; }
        .header-ticket .number { font-size: 16px; font-weight: 700; letter-spacing: 1px; }

        .trip-section { padding: 20px 24px; border-bottom: 1px solid #E5E7EB; }
        .trip-title { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .trip-dest { font-size: 12px; color: #6B7280; }

        .details { padding: 20px 24px; display: flex; gap: 0; }
        .detail-item { flex: 1; padding-right: 16px; }
        .detail-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #9CA3AF; margin-bottom: 3px; }
        .detail-value { font-size: 13px; font-weight: 700; }

        .participants { padding: 0 24px 20px; }
        .participants-title { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #9CA3AF; margin-bottom: 10px; }
        .participant-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid #F3F4F6; font-size: 12px; }

        .meeting-point { background: #FEF3C7; padding: 14px 24px; }
        .meeting-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #92400E; font-weight: 700; margin-bottom: 4px; }
        .meeting-value { font-size: 12px; color: #111827; }

        .qr-section { padding: 20px 24px; text-align: center; border-top: 2px dashed #E5E7EB; }
        .qr-hint { font-size: 11px; color: #9CA3AF; margin-bottom: 14px; }
        .qr-img { width: 140px; height: 140px; border: 1px solid #E5E7EB; padding: 8px; border-radius: 8px; }
        .qr-code-text { margin-top: 8px; font-size: 13px; font-weight: 700; font-family: monospace; }

        .footer { background: #F9FAFB; padding: 12px 24px; text-align: center; font-size: 11px; color: #9CA3AF; }
    </style>
</head>
<body>
<div class="ticket">
    <!-- Header -->
    <div class="header">
        <div class="header-brand">🌍 Tripnesia</div>
        <div class="header-ticket">
            <div class="label">E-TICKET</div>
            <div class="number">{{ $ticketNumber }}</div>
        </div>
    </div>

    <!-- Trip -->
    <div class="trip-section">
        <div class="trip-title">{{ $booking->trip->title }}</div>
        <div class="trip-dest">📍 {{ $booking->trip->destination }}, {{ $booking->trip->location }}</div>
    </div>

    <!-- Details -->
    <div class="details">
        <div class="detail-item">
            <div class="detail-label">Berangkat</div>
            <div class="detail-value">{{ $booking->departure->departure_date->format('d M Y') }}</div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Kembali</div>
            <div class="detail-value">{{ $booking->departure->return_date->format('d M Y') }}</div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Pemesan</div>
            <div class="detail-value">{{ $booking->user->name }}</div>
        </div>
        <div class="detail-item">
            <div class="detail-label">Peserta</div>
            <div class="detail-value">{{ $booking->total_participants }} Orang</div>
        </div>
        <div class="detail-item" style="padding-right:0">
            <div class="detail-label">Kode Booking</div>
            <div class="detail-value">{{ $booking->booking_code }}</div>
        </div>
    </div>

    <!-- Participants -->
    <div class="participants">
        <div class="participants-title">Daftar Peserta</div>
        @foreach($booking->participants as $i => $p)
        <div class="participant-row">
            <span>{{ $i+1 }}. {{ $p->name }}</span>
            <span style="color:#6B7280">{{ $p->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</span>
        </div>
        @endforeach
    </div>

    <!-- Meeting Point -->
    @if($booking->trip->meeting_point)
    <div class="meeting-point">
        <div class="meeting-label">MEETING POINT</div>
        <div class="meeting-value">📍 {{ $booking->trip->meeting_point }}</div>
    </div>
    @endif

    <!-- QR Code -->
    <div class="qr-section">
        <div class="qr-hint">Tunjukkan QR Code ini saat check-in</div>
        @if($qrContent)
        <img src="data:image/png;base64,{{ $qrContent }}" class="qr-img" alt="QR Code">
        @endif
        <div class="qr-code-text">{{ $booking->booking_code }}</div>
    </div>

    <!-- Footer -->
    <div class="footer">
        Pertanyaan? hello@tripnesia.id · +62 812-3456-7890 · tripnesia.id
    </div>
</div>
</body>
</html>
