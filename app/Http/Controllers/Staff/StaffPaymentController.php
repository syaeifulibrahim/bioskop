<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('dashboard.payments.index', compact('payments'));
    }

    public function approve(Payment $payment)
    {
        abort_if(auth()->user()->role !== 'staff', 403);

        $payment->update(['status' => 'paid']);
        return back()->with('success', 'Pembayaran disetujui');
    }

    public function reject(Payment $payment)
    {
        $payment->update(['status' => 'rejected']);
        return back()->with('error', 'Pembayaran ditolak');
    }
}
