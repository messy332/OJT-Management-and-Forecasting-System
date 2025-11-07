<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Role;
use App\Models\Office;
use App\Models\DailyTimeRecord;

class SystemValidatorController extends Controller
{
    /**
     * Run comprehensive system validation
     */
    public function validateSystem()
    {
        $results = [
            'database' => $this->validateDatabase(),
            'models' => $this->validateModels(),
            'routes' => $this->validateRoutes(),
            'crud_operations' => $this->validateCrudOperations(),
            'permissions' => $this->validatePermissions()
        ];

        $overallStatus = $this->calculateOverallStatus($results);

        return response()->json([
            'status' => $overallStatus,
            'results' => $results,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Validate database tables and structure
     */
    private function validateDatabase()
    {
        $tables = [
            'users' => ['id', 'name', 'email', 'password', 'role_id', 'is_active'],
            'roles' => ['id', 'name', 'slug', 'hierarchy_level', 'description', 'permissions'],
            'offices' => ['id', 'name', 'address', 'supervisor_id', 'status', 'capacity'],
            'daily_time_records' => ['id', 'student_id', 'date', 'am_time_in', 'am_time_out', 'pm_time_in', 'pm_time_out'],
            'personal_information' => ['per_id', 'student_id', 'fname', 'lname', 'email'],
            'ojt_infomation' => ['ojt_id', 'student_id', 'assigned_office', 'supervisor_fname']
        ];

        $results = [];
        foreach ($tables as $tableName => $requiredColumns) {
            $tableExists = Schema::hasTable($tableName);
            $missingColumns = [];

            if ($tableExists) {
                foreach ($requiredColumns as $column) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $missingColumns[] = $column;
                    }
                }
            }

            $results[$tableName] = [
                'exists' => $tableExists,
                'missing_columns' => $missingColumns,
                'status' => $tableExists && empty($missingColumns) ? 'OK' : 'ISSUES'
            ];
        }

        return $results;
    }

    /**
     * Validate model classes and relationships
     */
    private function validateModels()
    {
        $models = [
            'User' => \App\Models\User::class,
            'Role' => \App\Models\Role::class,
            'Office' => \App\Models\Office::class,
            'DailyTimeRecord' => \App\Models\DailyTimeRecord::class,
            'PersonalInformation' => \App\Models\PersonalInformation::class,
            'OjtInfomation' => \App\Models\OjtInfomation::class
        ];

        $results = [];
        foreach ($models as $modelName => $modelClass) {
            try {
                $exists = class_exists($modelClass);
                $canInstantiate = false;
                $hasRequiredMethods = false;

                if ($exists) {
                    $canInstantiate = true;
                    $reflection = new \ReflectionClass($modelClass);
                    $hasRequiredMethods = $reflection->hasMethod('create') && 
                                        $reflection->hasMethod('find') && 
                                        $reflection->hasMethod('update');
                }

                $results[$modelName] = [
                    'exists' => $exists,
                    'can_instantiate' => $canInstantiate,
                    'has_crud_methods' => $hasRequiredMethods,
                    'status' => ($exists && $canInstantiate && $hasRequiredMethods) ? 'OK' : 'ISSUES'
                ];
            } catch (\Exception $e) {
                $results[$modelName] = [
                    'exists' => false,
                    'error' => $e->getMessage(),
                    'status' => 'ERROR'
                ];
            }
        }

        return $results;
    }

    /**
     * Validate important routes
     */
    private function validateRoutes()
    {
        $requiredRoutes = [
            'admin.dashboard',
            'admin.users',
            'admin.offices',
            'admin.roles',
            'supervisor.dashboard',
            'supervisor.students',
            'admin.attendance',
            'students.personal.index',
            'students.dtr.index'
        ];

        $results = [];
        foreach ($requiredRoutes as $routeName) {
            try {
                $url = route($routeName);
                $results[$routeName] = [
                    'exists' => true,
                    'url' => $url,
                    'status' => 'OK'
                ];
            } catch (\Exception $e) {
                $results[$routeName] = [
                    'exists' => false,
                    'error' => $e->getMessage(),
                    'status' => 'ERROR'
                ];
            }
        }

        return $results;
    }

    /**
     * Validate CRUD operations for key models
     */
    private function validateCrudOperations()
    {
        $results = [];

        // Test User CRUD
        $results['users'] = $this->testUserCrud();
        
        // Test Role CRUD
        $results['roles'] = $this->testRoleCrud();
        
        // Test Office CRUD
        $results['offices'] = $this->testOfficeCrud();

        return $results;
    }

    private function testUserCrud()
    {
        try {
            // Test Create
            $testUser = User::create([
                'name' => 'Test User ' . time(),
                'email' => 'test' . time() . '@example.com',
                'password' => bcrypt('password'),
                'role_id' => 1,
                'is_active' => true
            ]);

            // Test Read
            $foundUser = User::find($testUser->id);

            // Test Update
            $foundUser->update(['name' => 'Updated Test User']);

            // Test Delete
            $foundUser->delete();

            return [
                'create' => true,
                'read' => true,
                'update' => true,
                'delete' => true,
                'status' => 'OK'
            ];
        } catch (\Exception $e) {
            return [
                'create' => false,
                'read' => false,
                'update' => false,
                'delete' => false,
                'error' => $e->getMessage(),
                'status' => 'ERROR'
            ];
        }
    }

    private function testRoleCrud()
    {
        try {
            if (!class_exists(\App\Models\Role::class)) {
                return ['status' => 'MODEL_MISSING'];
            }

            // Test Create
            $testRole = Role::create([
                'name' => 'Test Role ' . time(),
                'slug' => 'test_role_' . time(),
                'hierarchy_level' => 1,
                'description' => 'Test role for validation'
            ]);

            // Test Read
            $foundRole = Role::find($testRole->id);

            // Test Update
            $foundRole->update(['description' => 'Updated test role']);

            // Test Delete
            $foundRole->delete();

            return [
                'create' => true,
                'read' => true,
                'update' => true,
                'delete' => true,
                'status' => 'OK'
            ];
        } catch (\Exception $e) {
            return [
                'create' => false,
                'read' => false,
                'update' => false,
                'delete' => false,
                'error' => $e->getMessage(),
                'status' => 'ERROR'
            ];
        }
    }

    private function testOfficeCrud()
    {
        try {
            if (!class_exists(\App\Models\Office::class)) {
                return ['status' => 'MODEL_MISSING'];
            }

            // Test Create
            $testOffice = Office::create([
                'name' => 'Test Office ' . time(),
                'address' => 'Test Address',
                'status' => 'active',
                'capacity' => 10
            ]);

            // Test Read
            $foundOffice = Office::find($testOffice->id);

            // Test Update
            $foundOffice->update(['capacity' => 15]);

            // Test Delete
            $foundOffice->delete();

            return [
                'create' => true,
                'read' => true,
                'update' => true,
                'delete' => true,
                'status' => 'OK'
            ];
        } catch (\Exception $e) {
            return [
                'create' => false,
                'read' => false,
                'update' => false,
                'delete' => false,
                'error' => $e->getMessage(),
                'status' => 'ERROR'
            ];
        }
    }

    /**
     * Validate role hierarchy and permissions
     */
    private function validatePermissions()
    {
        try {
            $requiredRoles = ['super_admin', 'coordinator', 'supervisor', 'student'];
            $results = [];

            foreach ($requiredRoles as $roleSlug) {
                $role = Role::where('slug', $roleSlug)->first();
                $results[$roleSlug] = [
                    'exists' => $role !== null,
                    'hierarchy_level' => $role ? $role->hierarchy_level : null,
                    'status' => $role ? 'OK' : 'MISSING'
                ];
            }

            return $results;
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'status' => 'ERROR'
            ];
        }
    }

    private function calculateOverallStatus($results)
    {
        $hasErrors = false;
        $hasIssues = false;

        foreach ($results as $category => $categoryResults) {
            if (is_array($categoryResults)) {
                foreach ($categoryResults as $item) {
                    if (isset($item['status'])) {
                        if ($item['status'] === 'ERROR') {
                            $hasErrors = true;
                        } elseif ($item['status'] === 'ISSUES' || $item['status'] === 'MISSING') {
                            $hasIssues = true;
                        }
                    }
                }
            }
        }

        if ($hasErrors) {
            return 'ERROR';
        } elseif ($hasIssues) {
            return 'ISSUES';
        } else {
            return 'OK';
        }
    }

    /**
     * Auto-fix system issues
     */
    public function autoFix()
    {
        $fixes = [];

        try {
            // Run the system checker command
            \Artisan::call('system:check', ['--fix' => true]);
            $fixes[] = 'Ran system checker with auto-fix';

            // Ensure required roles exist
            $this->ensureRequiredRoles();
            $fixes[] = 'Ensured required roles exist';

            // Run migrations
            \Artisan::call('migrate');
            $fixes[] = 'Ran database migrations';

            return response()->json([
                'status' => 'SUCCESS',
                'fixes_applied' => $fixes,
                'message' => 'System auto-fix completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'ERROR',
                'error' => $e->getMessage(),
                'fixes_applied' => $fixes
            ], 500);
        }
    }

    private function ensureRequiredRoles()
    {
        $requiredRoles = [
            ['name' => 'Super Admin', 'slug' => 'super_admin', 'hierarchy_level' => 4],
            ['name' => 'Coordinator', 'slug' => 'coordinator', 'hierarchy_level' => 3],
            ['name' => 'Supervisor', 'slug' => 'supervisor', 'hierarchy_level' => 2],
            ['name' => 'OJT Student', 'slug' => 'ojt_student', 'hierarchy_level' => 1]
        ];

        foreach ($requiredRoles as $roleData) {
            Role::firstOrCreate(
                ['slug' => $roleData['slug']],
                array_merge($roleData, [
                    'description' => 'Auto-created role',
                    'permissions' => json_encode([])
                ])
            );
        }
    }
}