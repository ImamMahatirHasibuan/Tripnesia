@extends('layouts.app')
@section('title', 'Lupa Password - Tripnesia')

@section('content')
<div style="min-height:calc(100vh - 70px);background:var(--light-gray);display:flex;align-items:center;padding:40px 0">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-5 col-lg-4">
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);padding:36px;box-shadow:0 8px 32px rgba(0,0,0,0.06)">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3">
                <div class="brand-icon"><i class="bi bi-geo-alt-fill"></i></div>
                <div class="brand-text"><span class="brand-name">Tripnesia</span></div>
            </a>
            <h4 style="font-size:20px;font-weight:800;margin-bottom:6px">Lupa Password?</h4>
            <p style="font-size:13px;color:var(--gray)">Masukkan email dan kami akan kirim link reset password</p>
        </div>

        @if(session('status'))
        <div style="background:#D1FAE5;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#065F46">
            <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
        </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div style="margin-bottom:20px">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Email</label>
                <input type="email" name="email" class="search-input @error('email') border-danger @enderror"
                       placeholder="email@example.com" value="{{ old('email') }}" required autofocus>
                @error('email')<div style="font-size:11px;color:#EF4444;margin-top:4px">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-yellow w-100" style="padding:13px;font-size:15px;border-radius:10px">
                Kirim Link Reset
            </button>
        </form>

        <div class="text-center mt-4" style="font-size:13px;color:var(--gray)">
            <a href="{{ route('login') }}" style="color:var(--yellow);font-weight:700;text-decoration:none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
            </a>
        </div>
    </div>
</div>
</div>
</div>
</div>
@endsection
