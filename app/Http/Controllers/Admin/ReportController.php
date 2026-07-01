<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Trip;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));

        $totalBookings = Booking::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalRevenue  = Payment::where('status', 'paid')->whereBetween('paid_at', [$startDate, $endDate])->sum('amount');
        $newCustomers  = User::where('role', 'customer')->whereBetween('created_at', [$startDate, $endDate])->count();
        $topTrips      = Trip::withCount(['bookings' => fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])])
            ->orderByDesc('bookings_count')->take(5)->get();

        return view('admin.reports.index', compact(
            'totalBookings', 'totalRevenue', 'newCustomers', 'topTrips', 'startDate', 'endDate'
        ));
    }

    public function bookingsPdf(Request $request)
    {
        $bookings = Booking::with(['user', 'trip', 'departure'])
            ->whereBetween('created_at', [$request->start_date ?? now()->startOfMonth(), $request->end_date ?? now()])
            ->get();
        $pdf = Pdf::loadView('admin.reports.bookings-pdf', compact('bookings'));
        return $pdf->download('laporan-booking-' . date('Y-m-d') . '.pdf');
    }

    public function bookingsExcel(Request $request)
    {
        return Excel::download(new \App\Exports\BookingsExport($request->all()), 'laporan-booking-' . date('Y-m-d') . '.xlsx');
    }

    public function revenuePdf(Request $request)
    {
        $payments = Payment::with(['booking.user', 'booking.trip'])
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$request->start_date ?? now()->startOfMonth(), $request->end_date ?? now()])
            ->get();
        $pdf = Pdf::loadView('admin.reports.revenue-pdf', compact('payments'));
        return $pdf->download('laporan-revenue-' . date('Y-m-d') . '.pdf');
    }

    public function revenueExcel(Request $request)
    {
        return Excel::download(new \App\Exports\RevenueExport($request->all()), 'laporan-revenue-' . date('Y-m-d') . '.xlsx');
    }
}
