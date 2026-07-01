@extends('layouts.admin')
@section('title','Manajemen Review - Tripnesia')
@section('page-title','Manajemen Review')

@section('content')
<div class="mb-4">
    <form class="d-flex gap-2" method="GET">
        <select name="status" class="form-select form-select-sm" style="width:160px;font-size:13px">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status')==='pending'?'selected':'' }}>Pending</option>
            <option value="approved" {{ request('status')==='approved'?'selected':'' }}>Approved</option>
            <option value="rejected" {{ request('status')==='rejected'?'selected':'' }}>Rejected</option>
        </select>
        <button class="btn btn-sm btn-secondary" style="font-size:13px">Filter</button>
    </form>
</div>
<div class="card-admin">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead><tr><th>User</th><th>Trip</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Tgl</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($reviews as $review)
                <tr>
                    <td style="font-size:13px;font-weight:600">{{ $review->user->name }}</td>
                    <td style="font-size:12px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $review->trip->title }}</td>
                    <td>
                        <div class="d-flex">
                            @for($i=1;$i<=5;$i++)
                            <i class="bi bi-star{{ $i<=$review->rating?'-fill':'' }}" style="color:#F59E0B;font-size:12px"></i>
                            @endfor
                        </div>
                    </td>
                    <td style="font-size:12px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $review->comment }}</td>
                    <td>
                        <span style="padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $review->status==='approved'?'#D1FAE5':($review->status==='pending'?'#FEF3C7':'#FEE2E2') }};color:{{ $review->status==='approved'?'#065F46':($review->status==='pending'?'#92400E':'#991B1B') }}">
                            {{ ucfirst($review->status) }}
                        </span>
                    </td>
                    <td style="font-size:12px;color:#9CA3AF">{{ $review->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($review->status === 'pending')
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="d-inline">
                                @csrf @method('PUT')
                                <button class="btn-sm-admin" style="background:#D1FAE5;color:#065F46;font-size:11px">✓ Approve</button>
                            </form>
                            @endif
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus review ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm-admin btn-danger-admin"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:#9CA3AF;font-size:14px">Tidak ada review</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;border-top:1px solid var(--border)">{{ $reviews->withQueryString()->links() }}</div>
</div>
@endsection
