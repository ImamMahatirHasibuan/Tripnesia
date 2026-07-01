@extends('layouts.app')
@section('title', 'Edit Profil - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container">
<div class="row g-4">
    <div class="col-lg-3">
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden">
            <div style="padding:20px;text-align:center;border-bottom:1px solid var(--border)">
                <img src="{{ auth()->user()->avatar_url }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow);margin-bottom:10px">
                <div style="font-size:15px;font-weight:700">{{ auth()->user()->name }}</div>
            </div>
            <div style="padding:8px">
                @foreach([['customer.dashboard','bi-grid','Dashboard'],['customer.bookings.index','bi-bag','My Booking'],['customer.wishlist.index','bi-heart','Wishlist'],['customer.history','bi-clock-history','Riwayat Trip'],['customer.profile.edit','bi-person','Profil']] as [$route,$icon,$label])
                <a href="{{ route($route) }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;{{ request()->routeIs($route)?'background:var(--yellow-light);color:var(--yellow-dark)':'color:var(--gray)' }}">
                    <i class="bi {{ $icon }}" style="width:20px"></i>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="row g-4">

            <!-- Profile Info -->
            <div class="col-12">
                <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px">
                    <h5 style="font-size:16px;font-weight:800;margin-bottom:20px">Informasi Profil</h5>

                    @if(session('success'))
                    <div style="background:#D1FAE5;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#065F46"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                    <div style="background:#FEE2E2;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991B1B"><i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <!-- Avatar -->
                        <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px">
                            <div style="position:relative">
                                <img id="avatarPreview" src="{{ $user->avatar_url }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow)">
                                <label style="position:absolute;bottom:0;right:0;width:26px;height:26px;background:var(--yellow);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#fff;font-size:12px">
                                    <i class="bi bi-pencil"></i>
                                    <input type="file" name="avatar" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                                </label>
                            </div>
                            <div>
                                <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $user->name }}</div>
                                <div style="font-size:12px;color:var(--gray)">Klik ikon pensil untuk ganti foto</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Nama Lengkap *</label>
                                <input type="text" name="name" class="search-input @error('name') border-danger @enderror" value="{{ old('name',$user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Email *</label>
                                <input type="email" name="email" class="search-input @error('email') border-danger @enderror" value="{{ old('email',$user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">No. WhatsApp</label>
                                <input type="text" name="phone" class="search-input" value="{{ old('phone',$user->phone) }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <button type="submit" class="btn-yellow mt-4" style="padding:11px 28px;border-radius:10px;font-size:14px">
                            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="col-12">
                <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px">
                    <h5 style="font-size:16px;font-weight:800;margin-bottom:20px">Ganti Password</h5>
                    <form action="{{ route('customer.profile.password') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Password Saat Ini *</label>
                                <input type="password" name="current_password" class="search-input @error('current_password') border-danger @enderror" required>
                            </div>
                            <div class="col-md-4">
                                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Password Baru *</label>
                                <input type="password" name="password" class="search-input @error('password') border-danger @enderror" required>
                            </div>
                            <div class="col-md-4">
                                <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Konfirmasi Password *</label>
                                <input type="password" name="password_confirmation" class="search-input" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-outline-yellow mt-4" style="padding:11px 28px;border-radius:10px;font-size:14px">
                            <i class="bi bi-key me-1"></i> Ganti Password
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</div>
</div>

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
