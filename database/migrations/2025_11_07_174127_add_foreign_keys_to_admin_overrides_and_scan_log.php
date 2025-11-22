<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add foreign key to admin_overrides table
        if (Schema::hasTable('admin_overrides')) {
            // Check if foreign key doesn't already exist
            $foreignKeys = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'admin_overrides' 
                AND COLUMN_NAME = 'admin_id' 
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ");
            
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
            $foreignKeys = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'unauthorized_scan_log' 
                AND COLUMN_NAME = 'student_id' 
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ");
            
            if (empty($foreignKeys)) {
                // Clean up orphaned records before adding foreign key
                DB::statement("
                    DELETE FROM unauthorized_scan_log 
                    WHERE student_id NOT IN (
                        SELECT student_id FROM personal_information
                    )
                ");
                
                // First, ensure student_id column matches personal_information.student_id
                DB::statement('ALTER TABLE unauthorized_scan_log MODIFY student_id VARCHAR(50) NOT NULL');
                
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
        if (Schema::hasTable('admin_overrides')) {
            Schema::table('admin_overrides', function (Blueprint $table) {
                $table->dropForeign(['admin_id']);
            });
        }

        if (Schema::hasTable('unauthorized_scan_log')) {
            Schema::table('unauthorized_scan_log', function (Blueprint $table) {
                $table->dropForeign(['student_id']);
            });
        }
    }
};