@extends('layouts.app')
@section('title','Tour Leader Dashboard - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:calc(100vh - 70px);padding:32px 0">
<div class="container">
    <div class="row g-4">

        <!-- Sidebar -->
        <div class="col-lg-3">
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden">
                <div style="padding:20px;text-align:center;border-bottom:1px solid var(--border)">
                    <img src="{{ auth()->user()->avatar_url }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow);margin-bottom:10px">
                    <div style="font-size:15px;font-weight:700">{{ auth()->user()->name }}</div>
                    <div style="font-size:12px;color:var(--gray)">Tour Leader</div>
                </div>
                <div style="padding:8px">
                    <a href="{{ route('tourleader.dashboard') }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;{{ request()->routeIs('tourleader.dashboard') ? 'background:var(--yellow-light);color:var(--yellow-dark)' : 'color:var(--gray)' }}">
                        <i class="bi bi-speedometer2" style="font-size:16px;width:20px"></i> Dashboard
                    </a>
                    <a href="{{ route('tourleader.trips.index') }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;{{ request()->routeIs('tourleader.trips*') ? 'background:var(--yellow-light);color:var(--yellow-dark)' : 'color:var(--gray)' }}">
                        <i class="bi bi-map" style="font-size:16px;width:20px"></i> Kelola Trip
                    </a>
                    <div style="border-top:1px solid var(--border);margin:8px 0"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-size:13px;font-weight:600;color:#EF4444;background:none;border:none;cursor:pointer;width:100%">
                            <i class="bi bi-box-arrow-right" style="font-size:16px;width:20px"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main -->
        <div class="col-lg-9">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;margin-bottom:8px">Total Trip</div>
                        <div style="font-size:28px;font-weight:900">{{ $trips->count() }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;margin-bottom:8px">Total Peserta</div>
                        <div style="font-size:28px;font-weight:900">{{ $totalParticipants }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                        <div style="font-size:11px;color:var(--gray);text-transform:uppercase;margin-bottom:8px">Trip Mendatang</div>
                        <div style="font-size:28px;font-weight:900">{{ $upcomingTrips->count() }}</div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Trips -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px">
                <h5 style="font-size:16px;font-weight:800;margin-bottom:20px">Trip Mendatang</h5>
                @forelse($upcomingTrips as $trip)
                <div style="display:flex;gap:14px;align-items:flex-start;padding:14px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border)' : '' }}">
                    <img src="{{ $trip->thumbnail_url }}" style="width:72px;height:56px;object-fit:cover;border-radius:10px;flex-shrink:0">
                    <div style="flex:1">
                        <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $trip->title }}</div>
                        <div style="font-size:12px;color:var(--gray);margin-top:2px">
                            <i class="bi bi-calendar3 me-1"></i>{{ $trip->upcomingDepartures->first()->departure_date->format('d M Y') }}
                            · Kuota {{ $trip->upcomingDepartures->first()->quota_available }}
                        </div>
                    </div>
                    <a href="{{ route('tourleader.trips.show', $trip) }}" class="btn-yellow text-decoration-none" style="padding:7px 16px;font-size:12px;border-radius:8px">Kelola</a>
                </div>
                @empty
                <div style="text-align:center;padding:32px;color:var(--gray)">
                    <i class="bi bi-calendar-x" style="font-size:36px;display:block;margin-bottom:10px;opacity:0.3"></i>
                    <p style="font-size:14px">Tidak ada trip mendatang</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</div>
@endsection
