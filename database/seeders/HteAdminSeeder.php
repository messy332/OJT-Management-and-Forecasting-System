<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class HteAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Get HTE Admin role
        $hteAdminRole = Role::where('slug', 'hte_admin')->first();
        
        if (!$hteAdminRole) {
            $this->command->error('HTE Admin role not found. Please run RolesTableSeeder first.');
            return;
        }

        // Create HTE Admin user if not exists
        $hteAdmin = User::where('email', 'startect@gmail.com')->first();
        
        if (!$hteAdmin) {
            User::create([
                'name' => 'Startech',
                'email' => 'startect@gmail.com',
                'password' => Hash::make('startect_1010'),
                'role_id' => $hteAdminRole->id,
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('HTE Admin user created successfully!');
            $this->command->info('Email: startect@gmail.com');
            $this->command->info('Password: startect_1010');
        } else {
            $this->command->info('HTE Admin user already exists.');
        }
    }
}
