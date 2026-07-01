@extends('layouts.admin')
@section('title','Manajemen Users - Tripnesia')
@section('page-title','Manajemen Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama/email..." value="{{ request('q') }}" style="width:220px;font-size:13px">
        <select name="role" class="form-select form-select-sm" style="width:160px;font-size:13px">
            <option value="">Semua Role</option>
            <option value="customer" {{ request('role')==='customer'?'selected':'' }}>Customer</option>
            <option value="tour_leader" {{ request('role')==='tour_leader'?'selected':'' }}>Tour Leader</option>
            <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Admin</option>
        </select>
        <button class="btn btn-sm btn-secondary" style="font-size:13px">Filter</button>
    </form>
    <a href="{{ route('admin.users.create') }}" style="background:var(--yellow);color:#fff;border:none;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-person-plus"></i> Tambah User
    </a>
</div>

<div class="card-admin">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>User</th><th>Email</th><th>No. HP</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <img src="{{ $user->avatar_url }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0">
                            <div style="font-size:13px;font-weight:700;color:var(--dark)">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td style="font-size:13px">{{ $user->email }}</td>
                    <td style="font-size:12px">{{ $user->phone ?? '-' }}</td>
                    <td>
                        <span style="padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;
                            background:{{ $user->role==='admin'?'#FEE2E2':($user->role==='tour_leader'?'#EDE9FE':'#DBEAFE') }};
                            color:{{ $user->role==='admin'?'#991B1B':($user->role==='tour_leader'?'#5B21B6':'#1D4ED8') }}">
                            {{ $user->role === 'tour_leader' ? 'Tour Leader' : ucfirst($user->role) }}
                        </span>
                    </td>
                    <td style="font-size:12px;color:#9CA3AF">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-sm-admin btn-secondary-admin"><i class="bi bi-pencil"></i></a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm-admin btn-danger-admin"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:32px;color:#9CA3AF;font-size:14px">Tidak ada user</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;border-top:1px solid var(--border)">{{ $users->withQueryString()->links() }}</div>
</div>
@endsection
