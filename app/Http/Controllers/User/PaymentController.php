<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create(Booking $booking)
{
    abort_if($booking->user_id !== auth()->id(), 403);

    if ($booking->payment) {
        return redirect('/')
            ->withErrors('Booking ini sudah memiliki pembayaran');
    }

    return view('user.payment.create', compact('booking'));
}
    public function store(Request $request)
{
    $request->validate([
        'booking_id' => 'required',
        'payment_method' => 'required|in:cash,transfer',
        'amount' => 'required|integer|min:1000'
    ]);

    $booking = Booking::with('payment')->findOrFail($request->booking_id);

    if ($booking->payment) {
        return back()->withErrors('Pembayaran untuk booking ini sudah ada');
    }

    Payment::create([
    'booking_id' => $booking->id,
    'payment_method' => $request->payment_method,
    'amount' => $booking->total_price, // JANGAN dari request
    'status' => 'pending'
]);

    return redirect('/')
        ->with('success', 'Pembayaran dikirim, menunggu verifikasi');
}
}