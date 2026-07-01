@extends('layouts.app')

@section('title', 'Dashboard - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container">
<div class="row g-4">

    <!-- SIDEBAR -->
    <div class="col-lg-3">
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden">
            <!-- Profile -->
            <div style="padding:24px;text-align:center;border-bottom:1px solid var(--border)">
                <img src="{{ auth()->user()->avatar_url }}" alt=""
                     style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow);margin-bottom:10px">
                <div style="font-size:16px;font-weight:700;color:var(--dark)">{{ auth()->user()->name }}</div>
                <div style="font-size:12px;color:var(--gray)">{{ auth()->user()->email }}</div>
            </div>
            <!-- Menu -->
            <div style="padding:8px">
                @php
                $sideMenu = [
                    ['route' => 'customer.dashboard', 'icon' => 'bi-grid', 'label' => 'Dashboard'],
                    ['route' => 'customer.bookings.index', 'icon' => 'bi-bag', 'label' => 'My Booking'],
                    ['route' => 'customer.wishlist.index', 'icon' => 'bi-heart', 'label' => 'Wishlist'],
                    ['route' => 'customer.history', 'icon' => 'bi-clock-history', 'label' => 'Riwayat Trip'],
                    ['route' => 'customer.profile.edit', 'icon' => 'bi-person', 'label' => 'Profil'],
                ];
                @endphp
                @foreach($sideMenu as $item)
                <a href="{{ route($item['route']) }}"
                   style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;transition:all 0.15s;{{ request()->routeIs($item['route']) ? 'background:var(--yellow-light);color:var(--yellow-dark)' : 'color:var(--gray)' }}">
                    <i class="bi {{ $item['icon'] }}" style="font-size:16px;width:20px"></i>
                    {{ $item['label'] }}
                </a>
                @endforeach
                <div style="border-top:1px solid var(--border);margin-top:8px;padding-top:8px">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-size:13px;font-weight:600;color:#EF4444;background:none;border:none;cursor:pointer;width:100%;transition:all 0.15s">
                            <i class="bi bi-box-arrow-right" style="font-size:16px;width:20px"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-lg-9">

        <!-- Greeting -->
        <div style="margin-bottom:24px">
            <h4 style="font-size:22px;font-weight:900;color:var(--dark);margin-bottom:4px">Dashboard</h4>
            <p style="font-size:14px;color:var(--gray);margin:0">Siap untuk petualangan berikutnya?</p>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Total Booking</div>
                    <div style="font-size:28px;font-weight:900;color:var(--dark)">{{ auth()->user()->bookings()->count() }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Trip Selesai</div>
                    <div style="font-size:28px;font-weight:900;color:var(--dark)">{{ $completedTrips }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Wishlist</div>
                    <div style="font-size:28px;font-weight:900;color:var(--dark)">{{ $wishlistCount }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div style="background:#fff;border-radius:14px;border:1px solid var(--border);padding:20px">
                    <div style="font-size:11px;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">Total Pengeluaran</div>
                    <div style="font-size:18px;font-weight:900;color:var(--dark)">Rp{{ number_format($totalSpent/1000000,1) }}Jt</div>
                </div>
            </div>
        </div>

        <!-- Active Bookings -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:24px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                <h5 style="font-size:16px;font-weight:800;margin:0">Booking Terbaru</h5>
                <a href="{{ route('customer.bookings.index') }}" style="font-size:13px;color:var(--yellow);text-decoration:none;font-weight:600">Lihat Semua</a>
            </div>

            @forelse($activeBookings as $booking)
            <div style="display:flex;gap:14px;align-items:flex-start;padding:14px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border)' : '' }}">
                <img src="{{ $booking->trip->thumbnail_url }}" alt=""
                     style="width:72px;height:56px;object-fit:cover;border-radius:10px;flex-shrink:0">
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $booking->trip->title }}</div>
                    <div style="font-size:12px;color:var(--gray);margin-top:2px">
                        <i class="bi bi-calendar3 me-1"></i>{{ $booking->departure->departure_date->format('d M Y') }}
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0">
                    {!! $booking->status_badge !!}
                    <div style="margin-top:6px">
                        <a href="{{ route('customer.bookings.show', $booking) }}"
                           class="btn-yellow text-decoration-none d-inline-block" style="padding:5px 14px;font-size:12px;border-radius:6px">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:32px;color:var(--gray)">
                <i class="bi bi-bag" style="font-size:40px;display:block;margin-bottom:12px;opacity:0.3"></i>
                <p style="font-size:14px;margin:0">Belum ada booking aktif</p>
                <a href="{{ route('trips.index') }}" class="btn-yellow text-decoration-none d-inline-block mt-3" style="padding:8px 20px;font-size:13px;border-radius:8px">
                    Cari Trip
                </a>
            </div>
            @endforelse
        </div>

        <!-- Recommended Trips -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                <h5 style="font-size:16px;font-weight:800;margin:0">Rekomendasi Untukmu</h5>
                <a href="{{ route('trips.index') }}" style="font-size:13px;color:var(--yellow);text-decoration:none;font-weight:600">Lihat Semua</a>
            </div>
            <div class="row g-3">
                @foreach(\App\Models\Trip::active()->with('images','upcomingDepartures','reviews')->take(3)->get() as $trip)
                <div class="col-md-4">
                    <div class="trip-card" onclick="window.location='{{ route('trips.show', $trip) }}'">
                        <div class="trip-card-img">
                            <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}">
                            <span class="trip-card-badge badge-open-trip">Open Trip</span>
                        </div>
                        <div class="trip-card-body">
                            <div class="trip-title">{{ $trip->title }}</div>
                            <div class="trip-price mt-1">{{ $trip->display_price }}<span class="per"> / orang</span></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
</div>
</div>
@endsection
