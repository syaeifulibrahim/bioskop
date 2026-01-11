<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class SeatSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = Schedule::all();

        foreach ($schedules as $schedule) {
            foreach (range('A', 'E') as $row) {
                for ($number = 1; $number <= 10; $number++) {
                    Seat::create([
                        'schedule_id' => $schedule->id,
                        'seat_number' => $row . $number,
                        'is_booked' => false,
                    ]);
                }
            }
        }
    }
}
