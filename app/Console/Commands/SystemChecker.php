<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class SystemChecker extends Command
{
    protected $signature = 'system:check {--fix : Automatically fix missing components}';
    protected $description = 'Check system integrity and create missing tables/components';

    private $requiredTables = [
        'users' => [
            'columns' => ['id', 'name', 'email', 'password', 'role_id', 'is_active', 'created_at', 'updated_at'],
            'model' => 'User'
        ],
        'roles' => [
            'columns' => ['id', 'name', 'slug', 'hierarchy_level', 'description', 'permissions', 'created_at', 'updated_at'],
            'model' => 'Role'
        ],
        'personal_information' => [
            'columns' => ['per_id', 'student_id', 'fname', 'lname', 'mname', 'age', 'date_of_birth', 'gender', 'address', 'contact_number', 'email', 'created_at', 'updated_at'],
            'model' => 'PersonalInformation'
        ],
        'school_information' => [
            'columns' => ['school_id', 'per_id', 'school_name', 'department', 'course', 'year_level', 'semester', 'section', 'student_type', 'academic_year', 'created_at', 'updated_at'],
            'model' => 'SchoolInformation'
        ],
        'ojt_infomation' => [
            'columns' => ['ojt_id', 'student_id', 'school_id', 'assigned_office', 'required_ojt_hours', 'hours_rendered', 'ojt_start_date', 'ojt_end_date', 'supervisor_fname', 'coordinator_fname', 'ojt_status', 'created_at', 'updated_at'],
            'model' => 'OjtInfomation'
        ],
        'daily_time_records' => [
            'columns' => ['id', 'student_id', 'ojt_id', 'date', 'am_time_in', 'am_time_out', 'pm_time_in', 'pm_time_out', 'am_status', 'pm_status', 'daily_status', 'total_hours', 'supervisor_approved', 'created_at', 'updated_at'],
            'model' => 'DailyTimeRecord'
        ],
        'offices' => [
            'columns' => ['id', 'name', 'address', 'contact_number', 'email', 'supervisor_id', 'status', 'description', 'capacity', 'created_at', 'updated_at'],
            'model' => 'Office'
        ],
        'attendance' => [
            'columns' => ['attend_id', 'student_id', 'ojt_id', 'date', 'time_in', 'time_out', 'ojt_status', 'assigned_office', 'created_at', 'updated_at'],
            'model' => 'Attendance'
        ]
    ];

    private $requiredDirectories = [
        'app/Models',
        'app/Http/Controllers',
        'app/Http/Middleware',
        'resources/views/admin',
        'resources/views/supervisor',
        'resources/views/coordinator',
        'resources/views/students',
        'resources/views/attendance',
        'database/migrations',
        'database/seeders'
    ];

    private $requiredRoutes = [
        'admin.dashboard',
        'admin.users',
        'admin.offices',
        'admin.roles',
        'supervisor.dashboard',
        'supervisor.students',
        'admin.attendance',
        'coordinator.dashboard',
        'students.personal.index',
        'students.dtr.index'
    ];

    public function handle()
    {
        $this->info('🔍 Starting System Integrity Check...');
        $this->newLine();

        $issues = [];
        $fixes = [];

        // Check directories
        $this->info('📁 Checking Required Directories...');
        foreach ($this->requiredDirectories as $directory) {
            if (!File::exists(base_path($directory))) {
                $issues[] = "Missing directory: {$directory}";
                if ($this->option('fix')) {
                    File::makeDirectory(base_path($directory), 0755, true);
                    $fixes[] = "Created directory: {$directory}";
                    $this->line("✅ Created: {$directory}");
                } else {
                    $this->error("❌ Missing: {$directory}");
                }
            } else {
                $this->line("✅ Found: {$directory}");
            }
        }

        // Check database tables
        $this->newLine();
        $this->info('🗄️  Checking Database Tables...');
        foreach ($this->requiredTables as $tableName => $tableInfo) {
            if (!Schema::hasTable($tableName)) {
                $issues[] = "Missing table: {$tableName}";
                if ($this->option('fix')) {
                    $this->createMissingTable($tableName, $tableInfo);
                    $fixes[] = "Created table: {$tableName}";
                } else {
                    $this->error("❌ Missing table: {$tableName}");
                }
            } else {
                $this->line("✅ Table exists: {$tableName}");
                
                // Check columns
                $missingColumns = [];
                foreach ($tableInfo['columns'] as $column) {
                    if (!Schema::hasColumn($tableName, $column)) {
                        $missingColumns[] = $column;
                    }
                }
                
                if (!empty($missingColumns)) {
                    $issues[] = "Missing columns in {$tableName}: " . implode(', ', $missingColumns);
                    if ($this->option('fix')) {
                        $this->addMissingColumns($tableName, $missingColumns);
                        $fixes[] = "Added columns to {$tableName}: " . implode(', ', $missingColumns);
                    } else {
                        $this->warn("⚠️  Missing columns in {$tableName}: " . implode(', ', $missingColumns));
                    }
                }
            }
        }

        // Check models
        $this->newLine();
        $this->info('📋 Checking Models...');
        foreach ($this->requiredTables as $tableName => $tableInfo) {
            $modelPath = app_path("Models/{$tableInfo['model']}.php");
            if (!File::exists($modelPath)) {
                $issues[] = "Missing model: {$tableInfo['model']}";
                if ($this->option('fix')) {
                    $this->createMissingModel($tableInfo['model'], $tableName);
                    $fixes[] = "Created model: {$tableInfo['model']}";
                } else {
                    $this->error("❌ Missing model: {$tableInfo['model']}");
                }
            } else {
                $this->line("✅ Model exists: {$tableInfo['model']}");
            }
        }

        // Check routes
        $this->newLine();
        $this->info('🛣️  Checking Routes...');
        foreach ($this->requiredRoutes as $routeName) {
            try {
                route($routeName);
                $this->line("✅ Route exists: {$routeName}");
            } catch (\Exception $e) {
                $issues[] = "Missing route: {$routeName}";
                $this->error("❌ Missing route: {$routeName}");
            }
        }

        // Check roles data
        $this->newLine();
        $this->info('👥 Checking Role Data...');
        if (Schema::hasTable('roles')) {
            $requiredRoles = ['super_admin', 'coordinator', 'supervisor', 'student'];
            foreach ($requiredRoles as $roleSlug) {
                $roleExists = DB::table('roles')->where('slug', $roleSlug)->exists();
                if (!$roleExists) {
                    $issues[] = "Missing role: {$roleSlug}";
                    if ($this->option('fix')) {
                        $this->createMissingRole($roleSlug);
                        $fixes[] = "Created role: {$roleSlug}";
                    } else {
                        $this->error("❌ Missing role: {$roleSlug}");
                    }
                } else {
                    $this->line("✅ Role exists: {$roleSlug}");
                }
            }
        }

        // Summary
        $this->newLine();
        $this->info('📊 System Check Summary');
        $this->line('========================');
        
        if (empty($issues)) {
            $this->info('🎉 All systems are working properly!');
            $this->info('✅ All required tables exist');
            $this->info('✅ All required models exist');
            $this->info('✅ All required directories exist');
            $this->info('✅ All required routes are accessible');
        } else {
            $this->error('⚠️  Found ' . count($issues) . ' issues:');
            foreach ($issues as $issue) {
                $this->line("   • {$issue}");
            }
            
            if ($this->option('fix')) {
                $this->newLine();
                $this->info('🔧 Applied ' . count($fixes) . ' fixes:');
                foreach ($fixes as $fix) {
                    $this->line("   ✅ {$fix}");
                }
            } else {
                $this->newLine();
                $this->info('💡 Run with --fix flag to automatically resolve issues:');
                $this->line('   php artisan system:check --fix');
            }
        }

        return empty($issues) ? 0 : 1;
    }

    private function createMissingTable($tableName, $tableInfo)
    {
        $this->info("Creating table: {$tableName}");
        
        // Create migration
        $migrationName = "create_{$tableName}_table";
        Artisan::call('make:migration', ['name' => $migrationName]);
        
        // Run migration
        try {
            Artisan::call('migrate');
            $this->line("✅ Created table: {$tableName}");
        } catch (\Exception $e) {
            $this->error("❌ Failed to create table {$tableName}: " . $e->getMessage());
        }
    }

    private function addMissingColumns($tableName, $columns)
    {
        $this->info("Adding columns to {$tableName}: " . implode(', ', $columns));
        
        try {
            Schema::table($tableName, function ($table) use ($columns) {
                foreach ($columns as $column) {
                    // Add basic column types - this is a simplified approach
                    if (in_array($column, ['created_at', 'updated_at'])) {
                        $table->timestamps();
                    } elseif (str_contains($column, '_id')) {
                        $table->unsignedBigInteger($column)->nullable();
                    } elseif (str_contains($column, 'email')) {
                        $table->string($column)->nullable();
                    } elseif (str_contains($column, 'date')) {
                        $table->date($column)->nullable();
                    } elseif (str_contains($column, 'time')) {
                        $table->time($column)->nullable();
                    } else {
                        $table->string($column)->nullable();
                    }
                }
            });
            $this->line("✅ Added columns to {$tableName}");
        } catch (\Exception $e) {
            $this->error("❌ Failed to add columns to {$tableName}: " . $e->getMessage());
        }
    }

    private function createMissingModel($modelName, $tableName)
    {
        $this->info("Creating model: {$modelName}");
        
        try {
            Artisan::call('make:model', ['name' => $modelName]);
            $this->line("✅ Created model: {$modelName}");
        } catch (\Exception $e) {
            $this->error("❌ Failed to create model {$modelName}: " . $e->getMessage());
        }
    }

    private function createMissingRole($roleSlug)
    {
        $roleData = [
            'super_admin' => [
                'name' => 'Super Admin',
                'hierarchy_level' => 4,
                'description' => 'Manages all system accounts, permissions, and overall system configuration.'
            ],
            'coordinator' => [
                'name' => 'Coordinator',
                'hierarchy_level' => 3,
                'description' => 'Assigns supervisors to specific offices and oversees their performance.'
            ],
            'supervisor' => [
                'name' => 'Supervisor',
                'hierarchy_level' => 2,
                'description' => 'Monitors student attendance, manages evaluations, and updates student reports.'
            ],
            'student' => [
                'name' => 'Student',
                'hierarchy_level' => 1,
                'description' => 'Logs attendance and completes assigned tasks as part of OJT activities.'
            ]
        ];

        if (isset($roleData[$roleSlug])) {
            DB::table('roles')->insert([
                'name' => $roleData[$roleSlug]['name'],
                'slug' => $roleSlug,
                'hierarchy_level' => $roleData[$roleSlug]['hierarchy_level'],
                'description' => $roleData[$roleSlug]['description'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $this->line("✅ Created role: {$roleSlug}");
        }
    }
}