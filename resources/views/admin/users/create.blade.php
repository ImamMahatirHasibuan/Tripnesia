@extends('layouts.admin')
@section('title','Tambah User - Tripnesia')
@section('page-title','Tambah User')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card-admin">
    <div class="card-admin-header"><h6>Data User Baru</h6></div>
    <div style="padding:24px">
        @if($errors->any())
        <div style="background:#FEE2E2;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991B1B">{{ $errors->first() }}</div>
        @endif
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required style="font-size:13px">
                </div>
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Email *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required style="font-size:13px">
                </div>
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Password *</label>
                    <input type="password" name="password" class="form-control" required style="font-size:13px">
                </div>
                <div class="col-md-6">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" class="form-control" required style="font-size:13px">
                </div>
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Role *</label>
                    <select name="role" class="form-select" style="font-size:13px">
                        <option value="customer" {{ old('role')==='customer'?'selected':'' }}>Customer</option>
                        <option value="tour_leader" {{ old('role')==='tour_leader'?'selected':'' }}>Tour Leader</option>
                        <option value="admin" {{ old('role')==='admin'?'selected':'' }}>Admin</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-3">
                    <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:11px 24px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer">Simpan User</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" style="font-size:14px;padding:11px 20px;border-radius:8px">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
