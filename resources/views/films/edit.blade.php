@extends('layouts.dashboard')

@section('content')
<div class="card">
    <h2>Edit Film</h2>

    <form method="POST" action="{{ route('dashboard.films.update', $film) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Judul Film</label><br>
            <input type="text" name="title" value="{{ $film->title }}" required>
        </div>

        <div>
            <label>Durasi (menit)</label><br>
            <input type="number" name="duration" value="{{ $film->duration }}" required>
        </div>

        <br>
        <button type="submit">💾 Update</button>
        <a href="{{ route('dashboard.films.index') }}">⬅ Kembali</a>
    </form>
</div>
@endsection
