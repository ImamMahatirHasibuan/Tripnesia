@extends('layouts.app')
@section('title', 'Reset Password - Tripnesia')

@section('content')
<div style="min-height:calc(100vh - 70px);background:var(--light-gray);display:flex;align-items:center;padding:40px 0">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-5 col-lg-4">
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);padding:36px;box-shadow:0 8px 32px rgba(0,0,0,0.06)">
        <div class="text-center mb-4">
            <div class="brand-icon mx-auto mb-3" style="width:40px;height:40px;font-size:18px"><i class="bi bi-geo-alt-fill"></i></div>
            <h4 style="font-size:20px;font-weight:800;margin-bottom:6px">Reset Password</h4>
            <p style="font-size:13px;color:var(--gray)">Buat password baru untuk akunmu</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div style="margin-bottom:16px">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Email</label>
                <input type="email" name="email" class="search-input @error('email') border-danger @enderror"
                       value="{{ old('email', request('email')) }}" required readonly style="background:var(--light-gray)">
                @error('email')<div style="font-size:11px;color:#EF4444;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:16px">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Password Baru *</label>
                <input type="password" name="password" class="search-input @error('password') border-danger @enderror"
                       placeholder="Minimal 8 karakter" required autofocus>
                @error('password')<div style="font-size:11px;color:#EF4444;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:24px">
                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="search-input" placeholder="Ulangi password baru" required>
            </div>

            <button type="submit" class="btn-yellow w-100" style="padding:13px;font-size:15px;border-radius:10px">
                Reset Password
            </button>
        </form>
    </div>
</div>
</div>
</div>
</div>
@endsection
