@extends('layouts.app')

@section('title', 'Open Trip - Tripnesia')

@section('content')

<!-- HEADER HERO -->
<section style="background:linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.6)),url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1400&q=80') center/cover;padding:52px 0 64px">
    <div class="container text-center">
        <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:5px 16px;border-radius:20px;font-size:12px;font-weight:600;margin-bottom:18px">
            🎒 Open Trip Indonesia
        </div>
        <h1 style="font-size:clamp(26px,4vw,42px);font-weight:900;color:#fff;margin-bottom:12px;line-height:1.1">Semua Open Trip Tersedia</h1>
        <p style="color:rgba(255,255,255,0.85);font-size:15px;max-width:520px;margin:0 auto">Gabung bareng traveler lain, harga terjangkau, berangkat pasti setiap minggu!</p>
        <!-- Quick stats -->
        <div style="display:flex;justify-content:center;gap:32px;margin-top:24px;flex-wrap:wrap">
            @foreach([['bi-map','<strong>'.(\App\Models\Trip::active()->count()).'</strong> Trip Aktif'],['bi-calendar-check','<strong>Berangkat Pasti</strong> Tiap Minggu'],['bi-people','<strong>10K+</strong> Happy Traveler']] as $s)
            <div style="color:rgba(255,255,255,0.9);font-size:13px;display:flex;align-items:center;gap:7px">
                <i class="bi {{ $s[0] }}" style="color:var(--yellow);font-size:15px"></i>{!! $s[1] !!}
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-spacing" style="padding-top:40px;background:var(--light-gray)">
<div class="container">
<div class="row g-4">

    <!-- ===== FILTER SIDEBAR ===== -->
    <div class="col-lg-3">
        <div style="background:#fff;border-radius:16px;padding:24px;border:1px solid var(--border);position:sticky;top:80px">
            <h6 style="font-size:15px;font-weight:700;margin-bottom:20px;color:var(--dark)">Cari Trip</h6>
            <form action="{{ route('trips.index') }}" method="GET" id="filterForm">

                <!-- Search -->
                <div class="mb-4">
                    <div style="position:relative">
                        <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:13px"></i>
                        <input type="text" name="q" class="search-input" placeholder="Mau ke mana?" style="padding-left:36px" value="{{ request('q') }}">
                    </div>
                </div>

                <!-- Tanggal Keberangkatan -->
                <div class="mb-4">
                    <label class="search-label">Tanggal Keberangkatan</label>
                    <div style="position:relative">
                        <i class="bi bi-calendar3" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:13px"></i>
                        <input type="date" name="date" class="search-input" style="padding-left:36px" value="{{ request('date') }}">
                    </div>
                </div>

                <!-- Tipe Trip -->
                <div class="mb-4">
                    <label class="search-label">Tipe Trip</label>
                    <select name="type" class="search-select">
                        <option value="">Semua Tipe</option>
                        <option value="open_trip" {{ request('type') === 'open_trip' ? 'selected' : '' }}>Open Trip</option>
                        <option value="private_trip" {{ request('type') === 'private_trip' ? 'selected' : '' }}>Private Trip</option>
                    </select>
                </div>

                <!-- Destinasi -->
                <div class="mb-4">
                    <label class="search-label">Destinasi</label>
                    <select name="destination" class="search-select">
                        <option value="">Semua Destinasi</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest }}" {{ request('destination') === $dest ? 'selected' : '' }}>{{ $dest }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Harga Range -->
                <div class="mb-4">
                    <label class="search-label">Harga</label>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="number" name="min_price" class="search-input" placeholder="Min" value="{{ request('min_price', 450000) }}" style="font-size:12px;padding:8px 10px">
                        <span style="color:var(--gray);font-size:13px">-</span>
                        <input type="number" name="max_price" class="search-input" placeholder="Max" value="{{ request('max_price', 5000000) }}" style="font-size:12px;padding:8px 10px">
                    </div>
                    <div style="font-size:11px;color:var(--gray);margin-top:4px">
                        Rp{{ number_format(request('min_price', 450000),0,',','.') }} - Rp{{ number_format(request('max_price', 5000000),0,',','.') }}
                    </div>
                </div>

                <!-- Durasi -->
                <div class="mb-4">
                    <label class="search-label">Durasi</label>
                    <select name="duration" class="search-select">
                        <option value="">Semua Durasi</option>
                        <option value="1" {{ request('duration') == 1 ? 'selected' : '' }}>1 Hari</option>
                        <option value="2" {{ request('duration') == 2 ? 'selected' : '' }}>2 Hari 1 Malam</option>
                        <option value="3" {{ request('duration') == 3 ? 'selected' : '' }}>3 Hari 2 Malam</option>
                        <option value="4" {{ request('duration') == 4 ? 'selected' : '' }}>4 Hari 3 Malam</option>
                        <option value="5" {{ request('duration') == 5 ? 'selected' : '' }}>5 Hari+</option>
                    </select>
                </div>

                <button type="submit" class="btn-search-hero">
                    <i class="bi bi-funnel"></i> Terapkan Filter
                </button>

                @if(request()->anyFilled(['q','date','type','destination','min_price','max_price','duration']))
                <a href="{{ route('trips.index') }}" class="d-block text-center mt-2" style="font-size:13px;color:var(--gray)">Reset Filter</a>
                @endif
            </form>
        </div>
    </div>

    <!-- ===== TRIP LIST ===== -->
    <div class="col-lg-9">

        <!-- Top bar -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div style="font-size:14px;color:var(--gray)">
                @if(request()->anyFilled(['q','destination']))
                    Hasil pencarian untuk "<strong style="color:var(--dark)">{{ request('q') ?? request('destination') }}</strong>"
                @else
                    <strong style="color:var(--dark)">Semua Open Trip</strong>
                @endif
                — Menampilkan <strong>{{ $trips->total() }}</strong> trip tersedia
            </div>
            <div class="d-flex align-items-center gap-2">
                <span style="font-size:13px;color:var(--gray)">Urutkan:</span>
                <select class="search-select" style="width:auto;padding:6px 28px 6px 12px;font-size:13px" onchange="this.form.submit()" form="filterForm" name="sort">
                    <option value="newest" {{ request('sort','newest') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                </select>
            </div>
        </div>

        @if($trips->isEmpty())
        <div style="background:#fff;border-radius:16px;padding:64px;text-align:center;border:1px solid var(--border)">
            <div style="font-size:48px;margin-bottom:16px">🏝️</div>
            <h5 style="font-weight:700;margin-bottom:8px">Trip Tidak Ditemukan</h5>
            <p style="color:var(--gray);font-size:14px">Coba ubah filter atau kata kunci pencarian</p>
            <a href="{{ route('trips.index') }}" class="btn-yellow mt-3 d-inline-block">Reset Pencarian</a>
        </div>
        @else
        <div class="row g-3">
            @foreach($trips as $trip)
            <div class="col-12">
                <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden;display:flex;transition:all 0.2s" class="trip-list-card">
                    <!-- Image -->
                    <div style="width:220px;flex-shrink:0;position:relative;overflow:hidden">
                        <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}"
                             style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s">
                        @if($trip->is_bestseller)
                            <span class="trip-card-badge badge-bestseller">Bestseller</span>
                        @elseif($trip->has_promo)
                            <span class="trip-card-badge badge-promo">Promo</span>
                        @else
                            <span class="trip-card-badge badge-open-trip">Open Trip</span>
                        @endif
                    </div>

                    <!-- Content -->
                    <div style="flex:1;padding:20px 24px;display:flex;flex-direction:column;justify-content:space-between">
                        <div>
                            <div class="trip-location mb-1">
                                <i class="bi bi-geo-alt" style="font-size:11px"></i> {{ $trip->destination }}, {{ $trip->location }}
                            </div>
                            <h5 style="font-size:17px;font-weight:800;color:var(--dark);margin-bottom:8px">{{ $trip->title }}</h5>
                            <div class="d-flex gap-3 flex-wrap" style="font-size:12px;color:var(--gray);margin-bottom:10px">
                                <span><i class="bi bi-clock me-1"></i>{{ $trip->duration }} Hari {{ $trip->duration - 1 }} Malam</span>
                                @if($trip->upcomingDepartures->isNotEmpty())
                                <span><i class="bi bi-calendar3 me-1"></i>{{ $trip->upcomingDepartures->first()->departure_date->format('d M Y') }}</span>
                                <span><i class="bi bi-people me-1"></i>Sisa {{ $trip->upcomingDepartures->first()->quota_available }} kursi</span>
                                @endif
                                <span><i class="bi bi-tag me-1"></i>{{ $trip->type === 'open_trip' ? 'Open Trip' : 'Private Trip' }}</span>
                            </div>
                            <div class="trip-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= round($trip->average_rating) ? '-fill' : '' }} star-icon" style="font-size:11px"></i>
                                @endfor
                                <strong style="font-size:12px;color:var(--dark);margin-left:2px">{{ number_format($trip->average_rating,1) }}</strong>
                                <span style="font-size:11px;color:var(--gray)">({{ $trip->reviews_count }} ulasan)</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-3">
                            <div>
                                @if($trip->has_promo && $trip->promo_price)
                                    <div style="font-size:11px;color:var(--gray);text-decoration:line-through">Rp{{ number_format($trip->price,0,',','.') }}</div>
                                @endif
                                <div style="font-size:18px;font-weight:800;color:var(--dark)">
                                    Mulai dari {{ $trip->display_price }}<span style="font-size:12px;font-weight:400;color:var(--gray)"> / orang</span>
                                </div>
                            </div>
                            <a href="{{ route('trips.show', $trip) }}" class="btn-yellow d-flex align-items-center gap-2" style="padding:9px 20px;font-size:13px;text-decoration:none">
                                Lihat Detail <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Wishlist -->
                    <div style="padding:16px;display:flex;align-items:flex-start">
                        <button class="btn-wishlist {{ $trip->isWishlistedBy(auth()->user()) ? 'active' : '' }}"
                                data-trip-id="{{ $trip->id }}"
                                style="position:static;background:var(--light-gray);width:36px;height:36px;border-radius:8px">
                            <i class="{{ $trip->isWishlistedBy(auth()->user()) ? 'bi bi-heart-fill' : 'bi bi-bookmark' }}"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $trips->links() }}
        </div>
        @endif

    </div>
</div>
</div>
</section>

@push('styles')
<style>
    .trip-list-card:hover { box-shadow:0 8px 24px rgba(0,0,0,0.08); border-color:transparent !important; transform:translateY(-2px); }
    .trip-list-card:hover img { transform:scale(1.05); }
</style>
@endpush
@endsection
