@extends('layouts.admin')
@section('title','Manajemen Pembayaran - Tripnesia')
@section('page-title','Manajemen Pembayaran')

@section('content')
<div class="mb-4">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <select name="status" class="form-select form-select-sm" style="width:160px;font-size:13px">
            <option value="">Semua Status</option>
            @foreach(['pending','paid','failed','refunded','expired'] as $s)
            <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-secondary" style="font-size:13px">Filter</button>
    </form>
</div>

<div class="card-admin">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Booking</th><th>Customer</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($payments as $pay)
                <tr>
                    <td style="font-size:12px;font-weight:700;font-family:monospace">{{ $pay->booking->booking_code }}</td>
                    <td>
                        <div style="font-size:13px;font-weight:600">{{ $pay->booking->user->name }}</div>
                        <div style="font-size:11px;color:#9CA3AF">{{ $pay->booking->trip->title }}</div>
                    </td>
                    <td style="font-size:12px">{{ $pay->payment_method ?? '-' }}</td>
                    <td style="font-size:13px;font-weight:700">Rp{{ number_format($pay->amount,0,',','.') }}</td>
                    <td>
                        <span style="padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $pay->status==='paid'?'#D1FAE5':($pay->status==='pending'?'#FEF3C7':'#FEE2E2') }};color:{{ $pay->status==='paid'?'#065F46':($pay->status==='pending'?'#92400E':'#991B1B') }}">
                            {{ ucfirst($pay->status) }}
                        </span>
                    </td>
                    <td style="font-size:12px;color:#9CA3AF">{{ $pay->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($pay->status === 'pending')
                            <form action="{{ route('admin.payments.verify', $pay) }}" method="POST" class="d-inline">
                                @csrf @method('PUT')
                                <button class="btn-sm-admin" style="background:#D1FAE5;color:#065F46;font-size:11px">✓ Verifikasi</button>
                            </form>
                            @endif
                            @if($pay->status === 'paid')
                            <form action="{{ route('admin.payments.refund', $pay) }}" method="POST" class="d-inline" onsubmit="return confirm('Proses refund?')">
                                @csrf @method('PUT')
                                <button class="btn-sm-admin btn-danger-admin" style="font-size:11px">Refund</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:#9CA3AF;font-size:14px">Tidak ada data pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;border-top:1px solid var(--border)">{{ $payments->withQueryString()->links() }}</div>
</div>
@endsection
