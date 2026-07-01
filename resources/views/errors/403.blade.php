@extends('errors.layout')
@section('title', 'Akses Ditolak')
@section('content')
<div class="code">403</div>
<div class="title">Akses Ditolak</div>
<p class="desc">Kamu tidak punya izin untuk mengakses halaman ini. Jika ini sebuah kesalahan, hubungi tim support kami.</p>
<a href="{{ route('home') }}" class="btn"><i class="bi bi-house-door"></i> Kembali ke Beranda</a>
@endsection
