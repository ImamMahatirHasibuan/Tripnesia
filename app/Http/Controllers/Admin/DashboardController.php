<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::where('role', 'customer')->count(),
            'total_bookings' => Booking::count(),
            'total_trips'    => Trip::active()->count(),
            'total_revenue'  => Payment::where('status', 'paid')->sum('amount'),
        ];

        $recentBookings = Booking::with(['user', 'trip'])->latest()->take(10)->get();

        $monthlyRevenue = Payment::where('status', 'paid')
            ->selectRaw('MONTH(paid_at) as month, YEAR(paid_at) as year, SUM(amount) as total')
            ->whereYear('paid_at', date('Y'))
            ->groupByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->orderByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->get();

        $topTrips = Trip::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'monthlyRevenue', 'topTrips'));
    }
}
