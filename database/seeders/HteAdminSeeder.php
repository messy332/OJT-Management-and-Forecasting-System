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
        $hteAdmin = User::where('email', 'hte@admin.com')->first();
        
        if (!$hteAdmin) {
            User::create([
                'name' => 'HTE Admin',
                'email' => 'hte@admin.com',
                'password' => Hash::make('password'),
                'role_id' => $hteAdminRole->id,
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('HTE Admin user created successfully!');
            $this->command->info('Email: hte@admin.com');
            $this->command->info('Password: password');
        } else {
            $this->command->info('HTE Admin user already exists.');
        }
    }
}
