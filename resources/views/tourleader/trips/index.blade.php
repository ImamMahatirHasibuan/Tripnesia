@extends('layouts.app')
@section('title','Kelola Trip - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:calc(100vh - 70px);padding:32px 0">
<div class="container">
<h4 style="font-size:20px;font-weight:800;margin-bottom:24px">Trip Saya</h4>
<div class="row g-3">
    @forelse($trips as $trip)
    <div class="col-md-6 col-lg-4">
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden;transition:all 0.2s" class="trip-card">
            <div style="position:relative;height:160px;overflow:hidden">
                <img src="{{ $trip->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                <span style="position:absolute;top:10px;left:10px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $trip->status==='active'?'#D1FAE5':'#FEE2E2' }};color:{{ $trip->status==='active'?'#065F46':'#991B1B' }}">
                    {{ ucfirst($trip->status) }}
                </span>
            </div>
            <div style="padding:16px">
                <div style="font-size:14px;font-weight:700;color:var(--dark);margin-bottom:4px">{{ $trip->title }}</div>
                <div style="font-size:12px;color:var(--gray);margin-bottom:12px">{{ $trip->duration }} Hari · {{ $trip->departures->count() }} jadwal</div>
                <a href="{{ route('tourleader.trips.show', $trip) }}" class="btn-yellow d-block text-center text-decoration-none" style="padding:9px;font-size:13px;border-radius:8px">
                    Kelola Trip
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12" style="text-align:center;padding:64px;color:var(--gray)">
        <i class="bi bi-map" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.3"></i>
        <p>Belum ada trip yang ditugaskan</p>
    </div>
    @endforelse
</div>
</div>
</div>
@endsection
