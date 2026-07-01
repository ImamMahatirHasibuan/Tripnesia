@extends('layouts.app')
@section('title', 'Wishlist - Tripnesia')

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
        <h4 style="font-size:20px;font-weight:900;margin-bottom:20px">
            Wishlist <span style="font-size:14px;color:var(--gray);font-weight:400">({{ $wishlists->total() }} trip)</span>
        </h4>

        @if($wishlists->isEmpty())
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:64px;text-align:center">
            <div style="font-size:48px;margin-bottom:16px">💖</div>
            <h5 style="font-weight:700;margin-bottom:8px">Wishlist Kosong</h5>
            <p style="color:var(--gray);font-size:14px;margin-bottom:24px">Simpan trip favoritmu agar mudah ditemukan</p>
            <a href="{{ route('trips.index') }}" class="btn-yellow text-decoration-none d-inline-block" style="padding:12px 28px;border-radius:10px;font-size:14px">Cari Trip</a>
        </div>
        @else
        <div class="row g-3">
            @foreach($wishlists as $w)
            @php $trip = $w->trip; @endphp
            <div class="col-md-6 col-xl-4">
                <div class="trip-card" onclick="window.location='{{ route('trips.show',$trip) }}'">
                    <div class="trip-card-img">
                        <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}">
                        @if($trip->is_bestseller)
                            <span class="trip-card-badge badge-bestseller">Bestseller</span>
                        @elseif($trip->has_promo)
                            <span class="trip-card-badge badge-promo">Promo</span>
                        @else
                            <span class="trip-card-badge badge-open-trip">Open Trip</span>
                        @endif
                        <button class="btn-wishlist active" data-trip-id="{{ $trip->id }}" title="Hapus dari Wishlist" onclick="event.stopPropagation()">
                            <i class="bi bi-heart-fill"></i>
                        </button>
                    </div>
                    <div class="trip-card-body">
                        <div class="trip-location"><i class="bi bi-geo-alt" style="font-size:10px"></i> {{ $trip->location }}</div>
                        <div class="trip-title">{{ $trip->title }}</div>
                        @if($trip->upcomingDepartures->isNotEmpty())
                        <div class="trip-dates"><i class="bi bi-calendar3"></i>{{ $trip->upcomingDepartures->first()->departure_date->format('d M Y') }}</div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <div class="trip-price">{{ $trip->display_price }}<span class="per"> / orang</span></div>
                            <div class="trip-rating"><i class="bi bi-star-fill star-icon"></i><strong style="font-size:12px;color:var(--dark)">{{ number_format($trip->average_rating,1) }}</strong></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $wishlists->links() }}</div>
        @endif
    </div>
</div>
</div>
</div>
@endsection
