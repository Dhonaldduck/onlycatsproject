<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@onlycats.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Clinic User
        User::create([
            'name' => 'Clinic User',
            'email' => 'clinic@onlycats.com',
            'password' => Hash::make('password'),
            'role' => 'clinic',
        ]);

        // Volunteer / Adopter
        User::create([
            'name' => 'Volunteer User',
            'email' => 'user@onlycats.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
