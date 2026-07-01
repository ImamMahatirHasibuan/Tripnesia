@extends('layouts.app')
@section('title', 'My Booking - Tripnesia')

@section('content')
<div style="background:var(--light-gray);min-height:100vh;padding:32px 0">
<div class="container">
<div class="row g-4">

    <!-- Sidebar -->
    <div class="col-lg-3">
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden">
            <div style="padding:20px;text-align:center;border-bottom:1px solid var(--border)">
                <img src="{{ auth()->user()->avatar_url }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid var(--yellow);margin-bottom:10px">
                <div style="font-size:15px;font-weight:700">{{ auth()->user()->name }}</div>
                <div style="font-size:12px;color:var(--gray)">{{ auth()->user()->email }}</div>
            </div>
            <div style="padding:8px">
                @php
                $sideMenu = [
                    ['route'=>'customer.dashboard','icon'=>'bi-grid','label'=>'Dashboard'],
                    ['route'=>'customer.bookings.index','icon'=>'bi-bag','label'=>'My Booking'],
                    ['route'=>'customer.wishlist.index','icon'=>'bi-heart','label'=>'Wishlist'],
                    ['route'=>'customer.history','icon'=>'bi-clock-history','label'=>'Riwayat Trip'],
                    ['route'=>'customer.profile.edit','icon'=>'bi-person','label'=>'Profil'],
                ];
                @endphp
                @foreach($sideMenu as $m)
                <a href="{{ route($m['route']) }}" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:600;transition:all 0.15s;{{ request()->routeIs($m['route']) ? 'background:var(--yellow-light);color:var(--yellow-dark)' : 'color:var(--gray)' }}">
                    <i class="bi {{ $m['icon'] }}" style="font-size:16px;width:20px"></i>{{ $m['label'] }}
                </a>
                @endforeach
                <div style="border-top:1px solid var(--border);margin-top:8px;padding-top:8px">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;font-size:13px;font-weight:600;color:#EF4444;background:none;border:none;cursor:pointer;width:100%">
                            <i class="bi bi-box-arrow-right" style="font-size:16px;width:20px"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="col-lg-9">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h4 style="font-size:20px;font-weight:900;margin:0">My Booking</h4>
            <a href="{{ route('trips.index') }}" class="btn-yellow text-decoration-none" style="padding:9px 20px;font-size:13px;border-radius:8px">
                + Booking Trip Baru
            </a>
        </div>

        <!-- Status Filter Tabs -->
        <div style="display:flex;gap:6px;margin-bottom:20px;flex-wrap:wrap">
            @foreach([''=>'Semua','pending'=>'Pending','paid'=>'Paid','confirmed'=>'Confirmed','completed'=>'Completed'] as $val=>$label)
            <a href="{{ route('customer.bookings.index', $val ? ['status'=>$val] : []) }}"
               style="padding:7px 16px;border-radius:20px;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s;
               {{ request('status')===$val ? 'background:var(--yellow);color:#fff' : 'background:#fff;color:var(--gray);border:1px solid var(--border)' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        @forelse($bookings as $booking)
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:14px;transition:all 0.2s" class="hover-lift">
            <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
                <img src="{{ $booking->trip->thumbnail_url }}" style="width:80px;height:64px;object-fit:cover;border-radius:10px;flex-shrink:0">
                <div style="flex:1;min-width:200px">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;flex-wrap:wrap">
                        <div>
                            <div style="font-size:15px;font-weight:800;color:var(--dark)">{{ $booking->trip->title }}</div>
                            <div style="font-size:12px;color:var(--gray);margin-top:3px">
                                <i class="bi bi-calendar3 me-1"></i>{{ $booking->departure->departure_date->format('d M Y') }}
                                &nbsp;·&nbsp;<i class="bi bi-people me-1"></i>{{ $booking->total_participants }} peserta
                            </div>
                            <div style="font-size:12px;color:var(--gray);margin-top:2px">
                                <i class="bi bi-hash me-1"></i>{{ $booking->booking_code }}
                            </div>
                        </div>
                        {!! $booking->status_badge !!}
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:14px;flex-wrap:wrap;gap:8px">
                        <div style="font-size:16px;font-weight:900;color:var(--dark)">
                            Rp{{ number_format($booking->total_price,0,',','.') }}
                        </div>
                        <div class="d-flex gap-2">
                            @if(in_array($booking->status,['paid','confirmed','completed']))
                            <a href="{{ route('customer.bookings.ticket', $booking) }}" style="background:#D1FAE5;color:#065F46;text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700;display:flex;align-items:center;gap:4px">
                                <i class="bi bi-ticket-perforated"></i> E-Ticket
                            </a>
                            @endif
                            @if($booking->status==='pending')
                            <a href="{{ route('payment.status', $booking) }}" style="background:var(--yellow);color:#fff;text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700">
                                Bayar Sekarang
                            </a>
                            @endif
                            <a href="{{ route('customer.bookings.show', $booking) }}" style="background:var(--light-gray);color:var(--dark);text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;border:1px solid var(--border)">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:64px;text-align:center">
            <div style="font-size:48px;margin-bottom:16px">🎒</div>
            <h5 style="font-weight:700;margin-bottom:8px">Belum Ada Booking</h5>
            <p style="color:var(--gray);font-size:14px;margin-bottom:24px">Yuk, cari dan pesan trip impianmu!</p>
            <a href="{{ route('trips.index') }}" class="btn-yellow text-decoration-none d-inline-block" style="padding:12px 28px;border-radius:10px;font-size:14px">
                Cari Trip Sekarang
            </a>
        </div>
        @endforelse

        <div class="mt-3">{{ $bookings->links() }}</div>
    </div>

</div>
</div>
</div>

@push('styles')
<style>.hover-lift:hover { box-shadow:0 8px 24px rgba(0,0,0,0.07);transform:translateY(-2px); }</style>
@endpush
@endsection
