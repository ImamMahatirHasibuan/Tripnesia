@extends('layouts.app')

@section('title', 'Masuk - Tripnesia')

@section('content')
<div style="min-height:calc(100vh - 70px);background:var(--light-gray);display:flex;align-items:center;padding:40px 0">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-5 col-lg-4">

    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);padding:36px;box-shadow:0 8px 32px rgba(0,0,0,0.06)">

        <!-- Logo -->
        <div class="text-center mb-6" style="margin-bottom:28px">
            <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-4">
                <img src="{{ asset('images/logo-tripnesia.svg') }}" alt="Tripnesia Logo" style="height: 96px; width: auto;">
            </a>
            <h4 style="font-size:20px;font-weight:800;color:var(--dark);margin-bottom:6px">Selamat Datang Kembali!</h4>
            <p style="font-size:13px;color:var(--gray);margin:0">Login untuk melanjutkan perjalananmu</p>
        </div>

        @if($errors->any())
        <div style="background:#FEE2E2;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991B1B">
            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        @if(session('error'))
        <div style="background:#FEE2E2;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991B1B">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div style="margin-bottom:16px">
                <label class="search-label">Email</label>
                <input type="email" name="email" class="search-input @error('email') border-danger @enderror"
                       placeholder="Masukkan email" value="{{ old('email') }}" required autofocus>
            </div>

            <!-- Password -->
            <div style="margin-bottom:20px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                    <label class="search-label" style="margin:0">Password</label>
                    <a href="{{ route('password.request') }}" style="font-size:12px;color:var(--yellow);text-decoration:none;font-weight:600">Lupa Password?</a>
                </div>
                <div style="position:relative">
                    <input type="password" name="password" id="password" class="search-input"
                           placeholder="Masukkan password" required style="padding-right:44px">
                    <button type="button" onclick="togglePassword()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray);cursor:pointer;font-size:15px">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember -->
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px">
                <input type="checkbox" name="remember" id="remember" style="width:16px;height:16px;accent-color:var(--yellow)">
                <label for="remember" style="font-size:13px;color:var(--gray);cursor:pointer;margin:0">Ingat saya</label>
            </div>

            <button type="submit" class="btn-yellow w-100" style="padding:13px;font-size:15px;border-radius:10px">
                Login
            </button>
        </form>

        <!-- OR Divider -->
        <div style="display:flex;align-items:center;gap:12px;margin:20px 0">
            <div style="flex:1;height:1px;background:var(--border)"></div>
            <span style="font-size:12px;color:var(--gray)">atau masuk dengan</span>
            <div style="flex:1;height:1px;background:var(--border)"></div>
        </div>

        <!-- Google Login -->
        <a href="{{ route('auth.google') }}"
           style="display:flex;align-items:center;justify-content:center;gap:10px;padding:12px;border:1.5px solid var(--border);border-radius:10px;text-decoration:none;color:var(--dark);font-size:14px;font-weight:600;transition:all 0.15s;background:#fff">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Google
        </a>

        <div class="text-center mt-4" style="font-size:13px;color:var(--gray)">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:var(--yellow);font-weight:700;text-decoration:none">Daftar sekarang</a>
        </div>

    </div>
</div>
</div>
</div>
</div>

@push('scripts')
<script>
function togglePassword() {
    const inp = document.getElementById('password');
    const ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
}
</script>
@endpush
@endsection
