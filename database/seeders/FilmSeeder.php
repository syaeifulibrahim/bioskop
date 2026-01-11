<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        Film::insert([
            [
                'title' => 'Avengers: Endgame',
                'description' => 'Pertempuran terakhir Avengers.',
                'duration' => 181,
                
            ],
            [
                'title' => 'Interstellar',
                'description' => 'Petualangan luar angkasa dan waktu.',
                'duration' => 169,
                
            ],
            [
                'title' => 'Dune Part Two',
                'description' => 'Perang Arrakis dimulai.',
                'duration' => 166,
                
            ],
        ]);
    }
}