@extends('layouts.app')

@section('title', 'E-Ticket - Tripnesia')

@section('content')
<div class="container" style="padding-top:32px;padding-bottom:48px;max-width:700px">

    <div class="text-center mb-4">
        <h4 style="font-weight:900;color:var(--dark)">E-Ticket Perjalananmu</h4>
        <p style="font-size:14px;color:var(--gray)">E-Ticket siap untuk perjalananmu</p>
    </div>

    <!-- TICKET CARD -->
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.08)">

        <!-- Header -->
        <div style="background:linear-gradient(135deg, var(--dark) 0%, #1F2937 100%);padding:24px;color:#fff;display:flex;justify-content:space-between;align-items:center">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                    <div style="width:28px;height:28px;background:var(--yellow);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:14px">
                        <i class="bi bi-geo-alt-fill text-white"></i>
                    </div>
                    <span style="font-size:16px;font-weight:700">Tripnesia</span>
                </div>
                <div style="font-size:11px;opacity:0.6">Open Trip, Easy Go!</div>
            </div>
            <div style="text-align:right">
                <div style="font-size:11px;opacity:0.6;margin-bottom:2px">E-TICKET</div>
                <div style="font-size:18px;font-weight:900;letter-spacing:1px">{{ $booking->ticket?->ticket_number ?? 'TKT-PENDING' }}</div>
            </div>
        </div>

        <!-- Trip Name -->
        <div style="padding:20px 24px;border-bottom:1px dashed var(--border)">
            <h4 style="font-size:22px;font-weight:900;color:var(--dark);margin-bottom:6px">{{ $booking->trip->title }}</h4>
            <div style="font-size:13px;color:var(--gray)">
                <i class="bi bi-geo-alt me-1" style="color:var(--yellow)"></i>{{ $booking->trip->destination }}, {{ $booking->trip->location }}
            </div>
        </div>

        <!-- Trip Details -->
        <div style="padding:20px 24px">
            <div class="row g-3">
                <div class="col-6">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Tanggal Berangkat</div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->departure->departure_date->format('d M Y') }}</div>
                </div>
                <div class="col-6">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Tanggal Kembali</div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->departure->return_date->format('d M Y') }}</div>
                </div>
                <div class="col-6">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Nama Pemesan</div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->user->name }}</div>
                </div>
                <div class="col-6">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Jumlah Peserta</div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->total_participants }} Orang</div>
                </div>
                <div class="col-6">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Kode Booking</div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->booking_code }}</div>
                </div>
                <div class="col-6">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Durasi Trip</div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->trip->duration }} Hari {{ $booking->trip->duration - 1 }} Malam</div>
                </div>
            </div>
        </div>

        <!-- Participants List -->
        <div style="padding:0 24px 20px">
            <div style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px">Daftar Peserta</div>
            @foreach($booking->participants as $p)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border)' : '' }}">
                <div style="font-size:13px;font-weight:600;color:var(--dark)">{{ $loop->iteration }}. {{ $p->name }}</div>
                <span style="background:var(--light-gray);padding:3px 10px;border-radius:20px;font-size:11px;color:var(--gray)">
                    {{ $p->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}
                </span>
            </div>
            @endforeach
        </div>

        <!-- Meeting Point -->
        @if($booking->trip->meeting_point)
        <div style="background:var(--yellow-light);padding:16px 24px;border-top:1px dashed var(--border)">
            <div style="font-size:12px;font-weight:700;color:var(--yellow-dark);margin-bottom:4px">MEETING POINT</div>
            <div style="font-size:13px;color:var(--dark)">
                <i class="bi bi-geo-alt-fill me-1" style="color:var(--yellow)"></i>{{ $booking->trip->meeting_point }}
            </div>
        </div>
        @endif

        <!-- QR Code Section -->
        <div style="border-top:2px dashed var(--border);padding:24px;text-align:center;position:relative">
            <!-- Dashed border circles (ticket tear effect) -->
            <div style="position:absolute;top:-14px;left:-14px;width:28px;height:28px;background:var(--light-gray);border-radius:50%"></div>
            <div style="position:absolute;top:-14px;right:-14px;width:28px;height:28px;background:var(--light-gray);border-radius:50%"></div>

            <div style="font-size:12px;color:var(--gray);margin-bottom:16px">Tunjukkan QR Code ini saat check-in</div>

            @if($booking->ticket && $booking->ticket->qr_code)
            <div style="display:inline-block;padding:16px;background:#fff;border-radius:16px;border:1px solid var(--border);box-shadow:0 4px 12px rgba(0,0,0,0.06)">
                <img src="{{ asset('storage/' . $booking->ticket->qr_code) }}" alt="QR Code"
                     style="width:160px;height:160px;display:block">
            </div>
            @else
            <div style="width:160px;height:160px;background:var(--light-gray);border-radius:12px;display:inline-flex;align-items:center;justify-content:center;margin:0 auto">
                <i class="bi bi-qr-code" style="font-size:64px;color:#D1D5DB"></i>
            </div>
            @endif

            <div style="margin-top:12px;font-size:13px;font-weight:700;color:var(--dark)">{{ $booking->booking_code }}</div>
            <div style="font-size:11px;color:var(--gray);margin-top:4px">Valid untuk {{ $booking->total_participants }} peserta</div>
        </div>

        <!-- Footer -->
        <div style="background:var(--light-gray);padding:16px 24px;text-align:center">
            <div style="font-size:11px;color:var(--gray)">
                Dengan pertanyaan, hubungi kami di <strong>hello@tripnesia.id</strong> atau WhatsApp <strong>+62 812-3456-7890</strong>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="d-flex gap-3 mt-4">
        <a href="{{ route('customer.bookings.ticket.pdf', $booking) }}"
           class="btn-yellow d-flex align-items-center gap-2 flex-fill justify-content-center text-decoration-none" style="padding:14px;border-radius:12px">
            <i class="bi bi-download"></i> Download PDF
        </a>
        <a href="{{ route('customer.dashboard') }}"
           class="btn-outline-yellow d-flex align-items-center gap-2 flex-fill justify-content-center text-decoration-none" style="padding:14px;border-radius:12px">
            Kembali ke Dashboard
        </a>
    </div>

</div>
@endsection
