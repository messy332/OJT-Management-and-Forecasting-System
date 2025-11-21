<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'hierarchy_level' => 5,
                'description' => 'Highest level access - Can do everything in the system',
                'permissions' => json_encode([
                    'manage_all_users',
                    'manage_all_roles',
                    'view_all_students',
                    'edit_all_students',
                    'manage_all_offices',
                    'manage_all_tasks',
                    'manage_all_evaluations',
                    'manage_all_attendance',
                    'edit_evaluation_part1',
                    'edit_evaluation_part2',
                    'view_system_statistics',
                    'override_any_data'
                ])
            ],
            [
                'name' => 'HTE Admin',
                'slug' => 'hte_admin',
                'hierarchy_level' => 4,
                'description' => 'Host Training Establishment Administrator - Manages their organization',
                'permissions' => json_encode([
                    'manage_hte_users',
                    'create_coordinators',
                    'view_hte_students',
                    'edit_hte_students',
                    'manage_hte_offices',
                    'manage_hte_tasks',
                    'manage_hte_evaluations',
                    'view_hte_attendance',
                    'edit_evaluation_part1',
                    'edit_evaluation_part2',
                    'view_hte_statistics'
                ])
            ],
            [
                'name' => 'Coordinator',
                'slug' => 'coordinator',
                'hierarchy_level' => 3,
                'description' => 'OJT Coordinator - Manages students and completes Part II of evaluations',
                'permissions' => json_encode([
                    'view_assigned_students',
                    'view_student_info',
                    'view_student_tasks',
                    'view_student_attendance',
                    'view_evaluation_part1',
                    'edit_evaluation_part2',
                    'view_student_reports'
                ])
            ],
            [
                'name' => 'Supervisor',
                'slug' => 'supervisor',
                'hierarchy_level' => 2,
                'description' => 'Training Supervisor - Evaluates students on-site',
                'permissions' => json_encode([
                    'view_assigned_students',
                    'edit_student_info',
                    'create_tasks',
                    'manage_tasks',
                    'mark_tasks_complete',
                    'manage_attendance',
                    'edit_evaluation_part1',
                    'view_evaluation_part2',
                    'complete_feedback_form'
                ])
            ],
            [
                'name' => 'OJT Student',
                'slug' => 'ojt_student',
                'hierarchy_level' => 1,
                'description' => 'Student undergoing internship',
                'permissions' => json_encode([
                    'view_own_info',
                    'edit_own_info',
                    'view_own_tasks',
                    'view_own_attendance',
                    'view_own_evaluations',
                    'submit_feedback'
                ])
            ]
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, [
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            );
        }

        $this->command->info('✅ Roles seeded successfully with hierarchy and permissions!');
    }
}
