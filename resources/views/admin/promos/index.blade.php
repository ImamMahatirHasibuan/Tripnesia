@extends('layouts.admin')
@section('title','Manajemen Promo - Tripnesia')
@section('page-title','Manajemen Promo')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.promos.create') }}" style="background:var(--yellow);color:#fff;border:none;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px">
        <i class="bi bi-plus-lg"></i> Tambah Promo
    </a>
</div>
<div class="card-admin">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>Diskon</th><th>Masa Berlaku</th><th>Penggunaan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($promos as $promo)
                <tr>
                    <td style="font-weight:800;font-family:monospace;font-size:13px;color:var(--yellow-dark)">{{ $promo->code }}</td>
                    <td style="font-size:13px;font-weight:600">{{ $promo->name }}</td>
                    <td style="font-size:12px">{{ $promo->type === 'percentage' ? 'Persentase' : 'Fixed' }}</td>
                    <td style="font-size:13px;font-weight:700">{{ $promo->type === 'percentage' ? $promo->discount.'%' : 'Rp'.number_format($promo->discount,0,',','.') }}</td>
                    <td style="font-size:12px">{{ $promo->start_date->format('d M Y') }} - {{ $promo->end_date->format('d M Y') }}</td>
                    <td style="font-size:12px">{{ $promo->usage_count }}{{ $promo->usage_limit ? '/'.$promo->usage_limit : '/∞' }}</td>
                    <td>
                        <span style="padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $promo->status==='active'?'#D1FAE5':'#FEE2E2' }};color:{{ $promo->status==='active'?'#065F46':'#991B1B' }}">
                            {{ $promo->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.promos.edit', $promo) }}" class="btn-sm-admin btn-secondary-admin"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus promo?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm-admin btn-danger-admin"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:32px;color:#9CA3AF;font-size:14px">Belum ada promo</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;border-top:1px solid var(--border)">{{ $promos->links() }}</div>
</div>
@endsection
