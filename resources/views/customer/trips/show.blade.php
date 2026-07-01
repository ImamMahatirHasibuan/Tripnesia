@extends('layouts.app')

@section('title', $trip->title . ' - Tripnesia')

@section('content')

<!-- Breadcrumb -->
<div style="background:#fff;border-bottom:1px solid var(--border);padding:12px 0">
    <div class="container">
        <nav style="font-size:13px;color:var(--gray)">
            <a href="{{ route('home') }}" style="color:var(--gray);text-decoration:none">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('trips.index') }}" style="color:var(--gray);text-decoration:none">Open Trip</a>
            <span class="mx-2">/</span>
            <span style="color:var(--dark);font-weight:500">{{ $trip->title }}</span>
        </nav>
    </div>
</div>

<div class="container" style="padding-top:32px;padding-bottom:48px">
<div class="row g-4">

    <!-- ===== LEFT: Main Content ===== -->
    <div class="col-lg-8">

        <!-- Image Gallery -->
        <div style="border-radius:16px;overflow:hidden;margin-bottom:24px">
            <div class="row g-2">
                <div class="col-8">
                    <img src="{{ $trip->thumbnail_url }}" alt="{{ $trip->title }}"
                         style="width:100%;height:360px;object-fit:cover;border-radius:12px 0 0 12px;cursor:pointer"
                         id="mainImg">
                </div>
                <div class="col-4">
                    <div class="d-flex flex-column gap-2 h-100">
                        @foreach($trip->images->take(3) as $i => $img)
                        <div style="flex:1;position:relative;overflow:hidden;border-radius:{{ $loop->last && $trip->images->count() > 3 ? '0 0 12px 0' : ($loop->first ? '0 12px 0 0' : '0') }}">
                            <img src="{{ $img->url }}" alt=""
                                 style="width:100%;height:{{ $i === 2 && $trip->images->count() > 3 ? '112px' : '112px' }};object-fit:cover;cursor:pointer">
                            @if($loop->last && $trip->images->count() > 3)
                            <div style="position:absolute;inset:0;background:rgba(0,0,0,0.55);display:flex;align-items:center;justify-content:center;cursor:pointer;border-radius:0 0 12px 0">
                                <span style="color:#fff;font-size:14px;font-weight:700">+{{ $trip->images->count() - 3 }} Foto</span>
                            </div>
                            @endif
                        </div>
                        @endforeach

                        @if($trip->images->isEmpty())
                        <div style="flex:1;background:var(--light-gray);border-radius:0 12px 0 0;display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-image" style="font-size:32px;color:#D1D5DB"></i>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div style="background:#fff;border-radius:16px;border:1px solid var(--border);overflow:hidden">
            <ul class="nav" style="border-bottom:1px solid var(--border);padding:0 24px">
                @foreach(['deskripsi' => 'Deskripsi', 'itinerary' => 'Itinerary', 'fasilitas' => 'Fasilitas', 'tidak-termasuk' => 'Tidak Termasuk', 'ulasan' => 'Ulasan'] as $key => $label)
                <li class="nav-item">
                    <button class="nav-link {{ $key === 'deskripsi' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-{{ $key }}"
                        style="font-size:13px;font-weight:600;padding:16px 20px;border:none;border-bottom:2px solid transparent;color:var(--gray);background:transparent;transition:all 0.15s">
                        {{ $label }}
                    </button>
                </li>
                @endforeach
            </ul>

            <div class="tab-content p-4">
                <!-- Deskripsi -->
                <div class="tab-pane fade show active" id="tab-deskripsi">
                    <div style="font-size:14px;line-height:1.9;color:#374151">
                        {!! nl2br(e($trip->description)) !!}
                    </div>

                    @if($trip->meeting_point)
                    <div style="background:var(--light-gray);border-radius:10px;padding:16px;margin-top:20px">
                        <div style="font-size:13px;font-weight:700;margin-bottom:4px"><i class="bi bi-geo-alt-fill me-2" style="color:var(--yellow)"></i>Meeting Point</div>
                        <div style="font-size:13px;color:var(--gray)">{{ $trip->meeting_point }}</div>
                    </div>
                    @endif

                    @if($trip->facilities && count($trip->facilities) > 0)
                    <div class="mt-4">
                        <h6 style="font-size:14px;font-weight:700;margin-bottom:16px">Highlight Destinasi</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(array_slice($trip->facilities, 0, 8) as $fac)
                            <span style="background:#fff;border:1px solid var(--border);border-radius:8px;padding:7px 14px;font-size:13px;display:flex;align-items:center;gap:6px">
                                <i class="bi bi-check-circle-fill" style="color:#10B981;font-size:12px"></i> {{ $fac }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Itinerary -->
                <div class="tab-pane fade" id="tab-itinerary">
                    @if($trip->itinerary && count($trip->itinerary) > 0)
                    @foreach($trip->itinerary as $day => $activities)
                    <div style="margin-bottom:24px">
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                            <div style="width:32px;height:32px;background:var(--yellow);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0">
                                {{ $day + 1 }}
                            </div>
                            <h6 style="font-size:14px;font-weight:700;margin:0">Hari {{ $day + 1 }}</h6>
                        </div>
                        <div style="padding-left:44px">
                            @if(is_array($activities))
                                @foreach($activities as $act)
                                <div style="display:flex;gap:12px;margin-bottom:10px">
                                    <div style="width:6px;height:6px;background:var(--yellow);border-radius:50%;margin-top:6px;flex-shrink:0"></div>
                                    <span style="font-size:13px;color:#374151">{{ $act }}</span>
                                </div>
                                @endforeach
                            @else
                                <p style="font-size:13px;color:#374151">{{ $activities }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    @else
                    <p style="font-size:14px;color:var(--gray);text-align:center;padding:24px">Itinerary belum tersedia.</p>
                    @endif
                </div>

                <!-- Fasilitas -->
                <div class="tab-pane fade" id="tab-fasilitas">
                    @if($trip->facilities && count($trip->facilities) > 0)
                    <div class="row g-3">
                        @foreach($trip->facilities as $fac)
                        <div class="col-md-6">
                            <div style="display:flex;align-items:center;gap:10px;padding:12px;background:var(--light-gray);border-radius:10px">
                                <i class="bi bi-check-circle-fill" style="color:#10B981;font-size:16px;flex-shrink:0"></i>
                                <span style="font-size:13px;font-weight:500">{{ $fac }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p style="color:var(--gray);text-align:center;padding:24px;font-size:14px">Informasi fasilitas belum tersedia.</p>
                    @endif
                </div>

                <!-- Tidak Termasuk -->
                <div class="tab-pane fade" id="tab-tidak-termasuk">
                    <div class="row g-3">
                        @php
                        $notIncluded = ['Tiket pesawat / transportasi dari kota asal', 'Asuransi perjalanan', 'Pengeluaran pribadi', 'Makanan di luar yang sudah termasuk di itinerary', 'Tips untuk guide atau porter'];
                        @endphp
                        @foreach($notIncluded as $item)
                        <div class="col-md-6">
                            <div style="display:flex;align-items:center;gap:10px;padding:12px;background:#FEF2F2;border-radius:10px">
                                <i class="bi bi-x-circle-fill" style="color:#EF4444;font-size:16px;flex-shrink:0"></i>
                                <span style="font-size:13px;font-weight:500">{{ $item }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ulasan -->
                <div class="tab-pane fade" id="tab-ulasan">
                    <!-- Rating Summary -->
                    <div style="display:flex;gap:24px;align-items:center;padding:20px;background:var(--light-gray);border-radius:12px;margin-bottom:24px">
                        <div class="text-center">
                            <div style="font-size:48px;font-weight:900;color:var(--dark)">{{ number_format($trip->average_rating, 1) }}</div>
                            <div class="d-flex justify-content-center mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= round($trip->average_rating) ? '-fill' : '' }} star-icon me-1"></i>
                                @endfor
                            </div>
                            <div style="font-size:12px;color:var(--gray)">{{ $trip->reviews_count }} ulasan</div>
                        </div>
                        <div style="flex:1">
                            @for($r = 5; $r >= 1; $r--)
                            @php $cnt = $trip->reviews->where('rating', $r)->count(); $pct = $trip->reviews_count ? ($cnt / $trip->reviews_count * 100) : 0; @endphp
                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                                <span style="font-size:12px;color:var(--gray);width:12px">{{ $r }}</span>
                                <i class="bi bi-star-fill star-icon" style="font-size:11px"></i>
                                <div style="flex:1;height:6px;background:#E5E7EB;border-radius:3px;overflow:hidden">
                                    <div style="height:100%;background:var(--yellow);width:{{ $pct }}%;border-radius:3px;transition:width 0.5s"></div>
                                </div>
                                <span style="font-size:12px;color:var(--gray);width:24px">{{ $cnt }}</span>
                            </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Review List -->
                    @forelse($trip->reviews->take(5) as $review)
                    <div style="padding:16px 0;border-bottom:1px solid var(--border)">
                        <div style="display:flex;gap:12px;align-items:flex-start">
                            <img src="{{ $review->user->avatar_url }}" alt=""
                                 style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0">
                            <div style="flex:1">
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:4px">
                                    <div>
                                        <div style="font-size:14px;font-weight:700;color:var(--dark)">{{ $review->user->name }}</div>
                                        <div class="d-flex">
                                            @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} star-icon me-1" style="font-size:10px"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <span style="font-size:12px;color:var(--gray)">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                                <p style="font-size:13px;color:#374151;margin-top:8px;line-height:1.7">{{ $review->comment }}</p>
                                @if($review->image)
                                <img src="{{ $review->image_url }}" alt="" style="width:80px;height:80px;object-fit:cover;border-radius:8px;margin-top:8px">
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center;padding:32px;color:var(--gray);font-size:14px">
                        <i class="bi bi-chat-dots" style="font-size:32px;display:block;margin-bottom:8px;opacity:0.3"></i>
                        Belum ada ulasan untuk trip ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- ===== RIGHT: Booking Sidebar ===== -->
    <div class="col-lg-4">
        <div style="position:sticky;top:80px">

            <!-- Price Card -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:24px;margin-bottom:20px">
                <div style="font-size:13px;color:var(--gray);margin-bottom:4px">Mulai dari</div>
                <div style="font-size:28px;font-weight:900;color:var(--dark);margin-bottom:4px">
                    {{ $trip->display_price }}
                    <span style="font-size:14px;font-weight:400;color:var(--gray)">/ orang</span>
                </div>

                @if($trip->upcomingDepartures->isNotEmpty())
                <div style="background:var(--light-gray);border-radius:10px;padding:14px;margin:16px 0">
                    <div style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:8px">Jadwal Tersedia</div>
                    @foreach($trip->upcomingDepartures->take(3) as $dep)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;{{ !$loop->last ? 'border-bottom:1px solid var(--border)' : '' }}">
                        <div>
                            <div style="font-size:12px;font-weight:600;color:var(--dark)">
                                {{ $dep->departure_date->format('d M') }} - {{ $dep->return_date->format('d M Y') }}
                            </div>
                            <div style="font-size:11px;color:var(--gray)">Sisa {{ $dep->quota_available }} kursi</div>
                        </div>
                        <span style="background:{{ $dep->quota_available > 5 ? '#D1FAE5' : '#FEF3C7' }};color:{{ $dep->quota_available > 5 ? '#065F46' : '#92400E' }};font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px">
                            {{ $dep->quota_available > 5 ? 'Tersedia' : 'Hampir Penuh' }}
                        </span>
                    </div>
                    @endforeach
                </div>

                <div style="font-size:13px;color:var(--gray);margin-bottom:16px">
                    <i class="bi bi-people me-1"></i> Kuota Tersedia:
                    <span style="font-weight:700;color:var(--dark)">{{ $trip->upcomingDepartures->first()->quota_available }} orang</span>
                </div>
                @endif

                <!-- Trip Info -->
                <div style="font-size:13px;color:var(--gray);margin-bottom:6px">
                    <i class="bi bi-clock me-2" style="color:var(--yellow)"></i>
                    <strong style="color:var(--dark)">{{ $trip->duration }} Hari {{ $trip->duration-1 }} Malam</strong>
                </div>
                <div style="font-size:13px;color:var(--gray);margin-bottom:6px">
                    <i class="bi bi-tag me-2" style="color:var(--yellow)"></i>
                    <strong style="color:var(--dark)">{{ $trip->type === 'open_trip' ? 'Open Trip' : 'Private Trip' }}</strong>
                </div>
                <div style="font-size:13px;color:var(--gray);margin-bottom:16px">
                    <i class="bi bi-check-circle me-2" style="color:#10B981"></i>
                    <strong style="color:var(--dark)">Berangkat Pasti</strong>
                </div>

                <!-- Number of seats -->
                <div style="font-size:13px;color:var(--gray);margin-bottom:6px">Jumlah Tersedia</div>
                <div style="font-size:14px;font-weight:700;color:var(--dark);margin-bottom:20px">
                    {{ $trip->upcomingDepartures->sum('quota_available') }} Seat
                </div>

                @if($trip->upcomingDepartures->isNotEmpty())
                <a href="{{ route('customer.bookings.create', $trip) }}" class="btn-yellow d-block text-center text-decoration-none" style="padding:14px;font-size:15px;border-radius:10px">
                    Pesan Sekarang
                </a>
                @else
                <button class="btn-yellow d-block w-100" disabled style="opacity:0.5;cursor:not-allowed;padding:14px;font-size:15px;border-radius:10px">
                    Tidak Ada Jadwal
                </button>
                @endif

                <!-- Share -->
                <div style="margin-top:16px;border-top:1px solid var(--border);padding-top:16px">
                    <div style="font-size:12px;font-weight:700;color:var(--dark);margin-bottom:10px">Share Trip</div>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank"
                           style="width:36px;height:36px;background:#1877F2;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;text-decoration:none">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($trip->title) }}" target="_blank"
                           style="width:36px;height:36px;background:#1DA1F2;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;text-decoration:none">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($trip->title . ' - ' . request()->url()) }}" target="_blank"
                           style="width:36px;height:36px;background:#25D366;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;text-decoration:none">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Meeting Point -->
            @if($trip->meeting_point)
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px;margin-bottom:20px">
                <h6 style="font-size:14px;font-weight:700;margin-bottom:12px">Meeting Point</h6>
                <div style="font-size:13px;color:var(--gray);line-height:1.7">
                    <i class="bi bi-geo-alt-fill me-2" style="color:var(--yellow)"></i> {{ $trip->meeting_point }}
                </div>
                <a href="https://maps.google.com?q={{ urlencode($trip->meeting_point) }}" target="_blank"
                   style="font-size:12px;color:var(--blue);text-decoration:none;margin-top:8px;display:block">
                    <i class="bi bi-map me-1"></i> Lihat di Google Maps
                </a>
            </div>
            @endif

            <!-- Contact -->
            <div style="background:#fff;border-radius:16px;border:1px solid var(--border);padding:20px">
                <h6 style="font-size:14px;font-weight:700;margin-bottom:12px">Butuh Bantuan?</h6>
                <a href="https://wa.me/6281234567890" target="_blank"
                   style="display:flex;align-items:center;gap:10px;text-decoration:none;color:var(--dark);font-size:13px">
                    <div style="width:36px;height:36px;background:#D1FAE5;border-radius:8px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-whatsapp" style="color:#25D366;font-size:16px"></i>
                    </div>
                    <span>+62 812-3456-7890</span>
                </a>
            </div>

        </div>
    </div>

</div>

<!-- Related Trips -->
@if($relatedTrips->isNotEmpty())
<div style="margin-top:48px">
    <h3 style="font-size:20px;font-weight:800;margin-bottom:20px">Trip Serupa</h3>
    <div class="row g-3">
        @foreach($relatedTrips as $rt)
        <div class="col-md-4">
            <div class="trip-card" onclick="window.location='{{ route('trips.show', $rt) }}'">
                <div class="trip-card-img">
                    <img src="{{ $rt->thumbnail_url }}" alt="{{ $rt->title }}">
                    <span class="trip-card-badge badge-open-trip">Open Trip</span>
                    <button class="btn-wishlist" data-trip-id="{{ $rt->id }}">
                        <i class="bi bi-bookmark"></i>
                    </button>
                </div>
                <div class="trip-card-body">
                    <div class="trip-location"><i class="bi bi-geo-alt" style="font-size:10px"></i> {{ $rt->location }}</div>
                    <div class="trip-title">{{ $rt->title }}</div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="trip-price">{{ $rt->display_price }}<span class="per"> / orang</span></div>
                        <div class="trip-rating"><i class="bi bi-star-fill star-icon"></i> {{ number_format($rt->average_rating,1) }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

</div>

@push('styles')
<style>
.nav-link.active { color: var(--yellow-dark) !important; border-bottom-color: var(--yellow) !important; }
.nav-link { color: var(--gray) !important; }
</style>
@endpush
@endsection
