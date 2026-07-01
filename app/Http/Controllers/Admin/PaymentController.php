<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.user', 'booking.trip']);
        if ($request->filled('status')) $query->where('status', $request->status);
        $payments = $query->latest()->paginate(20);
        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Payment $payment)
    {
        $payment->update(['status' => 'paid', 'paid_at' => now()]);
        $payment->booking->update(['status' => 'paid']);
        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function refund(Payment $payment)
    {
        $payment->update(['status' => 'refunded']);
        $payment->booking->update(['status' => 'refunded']);
        return back()->with('success', 'Refund berhasil diproses.');
    }
}
