@extends('layouts.app')

@section('title', 'Pembayaran - Tripnesia')

@section('content')

<!-- Breadcrumb -->
<div style="background:#fff;border-bottom:1px solid var(--border);padding:12px 0">
    <div class="container">
        <nav style="font-size:13px;color:var(--gray)">
            <a href="{{ route('customer.bookings.index') }}" style="color:var(--gray);text-decoration:none">Booking</a>
            <span class="mx-2">></span>
            <span style="color:var(--dark)">Pembayaran</span>
        </nav>
    </div>
</div>

<div class="container" style="padding-top:32px;padding-bottom:48px">
<div class="row g-4">

    <!-- LEFT: Detail & Payment Method -->
    <div class="col-lg-7">

        <!-- Status -->
        @if($booking->status === 'paid' || $booking->status === 'confirmed' || $booking->status === 'completed')
        <div style="background:#D1FAE5;border-radius:16px;padding:20px;margin-bottom:20px;text-align:center">
            <i class="bi bi-check-circle-fill" style="font-size:40px;color:#059669;display:block;margin-bottom:10px"></i>
            <h5 style="font-weight:800;color:#065F46;margin-bottom:6px">Pembayaran Berhasil!</h5>
            <p style="font-size:13px;color:#047857;margin:0">Terima kasih, pembayaran kamu sudah kami terima dan e-ticket sudah tersedia.</p>
        </div>
        @endif

        <!-- Detail Pembayaran -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
            <h5 style="font-size:16px;font-weight:800;margin-bottom:20px">Detail Pembayaran</h5>

            <div style="display:flex;gap:16px;align-items:flex-start;margin-bottom:20px">
                <img src="{{ $booking->trip->thumbnail_url }}" alt=""
                     style="width:80px;height:64px;object-fit:cover;border-radius:10px;flex-shrink:0">
                <div>
                    <div style="font-size:15px;font-weight:700;color:var(--dark)">{{ $booking->trip->title }}</div>
                    <div style="font-size:12px;color:var(--gray);margin-top:4px">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $booking->departure->departure_date->format('d M') }} - {{ $booking->departure->return_date->format('d M Y') }}
                        &nbsp;|&nbsp; {{ $booking->trip->duration }} Hari {{ $booking->trip->duration-1 }} Malam
                    </div>
                </div>
            </div>

            <div style="border-top:1px solid var(--border);padding-top:16px">
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:var(--gray)">Jumlah Peserta</span>
                    <span style="font-weight:600">{{ $booking->total_participants }} Orang</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:var(--gray)">Harga per Orang</span>
                    <span style="font-weight:600">Rp{{ number_format($booking->price_per_person,0,',','.') }}</span>
                </div>
                @if($booking->discount_amount > 0)
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:#10B981">Diskon Promo</span>
                    <span style="color:#10B981;font-weight:600">-Rp{{ number_format($booking->discount_amount,0,',','.') }}</span>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:800;color:var(--dark);border-top:1px solid var(--border);padding-top:12px;margin-top:8px">
                    <span>Total Harga</span>
                    <span>Rp{{ number_format($booking->total_price,0,',','.') }}</span>
                </div>
            </div>

            <!-- Booking Code & Status -->
            <div style="background:var(--light-gray);border-radius:10px;padding:12px;margin-top:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                <div>
                    <div style="font-size:11px;color:var(--gray)">Kode Booking</div>
                    <div style="font-size:15px;font-weight:800;color:var(--dark)">{{ $booking->booking_code }}</div>
                </div>
                <div>
                    {!! $booking->status_badge !!}
                </div>
            </div>
        </div>

        @if($booking->status === 'pending')
        <!-- Payment Method Selection -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
            <h5 style="font-size:16px;font-weight:800;margin-bottom:20px">Pilih Metode Pembayaran</h5>

            @php
            $methods = [
                ['id' => 'transfer_bank', 'icon' => 'bi-building', 'label' => 'Transfer Bank', 'desc' => 'BCA, Mandiri, BNI, BRI, dll', 'color' => '#3B82F6'],
                ['id' => 'virtual_account', 'icon' => 'bi-credit-card', 'label' => 'Virtual Account', 'desc' => 'Bayar Melalui VA BCA, Mandiri, BNI, dll', 'color' => '#8B5CF6'],
                ['id' => 'qris', 'icon' => 'bi-qr-code', 'label' => 'QRIS', 'desc' => 'Bayar dengan Scan QR Code', 'color' => '#EC4899'],
                ['id' => 'ewallet', 'icon' => 'bi-wallet2', 'label' => 'E-Wallet', 'desc' => 'GoPay, OVO, ShopeePay, Dana, dll', 'color' => '#F59E0B'],
            ];
            @endphp

            <div class="d-flex flex-column gap-2" id="paymentMethods">
                @foreach($methods as $m)
                <label style="display:flex;align-items:center;gap:14px;padding:14px 16px;border:1.5px solid var(--border);border-radius:12px;cursor:pointer;transition:all 0.15s" class="payment-method-option">
                    <input type="radio" name="payment_method" value="{{ $m['id'] }}" style="display:none" class="payment-radio">
                    <div style="width:40px;height:40px;background:{{ $m['color'] }}20;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi {{ $m['icon'] }}" style="color:{{ $m['color'] }};font-size:18px"></i>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $m['label'] }}</div>
                        <div style="font-size:12px;color:var(--gray)">{{ $m['desc'] }}</div>
                    </div>
                    <div class="payment-check" style="width:20px;height:20px;border:2px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all 0.15s">
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Pay Button -->
        <button type="button" id="payBtn" class="btn-yellow w-100 d-flex align-items-center justify-content-center gap-2" style="padding:16px;font-size:16px;border-radius:12px">
            <i class="bi bi-shield-lock"></i> Bayar Sekarang — Rp{{ number_format($booking->total_price,0,',','.') }}
        </button>
        @else
        <!-- After Payment -->
        <div class="d-flex gap-3">
            <a href="{{ route('customer.bookings.ticket', $booking) }}" class="btn-yellow d-flex align-items-center gap-2 flex-fill justify-content-center text-decoration-none" style="padding:14px;font-size:14px;border-radius:10px">
                <i class="bi bi-ticket-perforated"></i> Lihat E-Ticket
            </a>
            <a href="{{ route('customer.dashboard') }}" class="btn-outline-yellow d-flex align-items-center gap-2 flex-fill justify-content-center text-decoration-none" style="padding:14px;font-size:14px;border-radius:10px">
                Kembali ke Dashboard
            </a>
        </div>
        @endif
    </div>

    <!-- RIGHT: Info -->
    <div class="col-lg-5">
        <!-- Payment Info -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
            <h6 style="font-size:14px;font-weight:800;margin-bottom:16px"><i class="bi bi-info-circle me-2" style="color:var(--yellow)"></i>Informasi Pembayaran</h6>
            <div style="font-size:13px;color:var(--gray);line-height:1.9">
                <div class="mb-2">✅ Pembayaran diproses secara aman melalui <strong>Midtrans</strong></div>
                <div class="mb-2">✅ Setelah pembayaran, e-ticket akan dikirim via email</div>
                <div class="mb-2">✅ Batas pembayaran <strong>24 jam</strong> sejak booking dibuat</div>
                <div class="mb-2">⚠️ Booking akan <strong>otomatis dibatalkan</strong> jika belum dibayar</div>
            </div>
        </div>

        <!-- Booking Details -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px">
            <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Detail Booking</h6>
            <div style="font-size:13px;color:var(--gray)">
                <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                    <span>Kode Booking</span>
                    <strong style="color:var(--dark)">{{ $booking->booking_code }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                    <span>Metode Pembayaran</span>
                    <strong style="color:var(--dark)">{{ $booking->payment?->payment_method ?? '-' }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                    <span>Total Pembayaran</span>
                    <strong style="color:var(--dark)">Rp{{ number_format($booking->total_price,0,',','.') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                    <span>Status</span>
                    {!! $booking->status_badge !!}
                </div>
            </div>
        </div>
    </div>

</div>
</div>

@push('styles')
<style>
    .payment-method-option.selected { border-color: var(--yellow) !important; background: var(--yellow-light); }
    .payment-method-option.selected .payment-check { background: var(--yellow); border-color: var(--yellow); }
    .payment-method-option.selected .payment-check::after { content: '✓'; font-size: 12px; color: #fff; font-weight: 700; }
</style>
@endpush

@push('scripts')
@if($booking->status === 'pending')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
// Payment method selection
document.querySelectorAll('.payment-method-option').forEach(el => {
    el.addEventListener('click', function() {
        document.querySelectorAll('.payment-method-option').forEach(x => x.classList.remove('selected'));
        this.classList.add('selected');
        this.querySelector('.payment-radio').checked = true;
    });
});

// Pay button
document.getElementById('payBtn').addEventListener('click', async function() {
    const selected = document.querySelector('.payment-radio:checked');
    if (!selected) { alert('Pilih metode pembayaran terlebih dahulu.'); return; }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';

    try {
        const res  = await fetch('{{ route("payment.token") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ booking_id: {{ $booking->id }} })
        });
        const data = await res.json();

        if (data.token) {
            window.snap.pay(data.token, {
                onSuccess: (result) => { window.location.reload(); },
                onPending: (result) => { window.location.reload(); },
                onError: (result) => {
                    alert('Pembayaran gagal. Silakan coba lagi.');
                    this.disabled = false;
                    this.innerHTML = '<i class="bi bi-shield-lock"></i> Bayar Sekarang — Rp{{ number_format($booking->total_price,0,",",".") }}';
                },
                onClose: () => {
                    this.disabled = false;
                    this.innerHTML = '<i class="bi bi-shield-lock"></i> Bayar Sekarang — Rp{{ number_format($booking->total_price,0,",",".") }}';
                }
            });
        } else {
            throw new Error(data.error || 'Gagal mendapatkan token pembayaran');
        }
    } catch(e) {
        alert('Error: ' + e.message);
        this.disabled = false;
        this.innerHTML = '<i class="bi bi-shield-lock"></i> Bayar Sekarang — Rp{{ number_format($booking->total_price,0,",",".") }}';
    }
});
</script>
@endif
@endpush
@endsection
