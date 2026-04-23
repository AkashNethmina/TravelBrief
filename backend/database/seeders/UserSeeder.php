<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@travelbrief.com',
            'password' => 'Admin@123', // auto hashed
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        // Normal User
        User::create([
            'name' => 'User',
            'email' => 'user@travelbrief.com',
            'password' => 'User@123', // auto hashed
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);
    }
}