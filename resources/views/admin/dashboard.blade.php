@extends('layouts.admin')

@section('title', 'Dashboard Admin - Tripnesia')
@section('page-title', 'Dashboard')

@section('content')

<!-- Stats -->
<div class="row g-3 mb-4">
    @php
    $statCards = [
        ['label' => 'Total Customer', 'value' => number_format($stats['total_users']), 'icon' => 'bi-people', 'color' => '#EDE9FE', 'icon_color' => '#7C3AED', 'change' => '+12%'],
        ['label' => 'Total Booking', 'value' => number_format($stats['total_bookings']), 'icon' => 'bi-bag', 'color' => '#DBEAFE', 'icon_color' => '#2563EB', 'change' => '+8%'],
        ['label' => 'Total Trip Aktif', 'value' => number_format($stats['total_trips']), 'icon' => 'bi-map', 'color' => '#D1FAE5', 'icon_color' => '#059669', 'change' => '+3'],
        ['label' => 'Total Revenue', 'value' => 'Rp' . number_format($stats['total_revenue']/1000000, 1) . 'Jt', 'icon' => 'bi-currency-dollar', 'color' => '#FEF3C7', 'icon_color' => '#D97706', 'change' => '+24%'],
    ];
    @endphp

    @foreach($statCards as $card)
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:{{ $card['color'] }};color:{{ $card['icon_color'] }}">
                <i class="bi {{ $card['icon'] }}"></i>
            </div>
            <div class="stat-value">{{ $card['value'] }}</div>
            <div class="stat-label">{{ $card['label'] }}</div>
            <div class="stat-change" style="color:#10B981"><i class="bi bi-arrow-up me-1"></i>{{ $card['change'] }} bulan ini</div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts + Top Trips -->
<div class="row g-3 mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8">
        <div class="card-admin" style="padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                <h6 style="font-size:14px;font-weight:700;margin:0">Revenue Bulanan {{ date('Y') }}</h6>
                <span style="font-size:12px;color:#6B7280">Tahun {{ date('Y') }}</span>
            </div>
            <canvas id="revenueChart" height="80"></canvas>
        </div>
    </div>

    <!-- Top Trips -->
    <div class="col-lg-4">
        <div class="card-admin" style="padding:20px;height:100%">
            <h6 style="font-size:14px;font-weight:700;margin-bottom:16px">Trip Terlaris</h6>
            @foreach($topTrips as $i => $trip)
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;{{ !$loop->last ? 'padding-bottom:14px;border-bottom:1px solid var(--border)' : '' }}">
                <div style="width:28px;height:28px;background:{{ $i === 0 ? '#FEF3C7' : 'var(--light-gray)' }};border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:{{ $i === 0 ? 'var(--yellow-dark)' : '#6B7280' }};flex-shrink:0">
                    {{ $i + 1 }}
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:12px;font-weight:700;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $trip->title }}</div>
                    <div style="font-size:11px;color:#6B7280">{{ $trip->bookings_count }} booking</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card-admin">
    <div class="card-admin-header">
        <h6>Booking Terbaru</h6>
        <a href="{{ route('admin.bookings.index') }}" style="font-size:12px;color:var(--yellow);text-decoration:none;font-weight:600">Lihat Semua</a>
    </div>
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Customer</th>
                    <th>Trip</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings as $booking)
                <tr>
                    <td style="font-weight:700;font-size:12px">{{ $booking->booking_code }}</td>
                    <td>
                        <div style="font-size:13px;font-weight:600;color:var(--dark)">{{ $booking->user->name }}</div>
                        <div style="font-size:11px;color:#6B7280">{{ $booking->user->email }}</div>
                    </td>
                    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px">{{ $booking->trip->title }}</td>
                    <td style="font-weight:700;font-size:13px">Rp{{ number_format($booking->total_price,0,',','.') }}</td>
                    <td>{!! $booking->status_badge !!}</td>
                    <td style="font-size:12px;color:#6B7280">{{ $booking->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-sm-admin btn-secondary-admin">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const data   = @json($monthlyRevenue);
const values = months.map((_, i) => {
    const found = data.find(d => d.month === (i+1));
    return found ? found.total : 0;
});

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue (Rp)',
            data: values,
            backgroundColor: '#FEF3C7',
            borderColor: '#F59E0B',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: '#F3F4F6' }, ticks: { font: { size: 11 }, callback: v => 'Rp' + (v/1000000).toFixed(1) + 'Jt' } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush
@endsection
