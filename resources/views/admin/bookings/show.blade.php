@extends('layouts.admin')
@section('title','Detail Booking - Tripnesia')
@section('page-title','Detail Booking')

@section('content')
<div class="row g-4">
<div class="col-lg-8">

    <!-- Booking Info -->
    <div class="card-admin mb-4">
        <div class="card-admin-header">
            <h6>{{ $booking->booking_code }}</h6>
            {!! $booking->status_badge !!}
        </div>
        <div style="padding:20px">
            <div class="row g-3">
                <div class="col-md-6">
                    <div style="font-size:11px;color:#9CA3AF;text-transform:uppercase;letter-spacing:0.5px">Trip</div>
                    <div style="font-size:14px;font-weight:700;margin-top:3px">{{ $booking->trip->title }}</div>
                </div>
                <div class="col-md-6">
                    <div style="font-size:11px;color:#9CA3AF;text-transform:uppercase;letter-spacing:0.5px">Tanggal Keberangkatan</div>
                    <div style="font-size:14px;font-weight:700;margin-top:3px">{{ $booking->departure->departure_date->format('d M Y') }}</div>
                </div>
                <div class="col-md-6">
                    <div style="font-size:11px;color:#9CA3AF;text-transform:uppercase;letter-spacing:0.5px">Customer</div>
                    <div style="font-size:14px;font-weight:700;margin-top:3px">{{ $booking->user->name }}</div>
                    <div style="font-size:12px;color:#6B7280">{{ $booking->user->email }}</div>
                </div>
                <div class="col-md-6">
                    <div style="font-size:11px;color:#9CA3AF;text-transform:uppercase;letter-spacing:0.5px">Kontak</div>
                    <div style="font-size:14px;font-weight:700;margin-top:3px">{{ $booking->contact_phone }}</div>
                    @if($booking->emergency_contact)
                    <div style="font-size:12px;color:#6B7280">Darurat: {{ $booking->emergency_contact }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Participants -->
    <div class="card-admin mb-4">
        <div class="card-admin-header"><h6>Daftar Peserta ({{ $booking->total_participants }} orang)</h6></div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Nama</th><th>Gender</th><th>No. HP</th><th>No. KTP</th><th>Hadir</th></tr></thead>
                <tbody>
                    @foreach($booking->participants as $i => $p)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td style="font-weight:600;font-size:13px">{{ $p->name }}</td>
                        <td style="font-size:13px">{{ $p->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td style="font-size:12px">{{ $p->phone ?? '-' }}</td>
                        <td style="font-size:12px">{{ $p->id_number ?? '-' }}</td>
                        <td>
                            <span style="padding:3px 10px;border-radius:20px;font-size:11px;background:{{ $p->is_attended ? '#D1FAE5' : '#F3F4F6' }};color:{{ $p->is_attended ? '#065F46' : '#6B7280' }}">
                                {{ $p->is_attended ? 'Hadir' : 'Belum' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Payment History -->
    <div class="card-admin">
        <div class="card-admin-header"><h6>Riwayat Pembayaran</h6></div>
        <div style="padding:20px">
            @forelse($booking->payments as $pay)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--light-gray);border-radius:10px;margin-bottom:8px">
                <div>
                    <div style="font-size:13px;font-weight:700">Rp{{ number_format($pay->amount,0,',','.') }}</div>
                    <div style="font-size:11px;color:#6B7280">{{ $pay->payment_method ?? 'Belum dipilih' }} · {{ $pay->created_at->format('d M Y H:i') }}</div>
                </div>
                <span style="padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $pay->status==='paid'?'#D1FAE5':'#FEF3C7' }};color:{{ $pay->status==='paid'?'#065F46':'#92400E' }}">
                    {{ ucfirst($pay->status) }}
                </span>
            </div>
            @empty
            <p style="color:#9CA3AF;font-size:13px;text-align:center;padding:16px">Belum ada pembayaran</p>
            @endforelse
        </div>
    </div>

</div>
<div class="col-lg-4">

    <!-- Update Status -->
    <div class="card-admin mb-4">
        <div class="card-admin-header"><h6>Update Status</h6></div>
        <div style="padding:20px">
            <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                @csrf @method('PUT')
                <select name="status" class="form-select mb-3" style="font-size:13px">
                    @foreach(['pending','paid','confirmed','completed','cancelled','refunded'] as $s)
                    <option value="{{ $s }}" {{ $booking->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" style="width:100%;background:var(--yellow);color:#fff;border:none;padding:10px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer">Update Status</button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="card-admin">
        <div class="card-admin-header"><h6>Ringkasan Harga</h6></div>
        <div style="padding:20px">
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                <span style="color:#6B7280">Harga/orang</span>
                <span>Rp{{ number_format($booking->price_per_person,0,',','.') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                <span style="color:#6B7280">Jumlah peserta</span>
                <span>× {{ $booking->total_participants }}</span>
            </div>
            @if($booking->discount_amount > 0)
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                <span style="color:#10B981">Diskon</span>
                <span style="color:#10B981">-Rp{{ number_format($booking->discount_amount,0,',','.') }}</span>
            </div>
            @endif
            <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:800;border-top:1px solid var(--border);padding-top:12px;margin-top:4px">
                <span>Total</span>
                <span>Rp{{ number_format($booking->total_price,0,',','.') }}</span>
            </div>
        </div>
    </div>

</div>
</div>
@endsection
