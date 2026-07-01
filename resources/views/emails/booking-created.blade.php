@component('emails.layout')
<h2 style="font-size:18px;font-weight:800;margin:0 0 12px">Halo, {{ $booking->user->name }}! 👋</h2>
<p style="font-size:14px;line-height:1.7;color:#374151;margin:0 0 16px">
    Booking kamu untuk trip <strong>{{ $booking->trip->title }}</strong> berhasil dibuat.
    Segera lakukan pembayaran dalam <strong>24 jam</strong> agar kuota tidak hangus.
</p>

<div class="info-box">
    <div class="info-row"><span class="label">Kode Booking</span><span class="value">{{ $booking->booking_code }}</span></div>
    <div class="info-row"><span class="label">Tanggal Berangkat</span><span class="value">{{ $booking->departure->departure_date->format('d M Y') }}</span></div>
    <div class="info-row"><span class="label">Jumlah Peserta</span><span class="value">{{ $booking->total_participants }} Orang</span></div>
    <div class="info-row"><span class="label">Total Pembayaran</span><span class="value">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
</div>

<div style="text-align:center;margin-top:24px">
    <a href="{{ route('payment.status', $booking) }}" class="btn">Bayar Sekarang</a>
</div>

<p style="font-size:12px;color:#9CA3AF;margin-top:20px;text-align:center">
    Booking ini akan otomatis dibatalkan jika tidak dibayar dalam 24 jam.
</p>
@endcomponent
