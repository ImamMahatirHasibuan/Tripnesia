@extends('layouts.admin')
@section('title','Laporan - Tripnesia')
@section('page-title','Laporan & Statistik')

@section('content')
<!-- Filter Date Range -->
<form method="GET" class="card-admin mb-4" style="padding:20px">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" style="font-size:13px">
        </div>
        <div class="col-md-4">
            <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" style="font-size:13px">
        </div>
        <div class="col-md-4">
            <button type="submit" style="background:var(--yellow);color:#fff;border:none;padding:10px 24px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;width:100%">
                <i class="bi bi-funnel me-1"></i> Terapkan
            </button>
        </div>
    </div>
</form>

<!-- Summary Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#DBEAFE;color:#2563EB"><i class="bi bi-bag"></i></div>
            <div class="stat-value">{{ number_format($totalBookings) }}</div>
            <div class="stat-label">Total Booking Periode Ini</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#D1FAE5;color:#059669"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-value">Rp{{ number_format($totalRevenue/1000000,1) }}Jt</div>
            <div class="stat-label">Total Revenue Periode Ini</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#EDE9FE;color:#7C3AED"><i class="bi bi-people"></i></div>
            <div class="stat-value">{{ number_format($newCustomers) }}</div>
            <div class="stat-label">Customer Baru</div>
        </div>
    </div>
</div>

<!-- Top Trips & Export -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-admin">
            <div class="card-admin-header"><h6>Trip Terlaris Periode Ini</h6></div>
            <div style="padding:20px">
                @foreach($topTrips as $i => $trip)
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;{{ !$loop->last?'padding-bottom:14px;border-bottom:1px solid var(--border)':'' }}">
                    <div style="width:28px;height:28px;background:{{ $i===0?'#FEF3C7':'var(--light-gray)' }};border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:{{ $i===0?'var(--yellow-dark)':'#6B7280' }};flex-shrink:0">{{ $i+1 }}</div>
                    <div style="flex:1">
                        <div style="font-size:13px;font-weight:700;color:var(--dark)">{{ $trip->title }}</div>
                        <div style="font-size:11px;color:#6B7280">{{ $trip->bookings_count }} booking</div>
                    </div>
                    <div style="width:80px;height:6px;background:#E5E7EB;border-radius:3px;overflow:hidden">
                        <div style="height:100%;background:var(--yellow);width:{{ $topTrips->first()->bookings_count > 0 ? ($trip->bookings_count/$topTrips->first()->bookings_count*100) : 0 }}%;border-radius:3px"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-admin">
            <div class="card-admin-header"><h6>Export Laporan</h6></div>
            <div style="padding:20px">
                <div style="margin-bottom:16px">
                    <div style="font-size:13px;font-weight:700;margin-bottom:10px">Laporan Booking</div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.reports.bookings.pdf', ['start_date'=>$startDate,'end_date'=>$endDate]) }}"
                           style="flex:1;background:#FEE2E2;color:#DC2626;border:none;padding:9px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;text-align:center;display:flex;align-items:center;justify-content:center;gap:5px">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>
                        <a href="{{ route('admin.reports.bookings.excel', ['start_date'=>$startDate,'end_date'=>$endDate]) }}"
                           style="flex:1;background:#D1FAE5;color:#065F46;border:none;padding:9px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;text-align:center;display:flex;align-items:center;justify-content:center;gap:5px">
                            <i class="bi bi-file-earmark-excel"></i> Excel
                        </a>
                    </div>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:700;margin-bottom:10px">Laporan Revenue</div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.reports.revenue.pdf', ['start_date'=>$startDate,'end_date'=>$endDate]) }}"
                           style="flex:1;background:#FEE2E2;color:#DC2626;border:none;padding:9px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;text-align:center;display:flex;align-items:center;justify-content:center;gap:5px">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>
                        <a href="{{ route('admin.reports.revenue.excel', ['start_date'=>$startDate,'end_date'=>$endDate]) }}"
                           style="flex:1;background:#D1FAE5;color:#065F46;border:none;padding:9px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;text-align:center;display:flex;align-items:center;justify-content:center;gap:5px">
                            <i class="bi bi-file-earmark-excel"></i> Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
