@extends('layouts.admin')
@section('title','Manajemen Booking - Tripnesia')
@section('page-title','Manajemen Booking')

@section('content')
<div class="mb-4">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Kode booking / nama..." value="{{ request('q') }}" style="width:220px;font-size:13px">
        <select name="status" class="form-select form-select-sm" style="width:160px;font-size:13px">
            <option value="">Semua Status</option>
            @foreach(['pending','paid','confirmed','completed','cancelled','refunded'] as $s)
            <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-secondary" style="font-size:13px">Filter</button>
        @if(request()->anyFilled(['q','status']))
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:13px">Reset</a>
        @endif
    </form>
</div>

<div class="card-admin">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Customer</th>
                    <th>Trip</th>
                    <th>Tgl Berangkat</th>
                    <th>Peserta</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td style="font-weight:800;font-size:12px;font-family:monospace">{{ $b->booking_code }}</td>
                    <td>
                        <div style="font-size:13px;font-weight:600;color:var(--dark)">{{ $b->user->name }}</div>
                        <div style="font-size:11px;color:#9CA3AF">{{ $b->user->email }}</div>
                    </td>
                    <td style="max-width:180px">
                        <div style="font-size:12px;font-weight:600;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $b->trip->title }}</div>
                    </td>
                    <td style="font-size:12px">{{ $b->departure->departure_date->format('d M Y') }}</td>
                    <td style="font-size:13px;text-align:center">{{ $b->total_participants }}</td>
                    <td style="font-size:13px;font-weight:700">Rp{{ number_format($b->total_price,0,',','.') }}</td>
                    <td>{!! $b->status_badge !!}</td>
                    <td style="font-size:12px;color:#9CA3AF">{{ $b->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn-sm-admin btn-secondary-admin"><i class="bi bi-eye"></i> Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:32px;color:#9CA3AF;font-size:14px">Tidak ada booking</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;border-top:1px solid var(--border)">{{ $bookings->withQueryString()->links() }}</div>
</div>
@endsection
