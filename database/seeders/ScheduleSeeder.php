<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use App\Models\Seat;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedule = Schedule::create([
            'film_id' => 1,
            'show_time' => now()->addDay(),
            'show_date' => now()->addDay()->toDateString(),
        ]);

        foreach (range('A', 'E') as $row) {
            for ($i = 1; $i <= 5; $i++) {
                Seat::create([
                    'schedule_id' => $schedule->id,
                    'seat_number' => $row.$i,
                    'is_booked' => false,
                ]);
            }
        }
    }
}
