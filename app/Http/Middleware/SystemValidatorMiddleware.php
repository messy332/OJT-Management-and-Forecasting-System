<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SystemValidatorMiddleware
{
    /**
     * Handle an incoming request and validate system integrity
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only run validation for admin users and cache results for 1 hour
        if (auth()->check() && auth()->user()->isSuperAdmin()) {
            $cacheKey = 'system_validation_' . date('Y-m-d-H');
            
            if (!Cache::has($cacheKey)) {
                $this->validateSystemIntegrity();
                Cache::put($cacheKey, true, 3600); // Cache for 1 hour
            }
        }

        return $next($request);
    }

    private function validateSystemIntegrity()
    {
        try {
            $this->ensureRequiredTables();
            $this->ensureRequiredRoles();
            $this->ensureRequiredColumns();
        } catch (\Exception $e) {
            Log::error('System validation failed: ' . $e->getMessage());
        }
    }

    private function ensureRequiredTables()
    {
        $requiredTables = [
            'users' => $this->getUsersTableStructure(),
            'roles' => $this->getRolesTableStructure(),
            'daily_time_records' => $this->getDTRTableStructure(),
            'offices' => $this->getOfficesTableStructure()
        ];

        foreach ($requiredTables as $tableName => $structure) {
            if (!Schema::hasTable($tableName)) {
                $this->createTable($tableName, $structure);
            }
        }
    }

    private function ensureRequiredRoles()
    {
        if (!Schema::hasTable('roles')) {
            return;
        }

        $requiredRoles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
                'hierarchy_level' => 4,
                'description' => 'Manages all system accounts, permissions, and overall system configuration.',
                'permissions' => json_encode(['manage_users', 'manage_roles', 'manage_offices', 'system_settings'])
            ],
            [
                'name' => 'Coordinator',
                'slug' => 'coordinator',
                'hierarchy_level' => 3,
                'description' => 'Assigns supervisors to specific offices and oversees their performance.',
                'permissions' => json_encode(['assign_supervisors', 'manage_assignments', 'view_reports'])
            ],
            [
                'name' => 'Supervisor',
                'slug' => 'supervisor',
                'hierarchy_level' => 2,
                'description' => 'Monitors student attendance, manages evaluations, and updates student reports.',
                'permissions' => json_encode(['monitor_attendance', 'manage_evaluations', 'approve_attendance'])
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'hierarchy_level' => 1,
                'description' => 'Logs attendance and completes assigned tasks as part of OJT activities.',
                'permissions' => json_encode(['log_attendance', 'view_own_records', 'submit_reports'])
            ]
        ];

        foreach ($requiredRoles as $roleData) {
            $exists = DB::table('roles')->where('slug', $roleData['slug'])->exists();
            if (!$exists) {
                DB::table('roles')->insert(array_merge($roleData, [
                    'created_at' => now(),
                    'updated_at' => now()
                ]));
            }
        }
    }

    private function ensureRequiredColumns()
    {
        // Ensure users table has role_id and is_active columns
        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'role_id')) {
                Schema::table('users', function ($table) {
                    $table->unsignedBigInteger('role_id')->nullable()->after('password');
                });
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                Schema::table('users', function ($table) {
                    $table->boolean('is_active')->default(true)->after('role_id');
                });
            }
        }

        // Ensure roles table has hierarchy columns
        if (Schema::hasTable('roles')) {
            if (!Schema::hasColumn('roles', 'hierarchy_level')) {
                Schema::table('roles', function ($table) {
                    $table->integer('hierarchy_level')->default(1)->after('slug');
                    $table->text('description')->nullable()->after('hierarchy_level');
                    $table->json('permissions')->nullable()->after('description');
                });
            }
        }
    }

    private function createTable($tableName, $structure)
    {
        try {
            Schema::create($tableName, $structure);
            Log::info("Auto-created missing table: {$tableName}");
        } catch (\Exception $e) {
            Log::error("Failed to create table {$tableName}: " . $e->getMessage());
        }
    }

    private function getUsersTableStructure()
    {
        return function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        };
    }

    private function getRolesTableStructure()
    {
        return function ($table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('hierarchy_level')->default(1);
            $table->text('description')->nullable();
            $table->json('permissions')->nullable();
            $table->timestamps();
        };
    }

    private function getDTRTableStructure()
    {
        return function ($table) {
            $table->id();
            $table->string('student_id');
            $table->unsignedBigInteger('ojt_id')->nullable();
            $table->date('date');
            $table->datetime('am_time_in')->nullable();
            $table->datetime('am_time_out')->nullable();
            $table->enum('am_status', ['Present', 'Late', 'Absent', 'Excused'])->default('Absent');
            $table->datetime('pm_time_in')->nullable();
            $table->datetime('pm_time_out')->nullable();
            $table->enum('pm_status', ['Present', 'Late', 'Absent', 'Excused'])->default('Absent');
            $table->enum('daily_status', ['Present', 'Late', 'Absent', 'Excused'])->default('Absent');
            $table->decimal('total_hours', 5, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->boolean('supervisor_approved')->default(false);
            $table->datetime('approved_at')->nullable();
            $table->string('approved_by')->nullable();
            $table->timestamps();
            
            $table->index(['student_id', 'date']);
            $table->unique(['student_id', 'date']);
        };
    }

    private function getOfficesTableStructure()
    {
        return function ($table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('supervisor_id')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('description')->nullable();
            $table->integer('capacity')->default(10);
            $table->timestamps();
        };
    }
}