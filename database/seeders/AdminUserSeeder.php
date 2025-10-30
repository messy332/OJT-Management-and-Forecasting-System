<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create or update Super Admin user
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin_1010'),
                'role_id' => 1, // Super Admin role
                'email_verified_at' => now(),
            ]
        );

        // Create or update Supervisor user
        User::updateOrCreate(
            ['email' => 'supervisor@gmail.com'],
            [
                'name' => 'Supervisor',
                'password' => Hash::make('supervisor_1010'),
                'role_id' => 2, // Supervisor role
                'email_verified_at' => now(),
            ]
        );

        // Create or update Coordinator user
        User::updateOrCreate(
            ['email' => 'coordinator@gmail.com'],
            [
                'name' => 'Coordinator',
                'password' => Hash::make('coordinator_1010'),
                'role_id' => 3, // Coordinator role
                'email_verified_at' => now(),
            ]
        );
    }
}
