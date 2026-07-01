<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tripnesia - Open Trip, Easy Go!')</title>
    <meta name="description" content="@yield('meta_description', 'Platform open trip terpercaya di Indonesia. Cari, pesan, dan nikmati perjalanan seru bersama traveler lain.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <style>
        :root {
            --yellow:     #1E73F2;
            --yellow-dark: #0B51B7;
            --yellow-light: #E6F0FD;
            --blue:       #3B82F6;
            --blue-dark:  #1D4ED8;
            --dark:       #111827;
            --gray:       #6B7280;
            --light-gray: #F9FAFB;
            --border:     #E5E7EB;
            --white:      #FFFFFF;
        }

        * { font-family: 'Inter', sans-serif; }

        body { background: #fff; color: var(--dark); }

        /* ===== NAVBAR ===== */
        .navbar-tripnesia {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .navbar-brand .brand-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: var(--yellow);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            letter-spacing: -0.3px;
        }

        .brand-tagline {
            font-size: 10px;
            color: var(--gray);
            font-weight: 400;
        }

        .nav-link-custom {
            color: var(--dark) !important;
            font-weight: 500;
            font-size: 14px;
            padding: 6px 14px !important;
            border-radius: 6px;
            transition: all 0.15s;
        }

        .nav-link-custom:hover { background: var(--light-gray); color: var(--dark) !important; }
        .nav-link-custom.active { color: var(--yellow) !important; }

        .search-navbar {
            background: var(--light-gray);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 7px 16px;
            width: 220px;
            font-size: 13px;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .search-navbar:hover { border-color: var(--yellow); background: #fff; }

        .btn-cart {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--border);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 17px;
            transition: all 0.15s;
        }

        .btn-cart:hover { background: var(--light-gray); }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--yellow);
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar-nav {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-name-nav {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
        }

        /* ===== BUTTONS ===== */
        .btn-yellow {
            background: var(--yellow);
            color: #fff;
            border: none;
            font-weight: 600;
            font-size: 14px;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.15s;
        }

        .btn-yellow:hover { background: var(--yellow-dark); color: #fff; transform: translateY(-1px); }

        .btn-outline-yellow {
            border: 1.5px solid var(--yellow);
            color: var(--yellow);
            background: transparent;
            font-weight: 600;
            font-size: 14px;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.15s;
        }

        .btn-outline-yellow:hover { background: var(--yellow); color: #fff; }

        /* ===== TRIP CARD ===== */
        .trip-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: all 0.2s;
            cursor: pointer;
        }

        .trip-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.1); border-color: transparent; }

        .trip-card-img {
            position: relative;
            height: 180px;
            overflow: hidden;
        }

        .trip-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .trip-card:hover .trip-card-img img { transform: scale(1.05); }

        .trip-card-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 3px 9px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-bestseller { background: var(--yellow); color: #fff; }
        .badge-open-trip  { background: #3B82F6; color: #fff; }
        .badge-promo      { background: #10B981; color: #fff; }

        .btn-wishlist {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.9);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: var(--gray);
            transition: all 0.15s;
        }

        .btn-wishlist:hover, .btn-wishlist.active { color: #EF4444; }

        .trip-card-body {
            padding: 14px;
        }

        .trip-location {
            font-size: 11px;
            color: var(--gray);
            font-weight: 500;
            margin-bottom: 4px;
        }

        .trip-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .trip-dates {
            font-size: 11px;
            color: var(--gray);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .trip-price {
            font-size: 15px;
            font-weight: 800;
            color: var(--dark);
        }

        .trip-price .per { font-size: 11px; font-weight: 400; color: var(--gray); }

        .trip-rating {
            font-size: 12px;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .star-icon { color: var(--yellow); font-size: 12px; }

        /* ===== FEATURES BAR ===== */
        .features-bar {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 32px;
            margin-top: -28px;
            position: relative;
            z-index: 10;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-icon-wrap {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-icon-wrap.green  { background: #D1FAE5; color: #059669; }
        .feature-icon-wrap.orange { background: #FEF3C7; color: #D97706; }
        .feature-icon-wrap.pink   { background: #FCE7F3; color: #DB2777; }
        .feature-icon-wrap.purple { background: #EDE9FE; color: #7C3AED; }
        .feature-icon-wrap.blue   { background: #DBEAFE; color: #2563EB; }

        .feature-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--dark);
        }

        .feature-desc {
            font-size: 11px;
            color: var(--gray);
            margin-top: 1px;
        }

        /* ===== SECTION TITLE ===== */
        .section-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title .sparkle { color: var(--yellow); }

        .see-all {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .see-all:hover { color: var(--yellow); }

        /* ===== STATS SECTION ===== */
        .stats-bar {
            background: var(--light-gray);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .stat-item {
            text-align: center;
            padding: 24px 0;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-label {
            font-size: 12px;
            color: var(--gray);
            margin-top: 2px;
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--dark);
            color: #9CA3AF;
            padding: 48px 0 24px;
        }

        footer .footer-brand-name { color: #fff; font-size: 20px; font-weight: 700; }
        footer .footer-desc { font-size: 13px; line-height: 1.7; margin-top: 10px; }
        footer h6 { color: #fff; font-size: 13px; font-weight: 700; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.5px; }
        footer a { color: #9CA3AF; text-decoration: none; font-size: 13px; display: block; margin-bottom: 8px; transition: color 0.15s; }
        footer a:hover { color: var(--yellow); }
        footer .footer-bottom { border-top: 1px solid #374151; margin-top: 32px; padding-top: 20px; font-size: 12px; }

        /* ===== SEARCH FORM (Hero) ===== */
        .search-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        .search-card .nav-pills .nav-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--gray);
            border-radius: 8px;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .search-card .nav-pills .nav-link.active {
            background: var(--yellow-light);
            color: var(--yellow-dark);
        }

        .search-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .search-input {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            width: 100%;
            color: var(--dark);
            transition: border-color 0.15s;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--yellow);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .search-input::placeholder { color: #9CA3AF; }

        .search-select {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            width: 100%;
            color: var(--dark);
            background: #fff;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        .search-select:focus {
            outline: none;
            border-color: var(--yellow);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .btn-search-hero {
            background: var(--yellow);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.15s;
        }

        .btn-search-hero:hover { background: var(--yellow-dark); transform: translateY(-1px); }

        /* ===== DESTINATIONS ===== */
        .destination-card {
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            aspect-ratio: 1;
        }

        .destination-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .destination-card:hover img { transform: scale(1.08); }

        .destination-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            padding: 16px 12px 10px;
            color: #fff;
        }

        .destination-name { font-size: 14px; font-weight: 700; }
        .destination-count { font-size: 11px; opacity: 0.8; }

        /* ===== ALERTS ===== */
        .alert-custom {
            border: none;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
        }

        .alert-success-custom { background: #D1FAE5; color: #065F46; }
        .alert-error-custom   { background: #FEE2E2; color: #991B1B; }

        /* ===== MISC ===== */
        .divider { height: 1px; background: var(--border); margin: 32px 0; }

        .badge-tag {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: var(--yellow-light);
            color: var(--yellow-dark);
        }

        .section-spacing { padding: 56px 0; }

        @media (max-width: 768px) {
            .search-card { margin-top: 24px; }
            .features-bar { margin-top: 0; }
            .hero-section { min-height: 420px !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-tripnesia">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="brand-logo text-decoration-none">
                <img src="{{ asset('images/logo-tripnesia.svg') }}" alt="Tripnesia Logo" style="height: 72px; width: auto;">
            </a>

            <!-- Nav Links -->
            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="{{ route('home') }}" class="nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('destinations.index') }}" class="nav-link-custom {{ request()->routeIs('destinations*') ? 'active' : '' }}">Destinasi</a>
                <a href="{{ route('trips.index') }}" class="nav-link-custom {{ request()->routeIs('trips.index') ? 'active' : '' }}">Open Trip</a>
                <a href="{{ route('about') }}" class="nav-link-custom {{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
                <a href="{{ route('blog.index') }}" class="nav-link-custom {{ request()->routeIs('blog*') ? 'active' : '' }}">Blog</a>
            </div>

            <!-- Right actions -->
            <div class="d-flex align-items-center gap-3">
                <!-- Search -->
                <div class="search-navbar d-none d-md-flex" onclick="document.getElementById('searchModal').style.display='flex'" style="cursor:pointer">
                    <i class="bi bi-search" style="color:var(--gray);font-size:13px"></i>
                    <span style="font-size:13px;color:#9CA3AF">Cari destinasi atau trip...</span>
                </div>

                @auth
                    <!-- Notifications -->
                    <div class="dropdown">
                        <button class="btn-cart" data-bs-toggle="dropdown">
                            <i class="bi bi-bell" style="font-size:15px;color:var(--dark)"></i>
                            @if(auth()->user()->unreadNotificationsCount() > 0)
                                <span class="cart-badge">{{ auth()->user()->unreadNotificationsCount() }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-0" style="width:320px;border-radius:12px;border:1px solid var(--border);box-shadow:0 8px 30px rgba(0,0,0,0.1)">
                            <div class="p-3 border-bottom">
                                <strong style="font-size:14px">Notifikasi</strong>
                            </div>
                            <div style="max-height:300px;overflow-y:auto">
                                @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notif)
                                    <a href="{{ $notif->action_url ?? '#' }}" class="d-flex gap-3 p-3 text-decoration-none {{ $notif->is_read ? '' : 'bg-yellow-50' }}" style="border-bottom:1px solid var(--border);{{ !$notif->is_read ? 'background:#FFFBEB' : '' }}">
                                        <div style="width:36px;height:36px;border-radius:50%;background:{{ $notif->type === 'success' ? '#D1FAE5' : '#DBEAFE' }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                            <i class="bi {{ $notif->type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-info-circle-fill text-primary' }}" style="font-size:14px"></i>
                                        </div>
                                        <div>
                                            <div style="font-size:13px;font-weight:600;color:var(--dark)">{{ $notif->title }}</div>
                                            <div style="font-size:12px;color:var(--gray)">{{ Str::limit($notif->message, 60) }}</div>
                                            <div style="font-size:11px;color:#9CA3AF;margin-top:2px">{{ $notif->created_at->diffForHumans() }}</div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-4 text-center" style="color:var(--gray);font-size:13px">Tidak ada notifikasi</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="d-flex align-items-center gap-2 btn p-0 border-0 bg-transparent" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatar_url }}" alt="" class="user-avatar-nav">
                            <span class="user-name-nav d-none d-md-block">Hai, {{ Str::words(auth()->user()->name, 1, '') }}</span>
                            <i class="bi bi-chevron-down" style="font-size:11px;color:var(--gray)"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="border-radius:12px;border:1px solid var(--border);box-shadow:0 8px 30px rgba(0,0,0,0.1);min-width:200px;padding:8px">
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item rounded" href="{{ route('admin.dashboard') }}" style="font-size:13px;padding:8px 12px"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                            @elseif(auth()->user()->isTourLeader())
                                <li><a class="dropdown-item rounded" href="{{ route('tourleader.dashboard') }}" style="font-size:13px;padding:8px 12px"><i class="bi bi-briefcase me-2"></i>Leader Panel</a></li>
                            @else
                                <li><a class="dropdown-item rounded" href="{{ route('customer.dashboard') }}" style="font-size:13px;padding:8px 12px"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item rounded" href="{{ route('customer.bookings.index') }}" style="font-size:13px;padding:8px 12px"><i class="bi bi-bag me-2"></i>My Booking</a></li>
                                <li><a class="dropdown-item rounded" href="{{ route('customer.wishlist.index') }}" style="font-size:13px;padding:8px 12px"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                                <li><a class="dropdown-item rounded" href="{{ route('customer.profile.edit') }}" style="font-size:13px;padding:8px 12px"><i class="bi bi-person me-2"></i>Profil</a></li>
                            @endif
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item rounded text-danger" style="font-size:13px;padding:8px 12px"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-outline-yellow" style="padding:7px 16px;font-size:13px">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-yellow" style="padding:7px 16px;font-size:13px">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-success-custom alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

@if(session('error'))
<div class="container mt-3">
    <div class="alert alert-error-custom alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
@endif

<!-- Main Content -->
@yield('content')

<!-- FOOTER -->
<footer id="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('images/logo-tripnesia.svg') }}" alt="Tripnesia Logo" style="height: 50px; width: auto; filter: brightness(0) invert(1);">
                </div>
                <p class="footer-desc">Platform open trip terpercaya di Indonesia. Temukan perjalanan impianmu dan bergabung bersama ribuan traveler seru.</p>
                <div class="d-flex gap-2 mt-4">
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#374151;border-radius:8px;color:#fff;font-size:16px"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#374151;border-radius:8px;color:#fff;font-size:16px"><i class="bi bi-facebook"></i></a>
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#374151;border-radius:8px;color:#fff;font-size:16px"><i class="bi bi-tiktok"></i></a>
                    <a href="#" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#374151;border-radius:8px;color:#fff;font-size:16px"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6>Destinasi</h6>
                <a href="{{ route('destinations.show', 'Bali') }}">Bali</a>
                <a href="{{ route('destinations.show', 'Lombok') }}">Lombok</a>
                <a href="{{ route('destinations.show', 'Labuan Bajo') }}">Labuan Bajo</a>
                <a href="{{ route('destinations.show', 'Bromo') }}">Bromo</a>
                <a href="{{ route('destinations.show', 'Raja Ampat') }}">Raja Ampat</a>
            </div>
            <div class="col-md-2">
                <h6>Layanan</h6>
                <a href="#">Open Trip</a>
                <a href="#">Private Trip</a>
                <a href="#">Corporate Trip</a>
                <a href="#">Honeymoon Trip</a>
            </div>
            <div class="col-md-2">
                <h6>Informasi</h6>
                <a href="{{ route('about') }}">Tentang Kami</a>
                <a href="{{ route('blog.index') }}">Blog</a>
                <a href="#">FAQ</a>
                <a href="#">Syarat & Ketentuan</a>
                <a href="#">Kebijakan Privasi</a>
            </div>
            <div class="col-md-2">
                <h6>Kontak</h6>
                <a href="https://wa.me/6281234567890"><i class="bi bi-whatsapp me-1"></i>+62 812-3456-7890</a>
                <a href="mailto:hello@tripnesia.id"><i class="bi bi-envelope me-1"></i>hello@tripnesia.id</a>
                <a href="#"><i class="bi bi-geo-alt me-1"></i>Jakarta, Indonesia</a>
            </div>
        </div>
        <div class="footer-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>© 2024 Tripnesia. All rights reserved.</span>
            <div class="d-flex gap-2 align-items-center">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/200px-Visa_Inc._logo.svg.png" alt="Visa" style="height:16px;opacity:0.5">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/200px-Mastercard-logo.svg.png" alt="Mastercard" style="height:16px;opacity:0.5">
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // CSRF for AJAX
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Wishlist toggle
    document.querySelectorAll('.btn-wishlist').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            @auth
            const tripId = this.dataset.tripId;
            try {
                const res  = await fetch(`/customer/wishlist/${tripId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                const icon = this.querySelector('i');
                icon.className = data.wishlisted ? 'bi bi-heart-fill' : 'bi bi-bookmark';
                this.classList.toggle('active', data.wishlisted);
            } catch(e) {}
            @else
            window.location.href = '{{ route("login") }}';
            @endauth
        });
    });
</script>

@stack('scripts')
</body>
</html>
