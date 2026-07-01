<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Tripnesia')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --yellow: #1E73F2;
            --yellow-dark: #0B51B7;
            --dark: #111827;
            --sidebar-bg: #111827;
            --sidebar-text: #9CA3AF;
            --sidebar-hover: rgba(255,255,255,0.06);
            --sidebar-active: rgba(245,158,11,0.15);
            --border: #E5E7EB;
            --light-gray: #F9FAFB;
            --white: #FFFFFF;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: var(--light-gray); margin: 0; }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-brand .icon {
            width: 32px;
            height: 32px;
            background: var(--yellow);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            flex-shrink: 0;
        }

        .sidebar-brand .name { font-size: 16px; font-weight: 700; color: #fff; }
        .sidebar-brand .sub  { font-size: 10px; color: var(--sidebar-text); }

        .sidebar-section {
            padding: 12px 12px 0;
        }

        .sidebar-section-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(156,163,175,0.5);
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            color: var(--sidebar-text);
            transition: all 0.15s;
            margin-bottom: 2px;
        }

        .sidebar-link:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar-link.active { background: var(--sidebar-active); color: var(--yellow); }
        .sidebar-link i { font-size: 16px; width: 20px; flex-shrink: 0; }

        /* Main */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title { font-size: 16px; font-weight: 700; color: var(--dark); }

        .admin-content { padding: 24px; }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 20px;
        }

        .stat-card .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .stat-card .stat-value { font-size: 24px; font-weight: 800; color: var(--dark); }
        .stat-card .stat-label { font-size: 12px; color: #6B7280; margin-top: 2px; }
        .stat-card .stat-change { font-size: 11px; margin-top: 8px; }

        /* Table */
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #6B7280; padding: 10px 14px; background: var(--light-gray); border-bottom: 1px solid var(--border); }
        .admin-table td { font-size: 13px; padding: 12px 14px; border-bottom: 1px solid #F3F4F6; vertical-align: middle; }
        .admin-table tr:hover td { background: #FAFAFA; }

        .btn-sm-admin { font-size: 12px; padding: 5px 12px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary-admin { background: var(--yellow); color: #fff; }
        .btn-secondary-admin { background: var(--light-gray); color: var(--dark); border: 1px solid var(--border); }
        .btn-danger-admin { background: #FEE2E2; color: #DC2626; }

        .card-admin {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--border);
        }

        .card-admin-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-admin-header h6 { font-size: 14px; font-weight: 700; margin: 0; }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center">
            <img src="{{ asset('images/logo-tripnesia.svg') }}" alt="Tripnesia Logo" style="height: 60px; width: auto; filter: brightness(0) invert(1);">
        </a>
        <div class="ms-2">
            <span style="font-size: 10px; font-weight: 700; color: #9CA3AF; letter-spacing: 0.5px; text-transform: uppercase;">Admin Panel</span>
        </div>
    </div>

    <div class="sidebar-section" style="flex:1;padding-bottom:16px">
        <div style="margin-bottom:8px">
            <div class="sidebar-section-label">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </div>
        <div style="margin-bottom:8px">
            <div class="sidebar-section-label">Manajemen</div>
            <a href="{{ route('admin.trips.index') }}" class="sidebar-link {{ request()->routeIs('admin.trips*') ? 'active' : '' }}">
                <i class="bi bi-map"></i> Trip
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
                <i class="bi bi-bag"></i> Booking
            </a>
            <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i> Pembayaran
            </a>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
            </a>
        </div>
        <div style="margin-bottom:8px">
            <div class="sidebar-section-label">Konten</div>
            <a href="{{ route('admin.promos.index') }}" class="sidebar-link {{ request()->routeIs('admin.promos*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i> Promo
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
                <i class="bi bi-star"></i> Review
            </a>
        </div>
        <div>
            <div class="sidebar-section-label">Laporan</div>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i> Laporan
            </a>
        </div>
    </div>

    <!-- User Info Bottom -->
    <div style="padding:16px;border-top:1px solid rgba(255,255,255,0.08)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
            <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0">
            <div>
                <div style="font-size:12px;font-weight:600;color:#fff">{{ Str::words(auth()->user()->name,2,'') }}</div>
                <div style="font-size:10px;color:var(--sidebar-text)">Administrator</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="sidebar-link w-100" style="background:none;border:none;text-align:left;cursor:pointer;color:#EF4444;padding:8px 10px">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- MAIN -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            @if(View::hasSection('breadcrumb'))
            <div style="font-size:12px;color:#9CA3AF;margin-top:2px">@yield('breadcrumb')</div>
            @endif
        </div>
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('home') }}" target="_blank" style="font-size:13px;color:#6B7280;text-decoration:none;display:flex;align-items:center;gap:6px">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Website
            </a>
            <img src="{{ auth()->user()->avatar_url }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover">
        </div>
    </div>

    @if(session('success'))
    <div style="margin:16px 24px 0;background:#D1FAE5;border-radius:10px;padding:12px 16px;font-size:13px;color:#065F46;display:flex;align-items:center;gap:8px">
        <i class="bi bi-check-circle-fill"></i>{{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="margin:16px 24px 0;background:#FEE2E2;border-radius:10px;padding:12px 16px;font-size:13px;color:#991B1B;display:flex;align-items:center;gap:8px">
        <i class="bi bi-exclamation-circle-fill"></i>{{ session('error') }}
    </div>
    @endif

    <div class="admin-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
