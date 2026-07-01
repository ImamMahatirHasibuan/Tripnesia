@extends('layouts.app')

@section('title', 'Tripnesia - Open Trip, Easy Go!')

@section('content')

<!-- ===== HERO SECTION ===== -->
<section class="hero-section" style="
    background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.45)),
                url('https://images.unsplash.com/photo-1506953823976-52e1fdc0149a?w=1600&q=80') center/cover no-repeat;
    min-height: 580px;
    position: relative;
    display: flex;
    align-items: center;
">
    <div class="container" style="padding-top:40px;padding-bottom:80px">
        <div class="row align-items-center">
            <!-- Left: Hero Text -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div style="display:inline-block;background:var(--yellow);color:#fff;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:20px">
                    #GoExplore
                </div>
                <h1 style="font-size:clamp(32px,5vw,52px);font-weight:900;color:#fff;line-height:1.1;margin-bottom:16px;letter-spacing:-1px">
                    Open Trip, Seru<br>Tanpa Ribet!
                </h1>
                <p style="font-size:15px;color:rgba(255,255,255,0.85);line-height:1.7;margin-bottom:28px;max-width:440px">
                    Gabung trip bareng traveler lain ke destinasi impianmu. Harga transparan, berangkat pasti!
                </p>
                <a href="{{ route('trips.index') }}" class="btn-yellow d-inline-flex align-items-center gap-2" style="padding:13px 28px;font-size:15px;border-radius:50px">
                    Lihat Trip Sekarang
                    <span style="width:26px;height:26px;background:rgba(255,255,255,0.2);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px">
                        <i class="bi bi-arrow-right"></i>
                    </span>
                </a>
            </div>

            <!-- Right: Search Card -->
            <div class="col-lg-5 offset-lg-1">
                <div class="search-card">
                    <!-- Tabs -->
                    <ul class="nav nav-pills mb-4" id="tripTypeTabs">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#semua">
                                <i class="bi bi-people"></i> Semua Trip
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#open">
                                <i class="bi bi-globe"></i> Open Trip
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#private">
                                <i class="bi bi-person-check"></i> Private Trip
                            </button>
                        </li>
                    </ul>

                    <form action="{{ route('trips.index') }}" method="GET">
                        <!-- Tujuan -->
                        <div class="mb-3">
                            <label class="search-label">Tujuan</label>
                            <div style="position:relative">
                                <i class="bi bi-geo-alt" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:14px"></i>
                                <input type="text" name="q" class="search-input" placeholder="Mau ke mana?" style="padding-left:36px" value="{{ request('q') }}">
                            </div>
                        </div>

                        <!-- Row: Date & Type -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="search-label">Tanggal Berangkat</label>
                                <div style="position:relative">
                                    <i class="bi bi-calendar3" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:13px"></i>
                                    <input type="date" name="date" class="search-input" style="padding-left:36px" value="{{ request('date') }}">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="search-label">Tipe Trip</label>
                                <select name="type" class="search-select">
                                    <option value="">Semua Tipe</option>
                                    <option value="open_trip" {{ request('type') === 'open_trip' ? 'selected' : '' }}>Open Trip</option>
                                    <option value="private_trip" {{ request('type') === 'private_trip' ? 'selected' : '' }}>Private Trip</option>
                                </select>
                            </div>
                        </div>

                        <!-- Harga -->
                        <div class="mb-4">
                            <label class="search-label">Harga Maksimal</label>
                            <select name="max_price" class="search-select">
                                <option value="">Semua Harga</option>
                                <option value="500000">Rp 500.000</option>
                                <option value="1000000">Rp 1.000.000</option>
                                <option value="2000000">Rp 2.000.000</option>
                                <option value="5000000">Rp 5.000.000</option>
                            </select>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn-search-hero">
                            <i class="bi bi-search"></i> Cari Trip
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURES BAR ===== -->
<section class="container">
    <div class="features-bar">
        <div class="row align-items-center g-3">
            <div class="col-md col-6">
                <div class="feature-item">
                    <div class="feature-icon-wrap green"><i class="bi bi-check-circle"></i></div>
                    <div>
                        <div class="feature-label">Berangkat Pasti</div>
                        <div class="feature-desc">Trip dijamin berangkat setiap minggunya</div>
                    </div>
                </div>
            </div>
            <div class="col-md col-6">
                <div class="feature-item">
                    <div class="feature-icon-wrap orange"><i class="bi bi-briefcase"></i></div>
                    <div>
                        <div class="feature-label">Harga Transparan</div>
                        <div class="feature-desc">Tidak ada biaya tersembunyi, semua jelas</div>
                    </div>
                </div>
            </div>
            <div class="col-md col-6">
                <div class="feature-item">
                    <div class="feature-icon-wrap pink"><i class="bi bi-heart-pulse"></i></div>
                    <div>
                        <div class="feature-label">Trip Berkualitas</div>
                        <div class="feature-desc">Itinerary terbaik, fasilitas nyaman</div>
                    </div>
                </div>
            </div>
            <div class="col-md col-6">
                <div class="feature-item">
                    <div class="feature-icon-wrap purple"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="feature-label">Traveler Seru</div>
                        <div class="feature-desc">Gabung dengan traveler lain, tambah teman</div>
                    </div>
                </div>
            </div>
            <div class="col-md col-6">
                <div class="feature-item">
                    <div class="feature-icon-wrap blue"><i class="bi bi-clock"></i></div>
                    <div>
                        <div class="feature-label">Bantuan 24/7</div>
                        <div class="feature-desc">CS siap membantu kapan saja</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== RECOMMENDED TRIPS ===== -->
<section class="section-spacing">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><span class="sparkle">✦</span> Rekomendasi Open Trip</h2>
            <a href="{{ route('trips.index') }}" class="see-all">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="row g-3">
            @foreach($featuredTrips as $trip)
            <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                <div class="trip-card" onclick="window.location='{{ route('trips.show', $trip) }}'">
                    <div class="trip-card-img">
                        <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}" loading="lazy">

                        <!-- Badge -->
                        @if($trip->is_bestseller)
                            <span class="trip-card-badge badge-bestseller">Bestseller</span>
                        @elseif($trip->has_promo)
                            <span class="trip-card-badge badge-promo">Promo</span>
                        @else
                            <span class="trip-card-badge badge-open-trip">Open Trip</span>
                        @endif

                        <!-- Wishlist -->
                        <button class="btn-wishlist {{ $trip->isWishlistedBy(auth()->user()) ? 'active' : '' }}"
                                data-trip-id="{{ $trip->id }}"
                                title="Simpan ke Wishlist">
                            <i class="{{ $trip->isWishlistedBy(auth()->user()) ? 'bi bi-heart-fill' : 'bi bi-bookmark' }}"></i>
                        </button>
                    </div>
                    <div class="trip-card-body">
                        <div class="trip-location">
                            <i class="bi bi-geo-alt" style="font-size:10px"></i>
                            {{ $trip->location }}
                        </div>
                        <div class="trip-title">{{ $trip->title }}</div>
                        @if($trip->upcomingDepartures->isNotEmpty())
                        <div class="trip-dates">
                            <i class="bi bi-calendar3"></i>
                            {{ $trip->upcomingDepartures->first()->departure_date->format('d M Y') }}
                            ({{ $trip->duration }} Hari)
                        </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="trip-price">
                                {{ $trip->display_price }}<span class="per"> / orang</span>
                            </div>
                        </div>
                        <div class="trip-rating mt-1">
                            <i class="bi bi-star-fill star-icon"></i>
                            <strong style="font-size:12px;color:var(--dark)">{{ number_format($trip->average_rating, 1) }}</strong>
                            <span>({{ $trip->reviews_count }})</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== STATS BAR ===== -->
<section class="stats-bar">
    <div class="container">
        <div class="row text-center">
            <div class="col-3">
                <div class="stat-item">
                    <div class="stat-number">{{ number_format($totalStats['travelers'] / 1000, 0) }}K+</div>
                    <div class="stat-label"><i class="bi bi-people me-1"></i>Happy Traveler</div>
                </div>
            </div>
            <div class="col-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalStats['destinations'] }}+</div>
                    <div class="stat-label"><i class="bi bi-geo-alt me-1"></i>Destinasi</div>
                </div>
            </div>
            <div class="col-3">
                <div class="stat-item">
                    <div class="stat-number">{{ number_format($totalStats['trips'], 0) }}+</div>
                    <div class="stat-label"><i class="bi bi-heart me-1" style="color:var(--yellow)"></i>Trip Berangkat</div>
                </div>
            </div>
            <div class="col-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $totalStats['rating'] }}/5</div>
                    <div class="stat-label"><i class="bi bi-star me-1" style="color:var(--yellow)"></i>Rating Review</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== POPULAR DESTINATIONS ===== -->
<section class="section-spacing" style="background:var(--light-gray)">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><span class="sparkle">✦</span> Destinasi Populer</h2>
            <a href="{{ route('destinations.index') }}" class="see-all">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="row g-3">
            @php
            $destImages = [
                'Bali'          => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400&q=80',
                'Lombok'        => 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=400&q=80',
                'Labuan Bajo'   => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=400&q=80',
                'Bromo'         => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&q=80',
                'Raja Ampat'    => 'https://images.unsplash.com/photo-1586968702461-7fc40bf7898b?w=400&q=80',
                'Belitung'      => 'https://images.unsplash.com/photo-1518707946734-1ad9c7dacd37?w=400&q=80',
                'Flores'        => 'https://images.unsplash.com/photo-1580677432735-e0fe3e38deab?w=400&q=80',
                'Yogyakarta'    => 'https://images.unsplash.com/photo-1570882072765-5bb36a09fafa?w=400&q=80',
            ];
            @endphp

            @foreach($popularDestinations->take(8) as $dest)
            <div class="col-lg-3 col-md-4 col-6">
                <a href="{{ route('destinations.show', $dest->destination) }}" class="text-decoration-none">
                    <div class="destination-card">
                        <img src="{{ $destImages[$dest->destination] ?? 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=400&q=80' }}"
                             alt="{{ $dest->destination }}" loading="lazy">
                        <div class="destination-overlay">
                            <div class="destination-name">{{ $dest->destination }}</div>
                            <div class="destination-count">{{ $dest->trip_count }} trip tersedia</div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="section-spacing">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title justify-content-center"><span class="sparkle">✦</span> Kata Traveler Kami</h2>
            <p style="font-size:14px;color:var(--gray);margin-top:8px">Ribuan traveler sudah merasakan pengalaman seru bersama Tripnesia</p>
        </div>

        <div class="row g-3">
            @php
            $testimonials = [
                ['name' => 'Sarah K.', 'location' => 'Jakarta', 'text' => 'Trip ke Labuan Bajo luar biasa! Pemandangannya indah, guide-nya ramah dan profesional. Pasti balik lagi!', 'rating' => 5, 'avatar' => 'https://i.pravatar.cc/60?img=1'],
                ['name' => 'Budi S.', 'location' => 'Surabaya', 'text' => 'Harga sangat terjangkau untuk fasilitas yang diberikan. Booking mudah dan proses pembayarannya cepat.', 'rating' => 5, 'avatar' => 'https://i.pravatar.cc/60?img=3'],
                ['name' => 'Dina R.', 'location' => 'Bandung', 'text' => 'Solo trip pertamaku dan Tripnesia bikin nyaman banget. Ketemu teman baru yang asik selama perjalanan.', 'rating' => 5, 'avatar' => 'https://i.pravatar.cc/60?img=5'],
            ];
            @endphp

            @foreach($testimonials as $testi)
            <div class="col-md-4">
                <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:24px;height:100%">
                    <div class="d-flex mb-3">
                        @for($i = 0; $i < $testi['rating']; $i++)
                        <i class="bi bi-star-fill star-icon me-1"></i>
                        @endfor
                    </div>
                    <p style="font-size:14px;color:var(--dark);line-height:1.7;margin-bottom:20px">"{{ $testi['text'] }}"</p>
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $testi['avatar'] }}" alt="{{ $testi['name'] }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $testi['name'] }}</div>
                            <div style="font-size:12px;color:var(--gray)">{{ $testi['location'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== CTA SECTION ===== -->
<section style="background:linear-gradient(135deg, var(--yellow) 0%, #F97316 100%);padding:64px 0">
    <div class="container text-center">
        <h2 style="font-size:32px;font-weight:900;color:#fff;margin-bottom:12px">Siap Mulai Petualangan?</h2>
        <p style="font-size:15px;color:rgba(255,255,255,0.85);margin-bottom:32px">Daftarkan dirimu sekarang dan dapatkan notifikasi trip terbaru!</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('register') }}" style="background:#fff;color:var(--yellow-dark);border:none;font-weight:700;font-size:15px;border-radius:50px;padding:13px 32px;text-decoration:none;transition:all 0.15s">
                Daftar Gratis
            </a>
            <a href="{{ route('about') }}" style="background:rgba(255,255,255,0.2);color:#fff;border:2px solid rgba(255,255,255,0.5);font-weight:700;font-size:15px;border-radius:50px;padding:13px 32px;text-decoration:none;transition:all 0.15s">
                Tentang Kami
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Sync tab with form type input
    document.querySelectorAll('#tripTypeTabs .nav-link').forEach(tab => {
        tab.addEventListener('click', function() {
            const type = this.dataset.bsTarget;
        });
    });
</script>
@endpush
