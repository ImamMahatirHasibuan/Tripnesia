@extends('layouts.app')

@section('title', 'Blog & Inspirasi Wisata - Tripnesia')

@section('content')
<!-- HEADER HERO -->
<section style="background:linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),url('https://images.unsplash.com/photo-1527631746610-bca00a040d60?w=1400&q=80') center/cover;padding:80px 0 96px">
    <div class="container text-center">
        <div style="display:inline-block;background:var(--yellow);color:#fff;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:16px">
            ✦ Tripnesia Articles
        </div>
        <h1 style="font-size:42px;font-weight:900;color:#fff;margin-bottom:12px;letter-spacing:-1px">Blog & Inspirasi</h1>
        <p style="color:rgba(255,255,255,0.85);font-size:16px;max-width:600px;margin:0 auto;line-height:1.6">Temukan cerita perjalanan menarik, tips wisata hemat, dan panduan lengkap dari para traveler ahli kami.</p>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-spacing" style="background:var(--light-gray); padding:64px 0;">
    <div class="container">
        <div class="row g-4">
            <!-- Blog 1 -->
            <div class="col-lg-4 col-md-6">
                <article class="card h-100 border-0 shadow-sm" style="border-radius:16px; overflow:hidden">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&q=80" alt="Tips Gunung Bromo" class="card-img-top" style="height:200px; object-fit:cover">
                    <div class="card-body p-4">
                        <div class="d-flex gap-2 align-items-center mb-2" style="font-size:11px; color:var(--gray)">
                            <span>📅 26 Juni 2026</span>
                            <span>•</span>
                            <span style="color:var(--yellow-dark); font-weight:700; text-transform:uppercase">Tips Wisata</span>
                        </div>
                        <h4 style="font-size:17px; font-weight:800; color:var(--dark); margin-bottom:12px; line-height:1.4">
                            5 Lokasi di Bromo yang Wajib Dikunjungi saat Sunrise
                        </h4>
                        <p style="font-size:13px; color:var(--gray); line-height:1.6; margin-bottom:18px">
                            Ingin mendapatkan foto sunrise terbaik saat open trip ke Bromo? Berikut adalah daftar spot terbaik mulai dari Penanjakan 1 hingga Bukit Cinta.
                        </p>
                        <a href="#" class="text-decoration-none" style="color:var(--yellow-dark); font-weight:700; font-size:13px" onclick="alert('Artikel blog akan segera hadir! Nantikan kelanjutan updatenya.'); return false">Baca Selengkapnya →</a>
                    </div>
                </article>
            </div>
            <!-- Blog 2 -->
            <div class="col-lg-4 col-md-6">
                <article class="card h-100 border-0 shadow-sm" style="border-radius:16px; overflow:hidden">
                    <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=500&q=80" alt="Labuan Bajo Guide" class="card-img-top" style="height:200px; object-fit:cover">
                    <div class="card-body p-4">
                        <div class="d-flex gap-2 align-items-center mb-2" style="font-size:11px; color:var(--gray)">
                            <span>📅 18 Juni 2026</span>
                            <span>•</span>
                            <span style="color:var(--yellow-dark); font-weight:700; text-transform:uppercase">Panduan</span>
                        </div>
                        <h4 style="font-size:17px; font-weight:800; color:var(--dark); margin-bottom:12px; line-height:1.4">
                            Panduan Lengkap Berlibur ke Labuan Bajo Pertama Kali
                        </h4>
                        <p style="font-size:13px; color:var(--gray); line-height:1.6; margin-bottom:18px">
                            Mulai dari rute penerbangan, pilihan kapal LOB (Liveaboard), hingga tips keselamatan menghadapi Komodo liar yang perlu Anda ketahui.
                        </p>
                        <a href="#" class="text-decoration-none" style="color:var(--yellow-dark); font-weight:700; font-size:13px" onclick="alert('Artikel blog akan segera hadir! Nantikan kelanjutan updatenya.'); return false">Baca Selengkapnya →</a>
                    </div>
                </article>
            </div>
            <!-- Blog 3 -->
            <div class="col-lg-4 col-md-6">
                <article class="card h-100 border-0 shadow-sm" style="border-radius:16px; overflow:hidden">
                    <img src="https://images.unsplash.com/photo-1527631746610-bca00a040d60?w=500&q=80" alt="Tips Open Trip" class="card-img-top" style="height:200px; object-fit:cover">
                    <div class="card-body p-4">
                        <div class="d-flex gap-2 align-items-center mb-2" style="font-size:11px; color:var(--gray)">
                            <span>📅 10 Juni 2026</span>
                            <span>•</span>
                            <span style="color:var(--yellow-dark); font-weight:700; text-transform:uppercase">Travel Hacks</span>
                        </div>
                        <h4 style="font-size:17px; font-weight:800; color:var(--dark); margin-bottom:12px; line-height:1.4">
                            Tips Bertemu Teman Baru yang Seru saat Open Trip
                        </h4>
                        <p style="font-size:13px; color:var(--gray); line-height:1.6; margin-bottom:18px">
                            Bagi solo traveler, ikut open trip adalah cara terbaik untuk berkenalan. Simak tips bersosialisasi tanpa rasa canggung berikut ini.
                        </p>
                        <a href="#" class="text-decoration-none" style="color:var(--yellow-dark); font-weight:700; font-size:13px" onclick="alert('Artikel blog akan segera hadir! Nantikan kelanjutan updatenya.'); return false">Baca Selengkapnya →</a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
