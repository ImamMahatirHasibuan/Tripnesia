@extends('layouts.app')

@section('title', 'Tentang Kami - Tripnesia')
@section('meta_description', 'Tripnesia adalah platform open trip terpercaya di Indonesia. Temukan cerita kami, misi, dan tim profesional yang siap membawa kamu ke destinasi impian.')

@section('content')

{{-- ===== HERO ===== --}}
<section style="background:linear-gradient(135deg,#111827 0%,#1F2937 100%);padding:80px 0;overflow:hidden;position:relative">
    <div style="position:absolute;top:-60px;right:-60px;width:320px;height:320px;background:rgba(245,158,11,0.08);border-radius:50%"></div>
    <div style="position:absolute;bottom:-80px;left:-40px;width:240px;height:240px;background:rgba(245,158,11,0.05);border-radius:50%"></div>
    <div class="container" style="position:relative;z-index:1">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.3);color:var(--yellow);padding:6px 16px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:20px">
                    🌍 Tentang Tripnesia
                </div>
                <h1 style="font-size:clamp(28px,4vw,46px);font-weight:900;color:#fff;line-height:1.15;margin-bottom:20px">
                    Perjalanan Seru<br>
                    <span style="color:var(--yellow)">Tanpa Batas</span>
                </h1>
                <p style="font-size:15px;color:#9CA3AF;line-height:1.85;margin-bottom:28px;max-width:480px">
                    Tripnesia hadir untuk membuat perjalanan mudah, menyenangkan, dan berkesan. 
                    Kami adalah partner terpercaya dalam setiap petualanganmu ke seluruh penjuru Nusantara.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('trips.index') }}" class="btn-yellow text-decoration-none" style="padding:13px 28px;border-radius:50px;font-size:14px">
                        Jelajahi Trip
                    </a>
                    <a href="#tim" class="btn-outline-yellow text-decoration-none" style="padding:13px 28px;border-radius:50px;font-size:14px">
                        Kenali Tim Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?w=400&q=80" style="width:100%;height:200px;object-fit:cover;border-radius:16px">
                    </div>
                    <div class="col-6" style="padding-top:24px">
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=400&q=80" style="width:100%;height:200px;object-fit:cover;border-radius:16px">
                    </div>
                    <div class="col-12">
                        <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=800&q=80" style="width:100%;height:160px;object-fit:cover;border-radius:16px">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATS ===== --}}
<section style="background:#fff;border-bottom:1px solid var(--border)">
    <div class="container">
        <div class="row text-center" style="padding:32px 0">
            @php
            $stats = [
                ['num'=>'10K+', 'label'=>'Happy Traveler', 'icon'=>'bi-people-fill', 'color'=>'#3B82F6'],
                ['num'=>'150+', 'label'=>'Destinasi',      'icon'=>'bi-geo-alt-fill', 'color'=>'#10B981'],
                ['num'=>'98%',  'label'=>'Trip Berangkat', 'icon'=>'bi-heart-fill',   'color'=>'#EF4444'],
                ['num'=>'4.8',  'label'=>'Rating Rata-rata','icon'=>'bi-star-fill',   'color'=>'#F59E0B'],
            ];
            @endphp
            @foreach($stats as $s)
            <div class="col-3">
                <div style="font-size:11px;color:{{ $s['color'] }};font-weight:700;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px">
                    <i class="bi {{ $s['icon'] }} me-1"></i>
                </div>
                <div style="font-size:28px;font-weight:900;color:var(--dark)">{{ $s['num'] }}</div>
                <div style="font-size:12px;color:var(--gray);margin-top:2px">{{ $s['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== MISI VISI ===== --}}
<section class="section-spacing" style="background:var(--light-gray)">
<div class="container">
    <div class="row g-4 align-items-center">
        <div class="col-lg-5">
            <div style="position:relative">
                <img src="https://images.unsplash.com/photo-1496568816309-51d7c20e3b21?w=600&q=80"
                     style="width:100%;border-radius:20px;object-fit:cover;height:420px">
                <div style="position:absolute;bottom:-20px;right:-20px;background:#fff;border-radius:16px;padding:20px;box-shadow:0 8px 32px rgba(0,0,0,0.12);width:180px">
                    <div style="font-size:32px;font-weight:900;color:var(--yellow)">2020</div>
                    <div style="font-size:12px;color:var(--gray);margin-top:4px">Berdiri sejak<br>4 tahun melayani</div>
                </div>
            </div>
        </div>
        <div class="col-lg-7 ps-lg-5">
            <span style="background:var(--yellow-light);color:var(--yellow-dark);padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700">Cerita Kami</span>
            <h2 style="font-size:32px;font-weight:900;color:var(--dark);margin:14px 0 16px;line-height:1.2">
                Menghadirkan Petualangan<br>yang <span style="color:var(--yellow)">Tak Terlupakan</span>
            </h2>
            <p style="font-size:14px;color:var(--gray);line-height:1.9;margin-bottom:16px">
                Tripnesia lahir dari passion sederhana: membuat perjalanan menjadi lebih mudah, lebih menyenangkan, dan lebih terjangkau untuk semua orang. Kami percaya bahwa setiap orang berhak menjelajahi keindahan Nusantara.
            </p>
            <p style="font-size:14px;color:var(--gray);line-height:1.9;margin-bottom:24px">
                Dengan bergabung dalam open trip, kamu tidak hanya berwisata — tapi juga membangun persahabatan baru, menciptakan kenangan bersama, dan menemukan versi terbaik dirimu di setiap perjalanan.
            </p>
            <div class="row g-3">
                @php
                $values = [
                    ['icon'=>'bi-check-circle-fill','color'=>'#10B981','bg'=>'#D1FAE5','title'=>'Kami','desc'=>'Mewujudkan mimpi traveler Indonesia'],
                    ['icon'=>'bi-geo-alt-fill','color'=>'#3B82F6','bg'=>'#DBEAFE','title'=>'Visi Kami','desc'=>'Destinasi terbaik, pengalaman terbaik'],
                    ['icon'=>'bi-heart-fill','color'=>'#EF4444','bg'=>'#FEE2E2','title'=>'Nilai Kami','desc'=>'Kejujuran, kualitas, dan kepercayaan'],
                ];
                @endphp
                @foreach($values as $v)
                <div class="col-md-4">
                    <div style="background:#fff;border-radius:14px;padding:18px;border:1px solid var(--border)">
                        <div style="width:36px;height:36px;background:{{ $v['bg'] }};border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:10px">
                            <i class="bi {{ $v['icon'] }}" style="color:{{ $v['color'] }};font-size:16px"></i>
                        </div>
                        <div style="font-size:13px;font-weight:700;color:var(--dark);margin-bottom:4px">{{ $v['title'] }}</div>
                        <div style="font-size:12px;color:var(--gray);line-height:1.5">{{ $v['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</section>

{{-- ===== KEUNGGULAN ===== --}}
<section class="section-spacing" style="background:#fff">
<div class="container">
    <div style="text-align:center;margin-bottom:40px">
        <h2 style="font-size:28px;font-weight:900;color:var(--dark);margin-bottom:8px">Kenapa Memilih Tripnesia?</h2>
        <p style="font-size:14px;color:var(--gray);max-width:500px;margin:0 auto">Kami berkomitmen memberikan pengalaman perjalanan terbaik untuk setiap traveler</p>
    </div>
    <div class="row g-4">
        @php
        $features = [
            ['icon'=>'bi-check-circle-fill','color'=>'#10B981','bg'=>'#D1FAE5',
             'title'=>'Berangkat Pasti',
             'desc'=>'Trip dijamin berangkat setiap minggunya. Tidak ada pembatalan mendadak yang mengecewakan.'],
            ['icon'=>'bi-currency-dollar','color'=>'#F59E0B','bg'=>'#FEF3C7',
             'title'=>'Harga Transparan',
             'desc'=>'Tidak ada biaya tersembunyi. Semua detail harga dan fasilitas tercantum dengan jelas sejak awal.'],
            ['icon'=>'bi-award-fill','color'=>'#3B82F6','bg'=>'#DBEAFE',
             'title'=>'Tim Profesional',
             'desc'=>'Tour leader kami berpengalaman, bersertifikat, dan sangat mengenal setiap destinasi yang dikunjungi.'],
            ['icon'=>'bi-headset','color'=>'#8B5CF6','bg'=>'#EDE9FE',
             'title'=>'Bantuan 24/7',
             'desc'=>'Customer service kami siap membantu kapan pun kamu membutuhkan, bahkan saat trip berlangsung.'],
            ['icon'=>'bi-shield-check','color'=>'#EF4444','bg'=>'#FEE2E2',
             'title'=>'Asuransi Perjalanan',
             'desc'=>'Setiap trip dilengkapi dengan asuransi perjalanan untuk ketenangan pikiran selama berwisata.'],
            ['icon'=>'bi-people-fill','color'=>'#EC4899','bg'=>'#FCE7F3',
             'title'=>'Komunitas Seru',
             'desc'=>'Bergabung dengan ribuan traveler seru dari seluruh Indonesia. Tambah teman baru di setiap trip!'],
        ];
        @endphp
        @foreach($features as $f)
        <div class="col-md-6 col-lg-4">
            <div style="display:flex;gap:16px;padding:20px;background:var(--light-gray);border-radius:16px;height:100%;transition:all 0.2s" class="feature-card-hover">
                <div style="width:44px;height:44px;background:{{ $f['bg'] }};border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi {{ $f['icon'] }}" style="font-size:20px;color:{{ $f['color'] }}"></i>
                </div>
                <div>
                    <div style="font-size:14px;font-weight:700;color:var(--dark);margin-bottom:6px">{{ $f['title'] }}</div>
                    <p style="font-size:13px;color:var(--gray);line-height:1.7;margin:0">{{ $f['desc'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>

{{-- ===== TIM ===== --}}
<section class="section-spacing" style="background:var(--light-gray)" id="tim">
<div class="container">
    <div style="text-align:center;margin-bottom:40px">
        <h2 style="font-size:28px;font-weight:900;color:var(--dark);margin-bottom:8px">Tim Kami</h2>
        <p style="font-size:14px;color:var(--gray)">Orang-orang berdedikasi di balik petualangan seru kamu</p>
    </div>
    <div class="row g-4 justify-content-center">
        @php
        $team = [
            ['name'=>'Rendra Kusuma',   'role'=>'CEO & Co-Founder',     'img'=>'https://i.pravatar.cc/200?img=11'],
            ['name'=>'Dina Maharani',   'role'=>'Head of Operations',   'img'=>'https://i.pravatar.cc/200?img=5'],
            ['name'=>'Budi Santoso',    'role'=>'Lead Tour Guide',      'img'=>'https://i.pravatar.cc/200?img=3'],
            ['name'=>'Siti Aminah',     'role'=>'Customer Experience',  'img'=>'https://i.pravatar.cc/200?img=9'],
        ];
        @endphp
        @foreach($team as $member)
        <div class="col-lg-3 col-md-6">
            <div style="background:#fff;border-radius:20px;overflow:hidden;border:1px solid var(--border);text-align:center;padding:28px 20px;transition:all 0.2s" class="team-card-hover">
                <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}"
                     style="width:88px;height:88px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow);margin-bottom:14px">
                <div style="font-size:15px;font-weight:800;color:var(--dark)">{{ $member['name'] }}</div>
                <div style="font-size:12px;color:var(--gray);margin-top:4px">{{ $member['role'] }}</div>
                <div style="display:flex;justify-content:center;gap:8px;margin-top:14px">
                    <a href="#" style="width:30px;height:30px;background:var(--light-gray);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gray);font-size:13px;text-decoration:none;transition:all 0.15s"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="width:30px;height:30px;background:var(--light-gray);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gray);font-size:13px;text-decoration:none;transition:all 0.15s"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>

{{-- ===== CTA ===== --}}
<section style="background:linear-gradient(135deg,var(--yellow) 0%,#F97316 100%);padding:64px 0;text-align:center">
    <div class="container">
        <h2 style="font-size:32px;font-weight:900;color:#fff;margin-bottom:12px">Siap Memulai Petualangan?</h2>
        <p style="font-size:15px;color:rgba(255,255,255,0.85);margin-bottom:32px;max-width:480px;margin-left:auto;margin-right:auto">Bergabunglah dengan lebih dari 10.000 traveler yang sudah merasakan pengalaman seru bersama Tripnesia!</p>
        <a href="{{ route('trips.index') }}" style="background:#fff;color:var(--yellow-dark);font-weight:800;font-size:15px;border-radius:50px;padding:14px 36px;text-decoration:none;transition:all 0.15s;display:inline-block">
            Lihat Semua Trip →
        </a>
    </div>
</section>

@push('styles')
<style>
.feature-card-hover:hover { background:#fff; box-shadow:0 8px 24px rgba(0,0,0,0.07); }
.team-card-hover:hover { transform:translateY(-6px); box-shadow:0 12px 32px rgba(0,0,0,0.1); border-color:transparent; }
</style>
@endpush

@endsection
