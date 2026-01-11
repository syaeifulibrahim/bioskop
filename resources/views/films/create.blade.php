@extends('layouts.dashboard')

@section('content')
<div class="card">
    <h2>Tambah Film</h2>

    <form method="POST" action="{{ route('dashboard.films.store') }}">
        @csrf

        <div>
            <label>Judul Film</label><br>
            <input type="text" name="title" required>
        </div>

        <div>
            <label>Durasi (menit)</label><br>
            <input type="number" name="duration" required>
        </div>

        <br>
        <button type="submit">💾 Simpan</button>
        <a href="{{ route('dashboard.films.index') }}">⬅ Kembali</a>
    </form>
</div>
@endsection
