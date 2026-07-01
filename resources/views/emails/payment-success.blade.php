@component('emails.layout')
<div style="text-align:center;margin-bottom:16px">
    <div style="width:56px;height:56px;background:#D1FAE5;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:28px">✅</div>
</div>
<h2 style="font-size:18px;font-weight:800;margin:0 0 12px;text-align:center">Pembayaran Berhasil!</h2>
<p style="font-size:14px;line-height:1.7;color:#374151;margin:0 0 16px;text-align:center">
    Terima kasih, {{ $booking->user->name }}! Pembayaran untuk trip <strong>{{ $booking->trip->title }}</strong> sudah kami terima. E-ticket kamu sudah siap.
</p>

<div class="info-box">
    <div class="info-row"><span class="label">Kode Booking</span><span class="value">{{ $booking->booking_code }}</span></div>
    <div class="info-row"><span class="label">Tanggal Berangkat</span><span class="value">{{ $booking->departure->departure_date->format('d M Y') }}</span></div>
    <div class="info-row"><span class="label">Jumlah Peserta</span><span class="value">{{ $booking->total_participants }} Orang</span></div>
    <div class="info-row"><span class="label">Total Dibayar</span><span class="value">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
</div>

<div style="text-align:center;margin-top:24px">
    <a href="{{ route('customer.bookings.ticket', $booking) }}" class="btn">Lihat E-Ticket</a>
</div>
@endcomponent
