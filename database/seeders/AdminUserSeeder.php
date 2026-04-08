<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $hteAdminRole = Role::where('slug', 'hte_admin')->first();
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $studentRole = Role::where('slug', 'ojt_student')->first();

        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin_1010'),
                'role_id' => $superAdminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $this->command->info('Created Super Admin user: admin@gmail.com / admin_1010');

        $coordinator = User::updateOrCreate(
            ['email' => 'coordinator@gmail.com'],
            [
                'name' => 'Test Coordinator',
                'password' => Hash::make('coordinator_1010'),
                'role_id' => $coordinatorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $this->command->info('Created Coordinator user: coordinator@gmail.com / coordinator_1010');

        $hteAdmin = User::updateOrCreate(
            ['email' => 'hte@gmail.com'],
            [
                'name' => 'Test HTE',
                'password' => Hash::make('hte_1010'),
                'role_id' => $hteAdminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'coordinator_id' => $coordinator->id,
            ]
        );
        $this->command->info('Created HTE Admin user: hte@gmail.com / hte_1010');

        User::updateOrCreate(
            ['email' => 'supervisor@gmail.com'],
            [
                'name' => 'Test Supervisor',
                'password' => Hash::make('supervisor_1010'),
                'role_id' => $supervisorRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'created_by_hte_admin_id' => $hteAdmin->id,
            ]
        );
        $this->command->info('Created Supervisor user: supervisor@gmail.com / supervisor_1010');

        User::updateOrCreate(
            ['email' => 'student@gmail.com'],
            [
                'name' => 'Test Student',
                'password' => Hash::make('student_1010'),
                'role_id' => $studentRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
                'must_change_password' => false,
                'is_default_password' => false,
            ]
        );
        $this->command->info('Created OJT Student user: student@gmail.com / student_1010');

        $this->command->info('');
        $this->command->info('=== TEST USERS CREATED ===');
        $this->command->info('Super Admin: admin@gmail.com / admin_1010');
        $this->command->info('Coordinator: coordinator@gmail.com / coordinator_1010');
        $this->command->info('HTE Admin: hte@gmail.com / hte_1010');
        $this->command->info('Supervisor: supervisor@gmail.com / supervisor_1010');
        $this->command->info('OJT Student: student@gmail.com / student_1010');
    }
}
