@extends('layouts.app')

@section('title', 'Blog & Artikel - Tripnesia')
@section('meta_description', 'Tips, inspirasi, dan panduan perjalanan dari tim Tripnesia. Baca artikel terbaru seputar travelling Indonesia.')

@section('content')

{{-- ===== HERO ===== --}}
<section style="background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.6)),url('https://images.unsplash.com/photo-1519451241324-20b4ea2c4220?w=1400&q=80') center/cover;padding:56px 0 64px;text-align:center">
    <div class="container">
        <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:5px 16px;border-radius:20px;font-size:12px;font-weight:600;margin-bottom:18px">
            ✍️ Blog & Artikel
        </div>
        <h1 style="font-size:clamp(26px,4vw,42px);font-weight:900;color:#fff;margin-bottom:12px">Tips & Inspirasi Travelling</h1>
        <p style="color:rgba(255,255,255,0.85);font-size:15px;max-width:500px;margin:0 auto">Panduan, tips, dan cerita inspiratif seputar travelling Indonesia</p>
    </div>
</section>

{{-- ===== CONTENT ===== --}}
<section class="section-spacing" style="background:var(--light-gray)">
<div class="container">
<div class="row g-4">

    {{-- MAIN CONTENT --}}
    <div class="col-lg-8">

        {{-- Category Tabs --}}
        <div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap">
            @php
            $cats = ['Semua'=>'', 'Tips Travel'=>'tips', 'Destinasi'=>'destinasi', 'Kuliner'=>'kuliner', 'Cerita Traveler'=>'cerita', 'Event'=>'event'];
            $activeCat = request('cat','');
            @endphp
            @foreach($cats as $label => $val)
            <a href="{{ route('blog.index', $val ? ['cat'=>$val] : []) }}"
               style="padding:7px 18px;border-radius:20px;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s;{{ $activeCat===$val ? 'background:var(--yellow);color:#fff' : 'background:#fff;color:var(--gray);border:1px solid var(--border)' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        {{-- Featured Article --}}
        @php
        $featured = [
            'title'    => '10 Tips Packing Efisien untuk Open Trip',
            'excerpt'  => 'Bawa barang yang tepat, tinggalkan sisanya di rumah. Packing yang efisien bisa membuat perjalananmu jauh lebih nyaman dan menyenangkan, terutama untuk open trip yang melibatkan banyak aktivitas outdoor.',
            'cat'      => 'Tips Travel',
            'date'     => '18 Mei 2024',
            'author'   => 'Tripnesia Team',
            'img'      => 'https://images.unsplash.com/photo-1553531384-cc64ac80f931?w=800&q=80',
            'read'     => '5 menit',
        ];
        @endphp
        <div style="background:#fff;border-radius:20px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px">
            <div style="position:relative;height:280px;overflow:hidden">
                <img src="{{ $featured['img'] }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s" class="blog-img-hover">
                <span style="position:absolute;top:16px;left:16px;background:var(--yellow);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700">
                    {{ $featured['cat'] }}
                </span>
            </div>
            <div style="padding:24px">
                <h2 style="font-size:20px;font-weight:800;color:var(--dark);margin-bottom:10px;line-height:1.3">{{ $featured['title'] }}</h2>
                <p style="font-size:14px;color:var(--gray);line-height:1.8;margin-bottom:16px">{{ $featured['excerpt'] }}</p>
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                    <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:var(--gray)">
                        <span><i class="bi bi-person me-1"></i>{{ $featured['author'] }}</span>
                        <span><i class="bi bi-calendar3 me-1"></i>{{ $featured['date'] }}</span>
                        <span><i class="bi bi-clock me-1"></i>{{ $featured['read'] }} baca</span>
                    </div>
                    <a href="#" style="font-size:13px;font-weight:700;color:var(--yellow);text-decoration:none;display:flex;align-items:center;gap:4px">
                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Article Grid --}}
        @php
        $articles = [
            ['title'=>'Destinasi Tersembunyi di Labuan Bajo yang Wajib Dikunjungi','cat'=>'Destinasi','date'=>'12 Mei 2024','img'=>'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=400&q=80','read'=>'4 menit'],
            ['title'=>'Persiapan Sebelum Ikut Open Trip: Checklist Lengkap','cat'=>'Tips Travel','date'=>'8 Mei 2024','img'=>'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=400&q=80','read'=>'6 menit'],
            ['title'=>'Kuliner Khas NTT yang Wajib Dicoba Saat Ke Labuan Bajo','cat'=>'Kuliner','date'=>'2 Mei 2024','img'=>'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=400&q=80','read'=>'3 menit'],
            ['title'=>'Cerita Solo Traveler: Pertama Kali Ikut Open Trip','cat'=>'Cerita Traveler','date'=>'28 Apr 2024','img'=>'https://images.unsplash.com/photo-1527631746610-bca00a040d60?w=400&q=80','read'=>'7 menit'],
            ['title'=>'5 Spot Foto Terbaik di Bromo yang Harus Kamu Kunjungi','cat'=>'Destinasi','date'=>'20 Apr 2024','img'=>'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&q=80','read'=>'4 menit'],
            ['title'=>'Tips Hemat Budget untuk Open Trip Jarak Jauh','cat'=>'Tips Travel','date'=>'15 Apr 2024','img'=>'https://images.unsplash.com/photo-1553531384-cc64ac80f931?w=400&q=80','read'=>'5 menit'],
        ];
        @endphp
        <div class="row g-3">
            @foreach($articles as $article)
            <div class="col-md-6">
                <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden;height:100%;transition:all 0.2s" class="article-card">
                    <div style="height:160px;overflow:hidden">
                        <img src="{{ $article['img'] }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s" class="blog-img-hover">
                    </div>
                    <div style="padding:16px">
                        <span style="background:var(--yellow-light);color:var(--yellow-dark);padding:3px 10px;border-radius:20px;font-size:10px;font-weight:700">
                            {{ $article['cat'] }}
                        </span>
                        <h3 style="font-size:14px;font-weight:700;color:var(--dark);margin:8px 0;line-height:1.4">{{ $article['title'] }}</h3>
                        <div style="font-size:11px;color:var(--gray);display:flex;gap:10px">
                            <span><i class="bi bi-calendar3 me-1"></i>{{ $article['date'] }}</span>
                            <span><i class="bi bi-clock me-1"></i>{{ $article['read'] }}</span>
                        </div>
                        <a href="#" style="display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:700;color:var(--yellow);text-decoration:none;margin-top:10px">
                            Baca <i class="bi bi-arrow-right" style="font-size:11px"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Load More --}}
        <div style="text-align:center;margin-top:28px">
            <button style="background:#fff;border:1.5px solid var(--border);color:var(--dark);padding:12px 32px;border-radius:50px;font-size:13px;font-weight:700;cursor:pointer;transition:all 0.15s" onmouseover="this.style.borderColor='var(--yellow)';this.style.color='var(--yellow)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--dark)'">
                Muat Lebih Banyak
            </button>
        </div>

    </div>

    {{-- SIDEBAR --}}
    <div class="col-lg-4">

        {{-- Kategori --}}
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
            <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Kategori</h6>
            @php
            $sidebarCats = [
                ['label'=>'Tips Travel','count'=>12,'icon'=>'bi-lightbulb'],
                ['label'=>'Destinasi','count'=>18,'icon'=>'bi-geo-alt'],
                ['label'=>'Kuliner','count'=>7,'icon'=>'bi-egg-fried'],
                ['label'=>'Cerita Traveler','count'=>9,'icon'=>'bi-chat-quote'],
                ['label'=>'Event','count'=>4,'icon'=>'bi-calendar-event'],
            ];
            @endphp
            @foreach($sidebarCats as $sc)
            <a href="#" style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F3F4F6;text-decoration:none;color:var(--dark);font-size:13px;transition:color 0.15s" onmouseover="this.style.color='var(--yellow)'" onmouseout="this.style.color='var(--dark)'">
                <span><i class="bi {{ $sc['icon'] }} me-2" style="color:var(--yellow)"></i>{{ $sc['label'] }}</span>
                <span style="background:var(--light-gray);padding:2px 8px;border-radius:10px;font-size:11px;font-weight:700">{{ $sc['count'] }}</span>
            </a>
            @endforeach
        </div>

        {{-- Artikel Populer --}}
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
            <h6 style="font-size:14px;font-weight:800;margin-bottom:16px">Artikel Populer</h6>
            @php
            $popular = [
                ['title'=>'10 Tips Penting untuk Open Trip Pertama','img'=>'https://images.unsplash.com/photo-1553531384-cc64ac80f931?w=100&q=80'],
                ['title'=>'Panduan Lengkap Wisata ke Labuan Bajo','img'=>'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=100&q=80'],
                ['title'=>'Persiapan Sebelum Mendaki Rinjani','img'=>'https://images.unsplash.com/photo-1573790387438-4da905039392?w=100&q=80'],
            ];
            @endphp
            @foreach($popular as $i => $p)
            <a href="#" style="display:flex;gap:12px;text-decoration:none;padding:10px 0;{{ !$loop->last ? 'border-bottom:1px solid #F3F4F6' : '' }}">
                <img src="{{ $p['img'] }}" style="width:56px;height:44px;object-fit:cover;border-radius:8px;flex-shrink:0">
                <div>
                    <div style="font-size:12px;font-weight:700;color:var(--dark);line-height:1.4;margin-bottom:4px">{{ $p['title'] }}</div>
                    <div style="font-size:10px;color:var(--gray)">#{{ $i+1 }} terpopuler</div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Newsletter --}}
        <div style="background:linear-gradient(135deg,var(--yellow) 0%,#F97316 100%);border-radius:16px;padding:20px;text-align:center">
            <div style="font-size:24px;margin-bottom:10px">✉️</div>
            <h6 style="font-size:14px;font-weight:800;color:#fff;margin-bottom:8px">Dapatkan Tips Terbaru</h6>
            <p style="font-size:12px;color:rgba(255,255,255,0.85);margin-bottom:16px">Subscribe newsletter dan dapatkan tips travelling eksklusif setiap minggu</p>
            <input type="email" placeholder="Email kamu..." style="width:100%;border:none;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:10px;outline:none">
            <button style="width:100%;background:#fff;color:var(--yellow-dark);border:none;padding:10px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer">
                Subscribe Gratis
            </button>
        </div>

    </div>

</div>
</div>
</section>

@push('styles')
<style>
.article-card:hover { transform:translateY(-4px); box-shadow:0 10px 28px rgba(0,0,0,0.09); border-color:transparent !important; }
.blog-img-hover:hover, .article-card:hover .blog-img-hover { transform:scale(1.06); }
</style>
@endpush

@endsection
