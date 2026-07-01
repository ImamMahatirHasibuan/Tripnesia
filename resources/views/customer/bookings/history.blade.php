@extends('layouts.app')
@section('title', 'Riwayat Trip - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container">
<div class="row g-4">
    <div class="col-lg-3">
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden">
            <div style="padding:20px;text-align:center;border-bottom:1px solid var(--border)">
                <img src="{{ auth()->user()->avatar_url }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow);margin-bottom:10px">
                <div style="font-size:15px;font-weight:700">{{ auth()->user()->name }}</div>
            </div>
            <div style="padding:8px">
                @foreach([['customer.dashboard','bi-grid','Dashboard'],['customer.bookings.index','bi-bag','My Booking'],['customer.wishlist.index','bi-heart','Wishlist'],['customer.history','bi-clock-history','Riwayat Trip'],['customer.profile.edit','bi-person','Profil']] as [$route,$icon,$label])
                <a href="{{ route($route) }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;{{ request()->routeIs($route)?'background:var(--yellow-light);color:var(--yellow-dark)':'color:var(--gray)' }}">
                    <i class="bi {{ $icon }}" style="width:20px"></i>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <h4 style="font-size:20px;font-weight:900;margin-bottom:20px">Riwayat Trip</h4>

        @forelse($bookings as $booking)
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:14px;opacity:{{ $booking->status==='cancelled'?'0.7':'1' }}">
            <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
                <img src="{{ $booking->trip->thumbnail_url }}" style="width:80px;height:64px;object-fit:cover;border-radius:10px;flex-shrink:0;{{ $booking->status==='cancelled'?'filter:grayscale(1)':'' }}">
                <div style="flex:1;min-width:200px">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;flex-wrap:wrap">
                        <div>
                            <div style="font-size:15px;font-weight:800;color:var(--dark)">{{ $booking->trip->title }}</div>
                            <div style="font-size:12px;color:var(--gray);margin-top:3px">
                                <i class="bi bi-calendar3 me-1"></i>{{ $booking->departure->departure_date->format('d M Y') }}
                                &nbsp;·&nbsp;{{ $booking->total_participants }} peserta
                            </div>
                        </div>
                        {!! $booking->status_badge !!}
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;flex-wrap:wrap;gap:8px">
                        <div style="font-size:15px;font-weight:800;color:var(--dark)">Rp{{ number_format($booking->total_price,0,',','.') }}</div>
                        <div class="d-flex gap-2">
                            @if($booking->status==='completed')
                            <a href="{{ route('customer.reviews.create', $booking->trip) }}" style="background:#FEF3C7;color:#92400E;text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700">
                                <i class="bi bi-star"></i> Beri Ulasan
                            </a>
                            @endif
                            <a href="{{ route('customer.bookings.show', $booking) }}" style="background:var(--light-gray);color:var(--dark);text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;border:1px solid var(--border)">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:64px;text-align:center">
            <div style="font-size:48px;margin-bottom:16px">🗓️</div>
            <h5 style="font-weight:700;margin-bottom:8px">Belum Ada Riwayat Trip</h5>
            <p style="color:var(--gray);font-size:14px">Trip yang sudah selesai akan muncul di sini</p>
        </div>
        @endforelse

        <div class="mt-3">{{ $bookings->links() }}</div>
    </div>
</div>
</div>
</div>
@endsection
