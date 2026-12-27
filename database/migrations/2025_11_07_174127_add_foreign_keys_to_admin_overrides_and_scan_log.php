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
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            return;
        }

        // Add foreign key to admin_overrides table
        if (Schema::hasTable('admin_overrides')) {
            // Check if foreign key doesn't already exist
            if ($driver === 'pgsql') {
                $foreignKeys = DB::select("
                    SELECT 1
                    FROM information_schema.table_constraints tc
                    JOIN information_schema.key_column_usage kcu
                      ON tc.constraint_name = kcu.constraint_name
                     AND tc.table_schema = kcu.table_schema
                    WHERE tc.constraint_type = 'FOREIGN KEY'
                      AND tc.table_name = 'admin_overrides'
                      AND kcu.column_name = 'admin_id'
                ");
            } else {
                $foreignKeys = DB::select("
                    SELECT CONSTRAINT_NAME 
                    FROM information_schema.KEY_COLUMN_USAGE 
                    WHERE TABLE_SCHEMA = DATABASE() 
                    AND TABLE_NAME = 'admin_overrides' 
                    AND COLUMN_NAME = 'admin_id' 
                    AND REFERENCED_TABLE_NAME IS NOT NULL
                ");
            }
            
            if (empty($foreignKeys)) {
                Schema::table('admin_overrides', function (Blueprint $table) {
                    // Add foreign key to users table for admin
                    $table->foreign('admin_id')
                          ->references('id')
                          ->on('users')
                          ->onDelete('cascade')
                          ->onUpdate('cascade');
                });
            }
        }

        // Add foreign key to unauthorized_scan_log table
        if (Schema::hasTable('unauthorized_scan_log')) {
            // Check if foreign key doesn't already exist
            if ($driver === 'pgsql') {
                $foreignKeys = DB::select("
                    SELECT 1
                    FROM information_schema.table_constraints tc
                    JOIN information_schema.key_column_usage kcu
                      ON tc.constraint_name = kcu.constraint_name
                     AND tc.table_schema = kcu.table_schema
                    WHERE tc.constraint_type = 'FOREIGN KEY'
                      AND tc.table_name = 'unauthorized_scan_log'
                      AND kcu.column_name = 'student_id'
                ");
            } else {
                $foreignKeys = DB::select("
                    SELECT CONSTRAINT_NAME 
                    FROM information_schema.KEY_COLUMN_USAGE 
                    WHERE TABLE_SCHEMA = DATABASE() 
                    AND TABLE_NAME = 'unauthorized_scan_log' 
                    AND COLUMN_NAME = 'student_id' 
                    AND REFERENCED_TABLE_NAME IS NOT NULL
                ");
            }
            
            if (empty($foreignKeys)) {
                // Clean up orphaned records before adding foreign key
                DB::statement("
                    DELETE FROM unauthorized_scan_log 
                    WHERE student_id NOT IN (
                        SELECT student_id FROM personal_information
                    )
                ");
                
                // First, ensure student_id column matches personal_information.student_id
                if ($driver === 'pgsql') {
                    DB::statement('ALTER TABLE unauthorized_scan_log ALTER COLUMN student_id TYPE VARCHAR(50)');
                    DB::statement('ALTER TABLE unauthorized_scan_log ALTER COLUMN student_id SET NOT NULL');
                } else {
                    DB::statement('ALTER TABLE unauthorized_scan_log MODIFY student_id VARCHAR(50) NOT NULL');
                }
                
                Schema::table('unauthorized_scan_log', function (Blueprint $table) {
                    // Add foreign key to personal_information table
                    $table->foreign('student_id')
                          ->references('student_id')
                          ->on('personal_information')
                          ->onDelete('cascade')
                          ->onUpdate('cascade');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (Schema::hasTable('admin_overrides')) {
            Schema::table('admin_overrides', function (Blueprint $table) {
                try {
                    $table->dropForeign(['admin_id']);
                } catch (\Exception $e) {
                    // Ignore if missing
                }
            });
        }

        if (Schema::hasTable('unauthorized_scan_log')) {
            Schema::table('unauthorized_scan_log', function (Blueprint $table) {
                try {
                    $table->dropForeign(['student_id']);
                } catch (\Exception $e) {
                    // Ignore if missing
                }
            });
        }
    }
};
