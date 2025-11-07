<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add hierarchy level to roles table
        Schema::table('roles', function (Blueprint $table) {
            $table->integer('hierarchy_level')->default(1)->after('slug');
            $table->text('description')->nullable()->after('hierarchy_level');
            $table->json('permissions')->nullable()->after('description');
        });

        // Insert/Update the proper role hierarchy
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'hierarchy_level' => 4,
                'description' => 'Manages all system accounts, permissions, and overall system configuration. Has access to all features and can override any action.',
                'permissions' => json_encode([
                    'manage_users', 'manage_roles', 'manage_offices', 'manage_students', 
                    'manage_supervisors', 'manage_coordinators', 'view_all_reports', 
                    'system_settings', 'override_actions'
                ])
            ],
            [
                'name' => 'Coordinator',
                'slug' => 'coordinator',
                'hierarchy_level' => 3,
                'description' => 'Assigns supervisors to specific offices or student groups and oversees their performance. Manages supervisor assignments and monitors overall OJT program.',
                'permissions' => json_encode([
                    'assign_supervisors', 'manage_assignments', 'view_supervisor_reports', 
                    'manage_student_placements', 'view_attendance_reports', 'generate_reports'
                ])
            ],
            [
                'name' => 'Supervisor',
                'slug' => 'supervisor',
                'hierarchy_level' => 2,
                'description' => 'Monitors student attendance, manages evaluations, and updates student reports under their supervision. Direct oversight of assigned students.',
                'permissions' => json_encode([
                    'monitor_attendance', 'manage_evaluations', 'update_student_reports', 
                    'approve_attendance', 'view_assigned_students', 'create_tasks'
                ])
            ],
            [
                'name' => 'OJT Student',
                'slug' => 'ojt_student',
                'hierarchy_level' => 1,
                'description' => 'Logs attendance and completes assigned tasks as part of their OJT activities. Can view their own records and submit required documents.',
                'permissions' => json_encode([
                    'log_attendance', 'view_own_records', 'submit_reports', 
                    'complete_tasks', 'view_evaluations'
                ])
            ]
        ];

        foreach ($roles as $roleData) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn(['hierarchy_level', 'description', 'permissions']);
        });
    }
};