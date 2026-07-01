@component('emails.layout')
<h2 style="font-size:18px;font-weight:800;margin:0 0 12px">
    {{ $daysBefore === 1 ? 'Besok kamu berangkat! 🎒' : "H-{$daysBefore} menuju trip kamu! 🗓️" }}
</h2>
<p style="font-size:14px;line-height:1.7;color:#374151;margin:0 0 16px">
    Halo {{ $booking->user->name }}, jangan lupa siapkan perlengkapanmu untuk trip <strong>{{ $booking->trip->title }}</strong> yang akan berangkat
    {{ $daysBefore === 1 ? 'besok' : "dalam {$daysBefore} hari lagi" }}.
</p>

<div class="info-box">
    <div class="info-row"><span class="label">Tanggal Berangkat</span><span class="value">{{ $booking->departure->departure_date->format('d M Y') }}</span></div>
    <div class="info-row"><span class="label">Meeting Point</span><span class="value">{{ $booking->trip->meeting_point ?? '-' }}</span></div>
    <div class="info-row"><span class="label">Kode Booking</span><span class="value">{{ $booking->booking_code }}</span></div>
</div>

<p style="font-size:13px;color:#6B7280;line-height:1.7;margin:16px 0">
    Pastikan kamu membawa: kartu identitas, e-ticket (bisa diakses lewat link di bawah), dan perlengkapan pribadi sesuai itinerary.
</p>

<div style="text-align:center;margin-top:24px">
    <a href="{{ route('customer.bookings.ticket', $booking) }}" class="btn">Lihat E-Ticket</a>
</div>
@endcomponent
