@extends('errors.layout')
@section('title', 'Halaman Tidak Ditemukan')
@section('content')
<div class="code">404</div>
<div class="title">Halaman Tidak Ditemukan</div>
<p class="desc">Sepertinya destinasi yang kamu cari sudah berpindah atau belum pernah ada. Mari kembali ke jalur yang benar.</p>
<a href="{{ route('home') }}" class="btn"><i class="bi bi-house-door"></i> Kembali ke Beranda</a>
@endsection
