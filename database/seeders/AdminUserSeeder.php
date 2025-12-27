<?php
// database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Creates the specific Admin user
        User::firstOrCreate(
            ['email' => 'farhanmuhammadbashir@gmail.com'],
            [
                'name' => 'Farhan Bashir',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'approved' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}