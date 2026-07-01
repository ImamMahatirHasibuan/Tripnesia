@extends('layouts.app')
@section('title', 'Detail Booking - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container" style="max-width:900px">

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px">
        <a href="{{ route('customer.bookings.index') }}" style="color:var(--gray);text-decoration:none;font-size:13px;display:flex;align-items:center;gap:6px">
            <i class="bi bi-arrow-left"></i> Kembali ke My Booking
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            <!-- Header Status -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:20px">
                    <div>
                        <div style="font-size:13px;color:var(--gray);margin-bottom:4px">Kode Booking</div>
                        <div style="font-size:20px;font-weight:900;color:var(--dark);font-family:monospace">{{ $booking->booking_code }}</div>
                    </div>
                    {!! $booking->status_badge !!}
                </div>

                <div style="display:flex;gap:16px;align-items:flex-start">
                    <img src="{{ $booking->trip->thumbnail_url }}" style="width:90px;height:70px;object-fit:cover;border-radius:12px;flex-shrink:0">
                    <div>
                        <div style="font-size:16px;font-weight:800;color:var(--dark)">{{ $booking->trip->title }}</div>
                        <div style="font-size:12px;color:var(--gray);margin-top:4px">
                            <i class="bi bi-geo-alt me-1"></i>{{ $booking->trip->destination }}, {{ $booking->trip->location }}
                        </div>
                        <div style="font-size:12px;color:var(--gray);margin-top:2px">
                            <i class="bi bi-calendar3 me-1"></i>{{ $booking->departure->departure_date->format('d M') }} – {{ $booking->departure->return_date->format('d M Y') }}
                            &nbsp;·&nbsp;{{ $booking->trip->duration }} Hari {{ $booking->trip->duration-1 }} Malam
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemesan -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
                <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Data Pemesan</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px">Nama</div>
                        <div style="font-size:13px;font-weight:600;margin-top:3px">{{ $booking->user->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px">Email</div>
                        <div style="font-size:13px;font-weight:600;margin-top:3px">{{ $booking->user->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px">No. WhatsApp</div>
                        <div style="font-size:13px;font-weight:600;margin-top:3px">{{ $booking->contact_phone }}</div>
                    </div>
                    @if($booking->emergency_contact)
                    <div class="col-md-6">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px">Kontak Darurat</div>
                        <div style="font-size:13px;font-weight:600;margin-top:3px">{{ $booking->emergency_contact }}</div>
                    </div>
                    @endif
                    @if($booking->notes)
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px">Catatan</div>
                        <div style="font-size:13px;margin-top:3px;color:var(--dark)">{{ $booking->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Peserta -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
                <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Daftar Peserta ({{ $booking->total_participants }} orang)</h6>
                @foreach($booking->participants as $i => $p)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--light-gray);border-radius:10px;margin-bottom:8px">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:var(--dark)">{{ $i+1 }}. {{ $p->name }}</div>
                        <div style="font-size:11px;color:var(--gray);margin-top:2px">{{ $p->gender==='male'?'Laki-laki':'Perempuan' }}{{ $p->phone?' · '.$p->phone:'' }}</div>
                    </div>
                    @if($p->is_attended)
                    <span style="background:#D1FAE5;color:#065F46;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px">✓ Hadir</span>
                    @endif
                </div>
                @endforeach
            </div>

        </div>

        <div class="col-lg-4">

            <!-- Ringkasan & Actions -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:16px">
                <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Ringkasan Pembayaran</h6>
                <div style="font-size:13px;color:var(--gray)">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Harga/orang</span><span style="font-weight:600;color:var(--dark)">Rp{{ number_format($booking->price_per_person,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Peserta</span><span style="font-weight:600;color:var(--dark)">× {{ $booking->total_participants }}</span>
                    </div>
                    @if($booking->discount_amount > 0)
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span style="color:#10B981">Diskon</span><span style="font-weight:600;color:#10B981">-Rp{{ number_format($booking->discount_amount,0,',','.') }}</span>
                    </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:900;color:var(--dark);border-top:1px solid var(--border);padding-top:12px;margin-top:4px">
                        <span>Total</span><span>Rp{{ number_format($booking->total_price,0,',','.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Status -->
            @if($booking->payment)
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:16px">
                <h6 style="font-size:14px;font-weight:800;margin-bottom:12px">Status Pembayaran</h6>
                <div style="font-size:13px;color:var(--gray)">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Metode</span><span style="font-weight:600;color:var(--dark)">{{ $booking->payment->payment_method ?? '-' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Status</span>
                        <span style="font-weight:700;color:{{ $booking->payment->status==='paid'?'#059669':'#D97706' }}">
                            {{ ucfirst($booking->payment->status) }}
                        </span>
                    </div>
                    @if($booking->payment->paid_at)
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span>Tgl Bayar</span><span style="font-weight:600;color:var(--dark)">{{ $booking->payment->paid_at->format('d M Y H:i') }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="d-flex flex-column gap-2">
                @if($booking->status==='pending')
                <a href="{{ route('payment.status', $booking) }}" class="btn-yellow text-decoration-none text-center" style="padding:12px;border-radius:10px;font-size:14px;font-weight:700">
                    <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                </a>
                @endif
                @if(in_array($booking->status,['paid','confirmed','completed']))
                <a href="{{ route('customer.bookings.ticket', $booking) }}" style="background:#D1FAE5;color:#065F46;text-decoration:none;text-align:center;padding:12px;border-radius:10px;font-size:14px;font-weight:700">
                    <i class="bi bi-ticket-perforated me-1"></i> Lihat E-Ticket
                </a>
                @endif
                @if($booking->status==='completed')
                <a href="{{ route('customer.reviews.create', $booking->trip) }}" style="background:#FEF3C7;color:#92400E;text-decoration:none;text-align:center;padding:12px;border-radius:10px;font-size:14px;font-weight:700">
                    <i class="bi bi-star me-1"></i> Beri Ulasan
                </a>
                @endif
            </div>

        </div>
    </div>

</div>
</div>
@endsection
