@extends('errors.layout')
@section('title', 'Terjadi Kesalahan')
@section('content')
<div class="code">500</div>
<div class="title">Terjadi Kesalahan di Server</div>
<p class="desc">Maaf, ada yang tidak beres di sisi kami. Tim teknis sudah diberitahu dan sedang menangani masalah ini.</p>
<a href="{{ route('home') }}" class="btn"><i class="bi bi-house-door"></i> Kembali ke Beranda</a>
@endsection
