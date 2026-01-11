<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['role' => 'admin'],
            [
                'name' => 'Admin Bioskop',
                'email' => Crypt::encryptString('admin@bioskop.com'),
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
