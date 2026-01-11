<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Seat;

class BookingController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'schedule_id' => 'required|exists:schedules,id',
        'seat_id'     => 'required|exists:seats,id',
    ]);

    $seat = Seat::findOrFail($request->seat_id);

    if ($seat->is_booked) {
        return back()->withErrors('Kursi sudah dibooking');
    }

    $booking = Booking::create([
        'user_id'     => auth()->id(),
        'schedule_id' => $request->schedule_id,
        'seat_id'     => $seat->id,
        'status'      => 'pending',
    ]);

    $seat->update(['is_booked' => true]);

    return redirect()->route('payment.create', $booking);
}
    public function index()
    {
        $bookings = Booking::with(['schedule.film', 'seat', 'payment'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.bookings.history', compact('bookings'));
    }
    public function history()
    {
        $bookings = Booking::with(['film', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.bookings.history', compact('bookings'));
    }
}
