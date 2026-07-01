@extends('layouts.app')

@section('title', $destination . ' - Destinasi Wisata Tripnesia')
@section('meta_description', 'Trip open trip ke ' . $destination . '. Temukan paket perjalanan terbaik dengan harga terjangkau bersama Tripnesia.')

@section('content')

{{-- ===== HERO DESTINASI ===== --}}
@php
$heroImages = [
    'Labuan Bajo'  => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=1400&q=80',
    'Bromo'        => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1400&q=80',
    'Belitung'     => 'https://images.unsplash.com/photo-1544551763-92ab472cad5d?w=1400&q=80',
    'Raja Ampat'   => 'https://images.unsplash.com/photo-1586968702461-7fc40bf7898b?w=1400&q=80',
    'Tumpak Sewu'  => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1400&q=80',
    'Nusa Penida'  => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1400&q=80',
    'Pulau Komodo' => 'https://images.unsplash.com/photo-1586523963981-e0327ee4d8c0?w=1400&q=80',
    'Rinjani'      => 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=1400&q=80',
];
$heroImg = $heroImages[$destination] ?? 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1400&q=80';
@endphp

<section style="
    background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.55)),
                url('{{ $heroImg }}') center/cover no-repeat;
    padding: 64px 0 72px;
    position: relative;
">
    <div class="container">
        {{-- Breadcrumb --}}
        <nav style="font-size:13px;color:rgba(255,255,255,0.7);margin-bottom:20px">
            <a href="{{ route('home') }}" style="color:rgba(255,255,255,0.7);text-decoration:none">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('destinations.index') }}" style="color:rgba(255,255,255,0.7);text-decoration:none">Destinasi</a>
            <span class="mx-2">/</span>
            <span style="color:#fff;font-weight:600">{{ $destination }}</span>
        </nav>

        <div class="row align-items-end">
            <div class="col-lg-7">
                <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:600;margin-bottom:16px">
                    <i class="bi bi-geo-alt-fill" style="color:var(--yellow)"></i> {{ $location }}
                </div>
                <h1 style="font-size:clamp(28px,5vw,48px);font-weight:900;color:#fff;margin-bottom:12px;line-height:1.1">
                    {{ $destination }}
                </h1>
                <div style="display:flex;gap:20px;flex-wrap:wrap">
                    <div style="color:rgba(255,255,255,0.85);font-size:14px;display:flex;align-items:center;gap:6px">
                        <i class="bi bi-map" style="color:var(--yellow)"></i>
                        <strong>{{ $trips->total() }}</strong> trip tersedia
                    </div>
                    <div style="color:rgba(255,255,255,0.85);font-size:14px;display:flex;align-items:center;gap:6px">
                        <i class="bi bi-currency-dollar" style="color:var(--yellow)"></i>
                        Mulai <strong>Rp{{ number_format($trips->min('price'), 0, ',', '.') }}</strong>
                    </div>
                    <div style="color:rgba(255,255,255,0.85);font-size:14px;display:flex;align-items:center;gap:6px">
                        <i class="bi bi-star-fill" style="color:var(--yellow)"></i>
                        Rating <strong>4.8/5</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CONTENT ===== --}}
<section class="section-spacing" style="background:var(--light-gray);padding-top:32px">
<div class="container">

    {{-- Sort Bar --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px">
        <div style="font-size:14px;color:var(--gray)">
            Menampilkan <strong style="color:var(--dark)">{{ $trips->total() }}</strong> trip di {{ $destination }}
        </div>
        <form method="GET" class="d-flex align-items-center gap-2">
            <span style="font-size:13px;color:var(--gray)">Urutkan:</span>
            <select name="sort" class="search-select" style="width:auto;padding:7px 28px 7px 12px;font-size:13px" onchange="this.form.submit()">
                <option value="newest" {{ request('sort','newest')==='newest'?'selected':'' }}>Terbaru</option>
                <option value="price_asc" {{ request('sort')==='price_asc'?'selected':'' }}>Harga Termurah</option>
                <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>Harga Tertinggi</option>
                <option value="rating" {{ request('sort')==='rating'?'selected':'' }}>Rating Terbaik</option>
            </select>
        </form>
    </div>

    {{-- Trip Cards Grid --}}
    @if($trips->isEmpty())
    <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:64px;text-align:center">
        <div style="font-size:48px;margin-bottom:16px">🏝️</div>
        <h5 style="font-weight:700;margin-bottom:8px">Belum Ada Trip</h5>
        <p style="color:var(--gray);font-size:14px;margin-bottom:20px">Belum ada trip yang tersedia untuk destinasi ini</p>
        <a href="{{ route('destinations.index') }}" class="btn-yellow text-decoration-none d-inline-block" style="padding:10px 24px;border-radius:10px;font-size:13px">
            Lihat Destinasi Lain
        </a>
    </div>
    @else
    <div class="row g-3">
        @foreach($trips as $trip)
        <div class="col-lg-4 col-md-6">
            <div class="trip-card" onclick="window.location='{{ route('trips.show', $trip) }}'">
                <div class="trip-card-img" style="height:200px">
                    <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}" loading="lazy">

                    @if($trip->is_bestseller)
                        <span class="trip-card-badge badge-bestseller">Bestseller</span>
                    @elseif($trip->has_promo)
                        <span class="trip-card-badge badge-promo">Promo</span>
                    @else
                        <span class="trip-card-badge badge-open-trip">Open Trip</span>
                    @endif

                    <button class="btn-wishlist {{ $trip->isWishlistedBy(auth()->user()) ? 'active' : '' }}"
                            data-trip-id="{{ $trip->id }}"
                            onclick="event.stopPropagation()">
                        <i class="{{ $trip->isWishlistedBy(auth()->user()) ? 'bi bi-heart-fill' : 'bi bi-bookmark' }}"></i>
                    </button>
                </div>
                <div class="trip-card-body">
                    <div class="trip-title" style="font-size:15px">{{ $trip->title }}</div>

                    {{-- Trip meta --}}
                    <div style="display:flex;gap:12px;font-size:11px;color:var(--gray);margin:6px 0;flex-wrap:wrap">
                        <span><i class="bi bi-clock me-1"></i>{{ $trip->duration }} Hari</span>
                        @if($trip->upcomingDepartures->isNotEmpty())
                        <span><i class="bi bi-calendar3 me-1"></i>{{ $trip->upcomingDepartures->first()->departure_date->format('d M Y') }}</span>
                        <span><i class="bi bi-people me-1"></i>Sisa {{ $trip->upcomingDepartures->first()->quota_available }}</span>
                        @else
                        <span style="color:#EF4444"><i class="bi bi-x-circle me-1"></i>Habis</span>
                        @endif
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-top:8px">
                        <div>
                            @if($trip->has_promo && $trip->promo_price)
                            <div style="font-size:11px;color:#9CA3AF;text-decoration:line-through">
                                Rp{{ number_format($trip->price,0,',','.') }}
                            </div>
                            @endif
                            <div class="trip-price">
                                {{ $trip->display_price }}<span class="per"> / orang</span>
                            </div>
                        </div>
                        <div class="trip-rating">
                            <i class="bi bi-star-fill star-icon"></i>
                            <strong style="font-size:12px;color:var(--dark)">{{ number_format($trip->average_rating,1) }}</strong>
                            <span>({{ $trip->reviews_count }})</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $trips->links() }}
    </div>
    @endif

    {{-- Navigasi ke destinasi lain --}}
    <div style="margin-top:48px;text-align:center">
        <a href="{{ route('destinations.index') }}" style="color:var(--gray);text-decoration:none;font-size:14px;display:inline-flex;align-items:center;gap:8px">
            <i class="bi bi-arrow-left"></i> Lihat Semua Destinasi
        </a>
    </div>

</div>
</section>

@endsection
