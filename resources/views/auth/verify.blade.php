@extends('layouts.app')

@section('title', 'Verifikasi Email - Tripnesia')

@section('content')
<div style="min-height:calc(100vh - 70px);background:var(--light-gray);display:flex;align-items:center;padding:40px 0">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-6 col-lg-5">
    <div style="background:#fff;border-radius:20px;border:1px solid var(--border);padding:40px;text-align:center;box-shadow:0 8px 32px rgba(0,0,0,0.06)">

        <div style="width:64px;height:64px;background:var(--yellow-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
            <i class="bi bi-envelope-paper" style="font-size:28px;color:var(--yellow-dark)"></i>
        </div>

        <h4 style="font-size:18px;font-weight:800;margin-bottom:10px">Verifikasi Email Kamu</h4>
        <p style="font-size:14px;color:var(--gray);line-height:1.7;margin-bottom:24px">
            Kami sudah mengirim link verifikasi ke <strong>{{ auth()->user()->email }}</strong>.
            Klik link tersebut untuk mengaktifkan akunmu sepenuhnya.
        </p>

        @if(session('resent'))
        <div style="background:#D1FAE5;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#065F46">
            <i class="bi bi-check-circle me-1"></i>Email verifikasi baru sudah dikirim ulang.
        </div>
        @endif

        <form action="{{ route('verification.resend') }}" method="POST">
            @csrf
            <button type="submit" class="btn-yellow w-100" style="padding:12px;font-size:14px;border-radius:10px">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" style="background:none;border:none;color:var(--gray);font-size:13px;text-decoration:underline;cursor:pointer">
                Logout
            </button>
        </form>

    </div>
</div>
</div>
</div>
</div>
@endsection
