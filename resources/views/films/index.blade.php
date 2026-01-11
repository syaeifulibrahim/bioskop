@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Film</h1>

<div class="grid grid-cols-4 gap-4">
    @foreach($films as $film)
        <div class="border p-3 rounded">
            <h2 class="font-semibold">{{ $film->title }}</h2>
            <p>{{ $film->duration }} menit</p>

            @auth
                <a href="{{ route('booking.create', $film->id) }}"
                   class="text-indigo-600">
                    Pesan
                </a>
            @endauth
        </div>
    @endforeach
</div>
@endsection
