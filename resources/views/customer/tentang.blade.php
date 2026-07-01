@extends('layouts.app')

@section('title', 'Tentang Kami - Tripnesia')

@section('content')
<!-- HEADER HERO -->
<section style="background:linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.65)),url('https://images.unsplash.com/photo-1501555088652-021faa106b9b?w=1400&q=80') center/cover;padding:80px 0 96px">
    <div class="container text-center">
        <div style="display:inline-block;background:var(--yellow);color:#fff;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:16px">
            ✦ Tripnesia Profile
        </div>
        <h1 style="font-size:42px;font-weight:900;color:#fff;margin-bottom:12px;letter-spacing:-1px">Tentang Tripnesia</h1>
        <p style="color:rgba(255,255,255,0.85);font-size:16px;max-width:600px;margin:0 auto;line-height:1.6">Kenali kami lebih dekat, partner perjalanan terbaik untuk mewujudkan petualangan impian Anda.</p>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="section-spacing" style="background:#fff; padding:64px 0;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1501555088652-021faa106b9b?w=600&q=80" alt="Tentang Tripnesia" class="img-fluid rounded-4 shadow-sm" style="object-fit:cover; height:420px; width:100%">
            </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="sparkle">✦</span>
                    <span style="font-size:14px; font-weight:700; color:var(--yellow-dark); text-transform:uppercase; letter-spacing:1px">Tentang Kami</span>
                </div>
                <h2 style="font-size:32px; font-weight:800; color:var(--dark); margin-bottom:16px">Partner Perjalanan Terbaik Anda</h2>
                <p style="font-size:15px; color:var(--gray); line-height:1.8; margin-bottom:24px">
                    Tripnesia adalah platform Open Trip & Travel terpercaya di Indonesia yang menghubungkan para petualang dengan destinasi impian. Kami hadir untuk memudahkan Anda merencanakan perjalanan, berhemat dengan sistem sharing budget, dan memperluas jaringan pertemanan melalui petualangan bersama.
                </p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div style="background:var(--yellow-light); color:var(--yellow-dark); border-radius:12px; padding:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0">
                                <i class="bi bi-shield-check" style="font-size:20px"></i>
                            </div>
                            <div>
                                <h5 style="font-size:15px; font-weight:700; color:var(--dark); margin-bottom:4px">100% Aman & Terpercaya</h5>
                                <p style="font-size:12px; color:var(--gray); margin-bottom:0">Pembayaran terverifikasi otomatis dengan Midtrans secure gateway.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div style="background:#DBEAFE; color:var(--blue-dark); border-radius:12px; padding:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0">
                                <i class="bi bi-people" style="font-size:20px"></i>
                            </div>
                            <div>
                                <h5 style="font-size:15px; font-weight:700; color:var(--dark); margin-bottom:4px">Tour Leader Profesional</h5>
                                <p style="font-size:12px; color:var(--gray); margin-bottom:0">Setiap perjalanan dipandu oleh Tour Leader lokal berpengalaman.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Vision and Mission -->
        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div style="background:var(--light-gray); border-radius:16px; padding:32px; border:1px solid var(--border); height:100%">
                    <h4 style="font-weight:800; color:var(--dark); margin-bottom:16px"><i class="bi bi-eye text-primary me-2"></i> Visi Kami</h4>
                    <p style="font-size:14px; color:var(--gray); line-height:1.7">Menjadi platform Open Trip nomor satu di Indonesia yang memberikan kemudahan eksplorasi wisata nusantara secara aman, menyenangkan, dan terjangkau bagi semua kalangan.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background:var(--light-gray); border-radius:16px; padding:32px; border:1px solid var(--border); height:100%">
                    <h4 style="font-weight:800; color:var(--dark); margin-bottom:16px"><i class="bi bi-compass text-warning me-2"></i> Misi Kami</h4>
                    <p style="font-size:14px; color:var(--gray); line-height:1.7">Mempromosikan pariwisata lokal, membangun komunitas petualang yang bersahabat, menyediakan fasilitas perjalanan terbaik dengan standar keamanan tinggi, dan memberdayakan ekonomi lokal di tiap destinasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
