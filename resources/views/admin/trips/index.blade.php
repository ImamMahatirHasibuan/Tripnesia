@extends('layouts.admin')
@section('title','Manajemen Trip - Tripnesia')
@section('page-title','Manajemen Trip')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET" action="{{ route('admin.trips.index') }}">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari trip..." value="{{ request('q') }}" style="width:220px;font-size:13px">
        <select name="status" class="form-select form-select-sm" style="width:140px;font-size:13px">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status')=='active'?'selected':'' }}>Aktif</option>
            <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Nonaktif</option>
            <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
        </select>
        <button class="btn btn-sm btn-secondary" style="font-size:13px">Filter</button>
    </form>
    <a href="{{ route('admin.trips.create') }}" style="background:var(--yellow);color:#fff;border:none;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-plus-lg"></i> Tambah Trip
    </a>
</div>

<div class="card-admin">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Trip</th>
                    <th>Destinasi</th>
                    <th>Harga</th>
                    <th>Kuota</th>
                    <th>Booking</th>
                    <th>Status</th>
                    <th>Tour Leader</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trips as $trip)
                <tr>
                    <td style="min-width:200px">
                        <div style="display:flex;align-items:center;gap:10px">
                            <img src="{{ $trip->thumbnail_url }}" alt="" style="width:48px;height:38px;object-fit:cover;border-radius:8px;flex-shrink:0">
                            <div>
                                <div style="font-size:13px;font-weight:700;color:var(--dark)">{{ Str::limit($trip->title,40) }}</div>
                                <div style="font-size:11px;color:#6B7280">{{ $trip->duration }} hari · {{ $trip->type === 'open_trip' ? 'Open' : 'Private' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:12px">{{ $trip->destination }}</td>
                    <td style="font-size:13px;font-weight:700">Rp{{ number_format($trip->price,0,',','.') }}</td>
                    <td style="font-size:13px">{{ $trip->quota }}</td>
                    <td style="font-size:13px;font-weight:700;color:#2563EB">{{ $trip->bookings_count }}</td>
                    <td>
                        <span style="padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;
                            background:{{ $trip->status==='active' ? '#D1FAE5' : ($trip->status==='draft' ? '#FEF3C7' : '#FEE2E2') }};
                            color:{{ $trip->status==='active' ? '#065F46' : ($trip->status==='draft' ? '#92400E' : '#991B1B') }}">
                            {{ ucfirst($trip->status) }}
                        </span>
                    </td>
                    <td style="font-size:12px">{{ $trip->tourLeader?->name ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.trips.edit', $trip) }}" class="btn-sm-admin btn-secondary-admin"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.trips.toggle-status', $trip) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn-sm-admin {{ $trip->status==='active' ? 'btn-danger-admin' : 'btn-sm-admin' }}" style="{{ $trip->status!=='active' ? 'background:#D1FAE5;color:#065F46' : '' }}" title="{{ $trip->status==='active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="bi bi-{{ $trip->status==='active' ? 'pause' : 'play' }}-circle"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus trip ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm-admin btn-danger-admin"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:32px;color:#9CA3AF;font-size:14px">Tidak ada trip ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;border-top:1px solid var(--border)">
        {{ $trips->withQueryString()->links() }}
    </div>
</div>
@endsection
