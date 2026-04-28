<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if they don't exist
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super_admin'],
            ['name' => 'Supervisor', 'slug' => 'supervisor'],
            ['name' => 'Coordinator', 'slug' => 'coordinator'],
            ['name' => 'OJT Student', 'slug' => 'ojt_student'],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['slug' => $roleData['slug']], $roleData);
        }

        // Get role IDs
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $studentRole = Role::where('slug', 'ojt_student')->first();

        // Create test users with proper roles
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin_1010'),
                'role_id' => $superAdminRole->id,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Supervisor',
                'email' => 'supervisor@gmail.com',
                'password' => Hash::make('supervisor_1010'),
                'role_id' => $supervisorRole->id,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Coordinator',
                'email' => 'coordinator@gmail.com',
                'password' => Hash::make('coordinator_1010'),
                'role_id' => $coordinatorRole->id,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'OJT Student',
                'email' => 'student@gmail.com',
                'password' => Hash::make('student_1010'),
                'role_id' => $studentRole->id,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']], 
                $userData
            );
        }

        // Create a personal_information record for the test student so login works
        $studentUser = User::where('email', 'student@gmail.com')->first();
        if ($studentUser) {
            \App\Models\PersonalInformation::firstOrCreate(
                ['email' => 'student@gmail.com'],
                [
                    'per_id'       => 9999,
                    'student_id'   => '2024-9999',
                    'fname'        => 'OJT',
                    'lname'        => 'Student',
                    'age'          => 21,
                    'date_of_birth'=> '2003-01-01',
                    'gender'       => 'Male',
                    'email'        => 'student@gmail.com',
                    'username'     => 'ojtstudent',
                    'password'     => '',
                ]
            );
        }

        $this->command->info('Roles and users created successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Super Admin: admin@gmail.com / admin_1010');
        $this->command->info('Supervisor: supervisor@gmail.com / supervisor_1010');
        $this->command->info('Coordinator: coordinator@gmail.com / coordinator_1010');
        $this->command->info('OJT Student: student@gmail.com / student_1010');
    }
}