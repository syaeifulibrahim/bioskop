@extends('layouts.app')

@section('content')
<h2>Booking Film: {{ $film->title }}</h2>

<form method="POST" action="{{ route('booking.store') }}">
    @csrf

    <label>Jadwal</label>
    <select name="schedule_id" required>
        @foreach ($schedules as $schedule)
            <option value="{{ $schedule->id }}">
                {{ $schedule->show_time }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Kursi</label>
    <select name="seat_id" required>
        @foreach ($schedules->first()->seats as $seat)
            @if (! $seat->is_booked)
                <option value="{{ $seat->id }}">
                    {{ $seat->seat_number }}
                </option>
            @endif
        @endforeach
    </select>

    <br><br>

    <button type="submit">Lanjut Pembayaran</button>
</form>
@endsection
