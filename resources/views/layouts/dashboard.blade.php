@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-sm text-gray-500">Total Film</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalFilms ?? 0 }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-sm text-gray-500">Total Booking</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalBookings ?? 0 }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-sm text-gray-500">Total Pendapatan</h2>
        <p class="text-3xl font-bold mt-2">
            Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}
        </p>
    </div>

</div>
@endsection
