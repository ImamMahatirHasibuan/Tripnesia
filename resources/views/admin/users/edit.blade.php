@extends('layouts.admin')
@section('title','Edit User - Tripnesia')
@section('page-title','Edit User')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card-admin">
    <div class="card-admin-header"><h6>Edit: {{ $user->name }}</h6></div>
    <div style="padding:24px">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required style="font-size:13px">
                </div>
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Email *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required style="font-size:13px">
                </div>
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}" style="font-size:13px">
                </div>
                <div class="col-12">
                    <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Role *</label>
                    <select name="role" class="form-select" style="font-size:13px">
                        <option value="customer" {{ old('role',$user->role)==='customer'?'selected':'' }}>Customer</option>
                        <option value="tour_leader" {{ old('role',$user->role)==='tour_leader'?'selected':'' }}>Tour Leader</option>
                        <option value="admin" {{ old('role',$user->role)==='admin'?'selected':'' }}>Admin</option>
                    </select>
                </div>
                <div class="col-12 d-flex gap-3">
                    <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:11px 24px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer">Update User</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" style="font-size:14px;padding:11px 20px;border-radius:8px">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
