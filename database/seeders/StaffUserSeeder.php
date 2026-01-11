<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class StaffUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['role' => 'staff'],
            [
                'name' => 'Staff Bioskop',
                'email' => Crypt::encryptString('staff@bioskop.com'),
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ]
        );
    }
}
