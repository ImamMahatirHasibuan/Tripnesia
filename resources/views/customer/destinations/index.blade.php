@extends('layouts.app')

@section('title', 'Destinasi Wisata - Tripnesia')
@section('meta_description', 'Jelajahi berbagai destinasi indah di Indonesia. Temukan trip impianmu ke Bali, Labuan Bajo, Raja Ampat, Bromo, dan masih banyak lagi.')

@section('content')

{{-- ===== HERO ===== --}}
<section style="
    background: linear-gradient(to bottom, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.3) 60%, rgba(0,0,0,0.55) 100%),
                url('https://images.unsplash.com/photo-1501179691627-eeaa65ea017c?w=1600&q=80') center/cover no-repeat;
    padding: 72px 0 80px;
    text-align: center;
">
    <div class="container">
        <div style="display:inline-block;background:rgba(255,255,255,0.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.3);color:#fff;padding:6px 18px;border-radius:24px;font-size:13px;font-weight:600;margin-bottom:20px">
            🗺️ Jelajahi Indonesia
        </div>
        <h1 style="font-size:clamp(28px,5vw,48px);font-weight:900;color:#fff;margin-bottom:14px;line-height:1.1">
            Temukan Destinasi Impianmu
        </h1>
        <p style="font-size:16px;color:rgba(255,255,255,0.85);max-width:520px;margin:0 auto 32px;line-height:1.7">
            Jelajahi berbagai destinasi indah yang siap untuk kamu kunjungi bersama Tripnesia.
        </p>

        {{-- Search Bar --}}
        <form action="{{ route('trips.index') }}" method="GET" style="max-width:480px;margin:0 auto">
            <div style="display:flex;background:#fff;border-radius:50px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.2)">
                <div style="flex:1;display:flex;align-items:center;padding:0 20px;gap:10px">
                    <i class="bi bi-search" style="color:#9CA3AF;font-size:15px;flex-shrink:0"></i>
                    <input type="text" name="q" placeholder="Cari destinasi..." style="border:none;outline:none;font-size:14px;color:var(--dark);width:100%;background:transparent">
                </div>
                <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:14px 28px;font-size:14px;font-weight:700;cursor:pointer;border-radius:0 50px 50px 0;white-space:nowrap">
                    Cari Trip
                </button>
            </div>
        </form>
    </div>
</section>

{{-- ===== STATS BAR ===== --}}
<div style="background:#fff;border-bottom:1px solid var(--border)">
    <div class="container">
        <div class="row text-center" style="padding:20px 0">
            <div class="col-4">
                <div style="font-size:22px;font-weight:900;color:var(--dark)">{{ $destinations->count() }}+</div>
                <div style="font-size:12px;color:var(--gray)">Destinasi</div>
            </div>
            <div class="col-4">
                <div style="font-size:22px;font-weight:900;color:var(--dark)">{{ \App\Models\Trip::active()->count() }}+</div>
                <div style="font-size:12px;color:var(--gray)">Open Trip Tersedia</div>
            </div>
            <div class="col-4">
                <div style="font-size:22px;font-weight:900;color:var(--dark)">10K+</div>
                <div style="font-size:12px;color:var(--gray)">Happy Traveler</div>
            </div>
        </div>
    </div>
</div>

{{-- ===== DESTINATION GRID ===== --}}
<section class="section-spacing" style="background:var(--light-gray)">
<div class="container">

    <div style="text-align:center;margin-bottom:40px">
        <h2 style="font-size:28px;font-weight:900;color:var(--dark);margin-bottom:8px">
            Semua Destinasi
        </h2>
        <p style="font-size:14px;color:var(--gray)">Pilih destinasi favoritmu dan mulai petualangan</p>
    </div>

    @php
    $destImages = [
        'Labuan Bajo'  => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=600&q=80',
        'Bromo'        => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80',
        'Belitung'     => 'https://images.unsplash.com/photo-1544551763-92ab472cad5d?w=600&q=80',
        'Raja Ampat'   => 'https://images.unsplash.com/photo-1586968702461-7fc40bf7898b?w=600&q=80',
        'Tumpak Sewu'  => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80',
        'Nusa Penida'  => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80',
        'Pulau Komodo' => 'https://images.unsplash.com/photo-1586523963981-e0327ee4d8c0?w=600&q=80',
        'Rinjani'      => 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=600&q=80',
        'Bali'         => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=600&q=80',
        'Lombok'       => 'https://images.unsplash.com/photo-1573790387438-4da905039392?w=600&q=80',
        'Yogyakarta'   => 'https://images.unsplash.com/photo-1570882072765-5bb36a09fafa?w=600&q=80',
        'Flores'       => 'https://images.unsplash.com/photo-1580677432735-e0fe3e38deab?w=600&q=80',
    ];
    $destColors = ['#F59E0B','#3B82F6','#10B981','#8B5CF6','#EF4444','#EC4899','#14B8A6','#F97316'];
    @endphp

    <div class="row g-4">
        @foreach($destinations as $i => $dest)
        @php
            $imgUrl   = $destImages[$dest->destination] ?? 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=600&q=80';
            $color    = $destColors[$i % count($destColors)];
        @endphp

        <div class="col-xl-3 col-lg-4 col-md-6">
            <a href="{{ route('destinations.show', $dest->destination) }}" class="text-decoration-none d-block dest-card">

                <div style="
                    background:#fff;
                    border-radius:20px;
                    overflow:hidden;
                    border:1px solid var(--border);
                    transition:all 0.25s;
                    height:100%;
                ">
                    {{-- Image --}}
                    <div style="position:relative;height:200px;overflow:hidden">
                        <img src="{{ $imgUrl }}"
                             alt="{{ $dest->destination }}"
                             loading="lazy"
                             style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s">

                        {{-- Overlay --}}
                        <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.1) 60%,transparent 100%)"></div>

                        {{-- Trip count badge --}}
                        <div style="position:absolute;top:14px;right:14px;background:rgba(255,255,255,0.95);border-radius:20px;padding:4px 12px;font-size:11px;font-weight:700;color:var(--dark)">
                            {{ $dest->trip_count }} Trip
                        </div>

                        {{-- Destination name on image --}}
                        <div style="position:absolute;bottom:14px;left:16px;right:16px">
                            <div style="font-size:18px;font-weight:900;color:#fff;text-shadow:0 1px 4px rgba(0,0,0,0.4)">{{ $dest->destination }}</div>
                            <div style="font-size:12px;color:rgba(255,255,255,0.85);margin-top:2px">
                                <i class="bi bi-geo-alt-fill me-1" style="font-size:10px"></i>{{ $dest->location }}
                            </div>
                        </div>
                    </div>

                    {{-- Info bar --}}
                    <div style="padding:14px 16px;display:flex;justify-content:space-between;align-items:center">
                        <div>
                            <div style="font-size:11px;color:var(--gray);margin-bottom:2px">Mulai dari</div>
                            <div style="font-size:15px;font-weight:800;color:var(--dark)">
                                Rp{{ number_format($dest->min_price, 0, ',', '.') }}
                                <span style="font-size:11px;font-weight:400;color:var(--gray)">/orang</span>
                            </div>
                        </div>
                        <div style="
                            width:36px;height:36px;
                            background:{{ $color }}20;
                            border-radius:50%;
                            display:flex;align-items:center;justify-content:center;
                            color:{{ $color }};
                            font-size:14px;
                            flex-shrink:0;
                            transition:all 0.2s;
                        " class="dest-arrow">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </div>

            </a>
        </div>
        @endforeach
    </div>

    @if($destinations->isEmpty())
    <div style="text-align:center;padding:64px;background:#fff;border-radius:16px;border:1px solid var(--border)">
        <div style="font-size:48px;margin-bottom:12px">🏝️</div>
        <h5 style="font-weight:700;margin-bottom:8px">Belum Ada Destinasi</h5>
        <p style="color:var(--gray)">Trip akan segera hadir!</p>
    </div>
    @endif

</div>
</section>

{{-- ===== WHY TRIPNESIA ===== --}}
<section class="section-spacing" style="background:#fff">
<div class="container">
    <div style="text-align:center;margin-bottom:40px">
        <h2 style="font-size:26px;font-weight:900;color:var(--dark);margin-bottom:8px">Kenapa Pilih Tripnesia?</h2>
        <p style="font-size:14px;color:var(--gray)">Kami memastikan perjalananmu menjadi pengalaman terbaik</p>
    </div>
    <div class="row g-3">
        @php
        $whys = [
            ['icon'=>'bi-check-circle-fill','color'=>'#10B981','bg'=>'#D1FAE5','title'=>'Berangkat Pasti','desc'=>'Trip dijamin berangkat setiap minggunya, tidak ada pembatalan sepihak.'],
            ['icon'=>'bi-shield-check','color'=>'#3B82F6','bg'=>'#DBEAFE','title'=>'Pembayaran Aman','desc'=>'Transaksi diproses via Midtrans yang terenkripsi dan terpercaya.'],
            ['icon'=>'bi-people-fill','color'=>'#8B5CF6','bg'=>'#EDE9FE','title'=>'Guide Profesional','desc'=>'Dipandu oleh tour leader berpengalaman dan bersertifikat.'],
            ['icon'=>'bi-headset','color'=>'#F59E0B','bg'=>'#FEF3C7','title'=>'Bantuan 24/7','desc'=>'Customer service kami siap membantu kapan saja kamu butuhkan.'],
        ];
        @endphp
        @foreach($whys as $w)
        <div class="col-md-6 col-lg-3">
            <div style="background:var(--light-gray);border-radius:16px;padding:24px;height:100%">
                <div style="width:48px;height:48px;background:{{ $w['bg'] }};border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:16px">
                    <i class="bi {{ $w['icon'] }}" style="font-size:22px;color:{{ $w['color'] }}"></i>
                </div>
                <div style="font-size:15px;font-weight:700;color:var(--dark);margin-bottom:6px">{{ $w['title'] }}</div>
                <p style="font-size:13px;color:var(--gray);line-height:1.7;margin:0">{{ $w['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>

@push('styles')
<style>
    .dest-card:hover > div {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.12);
        border-color: transparent !important;
    }
    .dest-card:hover img { transform: scale(1.08); }
    .dest-card:hover .dest-arrow { transform: translateX(4px); }
</style>
@endpush

@endsection
