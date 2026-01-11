@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">History Booking</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left">Film</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $booking->film->title }}</td>
                <td class="px-4 py-3 text-center">{{ $booking->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3 text-center">{{ $booking->qty }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="px-3 py-1 rounded-full text-xs
                        {{ $booking->status === 'paid'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
