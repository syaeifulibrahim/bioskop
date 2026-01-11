<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['role' => 'user'],
            [
                'name' => 'User Bioskop',
                'email' => Crypt::encryptString('user@bioskop.com'),
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
    }
}
