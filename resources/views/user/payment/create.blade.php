@extends('layouts.app')

@section('content')
    <h2>Pembayaran</h2>

    <p><strong>Film:</strong> {{ $booking->schedule->film->title }}</p>
    <p><strong>Jadwal:</strong> {{ $booking->schedule->show_time }}</p>
    <p><strong>Kursi:</strong> {{ $booking->seat->seat_number }}</p>

    <form method="POST" action="{{ route('payment.store') }}">
        @csrf

        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

        <label>Metode Pembayaran</label><br>
        <select name="payment_method" required>
            <option value="">-- Pilih Metode --</option>
            <option value="cash">Cash</option>
            <option value="transfer">Transfer</option>
        </select>


        <br><br>

        <label>Nominal</label><br>
        <input type="number" name="amount" required>

        <br><br>

        <button type="submit">Kirim Pembayaran</button>
    </form>
    @if ($booking->payment)
        <p style="color:red">
            Pembayaran untuk booking ini sudah dikirim.
        </p>
        <a href="{{ route('booking.history') }}">Lihat Riwayat Booking</a>
    @else
    @endif
@endsection