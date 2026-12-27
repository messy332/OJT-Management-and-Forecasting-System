<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * PostgreSQL-compatible version of adding foreign keys to daily_time_records
     */
    public function up(): void
    {
        // Check if we're using PostgreSQL
        $driver = DB::connection()->getPdo()->getAttribute(PDO::ATTR_DRIVER_NAME);
        
        if ($driver === 'pgsql') {
            // Add index to personal_information.student_id if it doesn't exist
            $indexExists = DB::select("
                SELECT 1 
                FROM pg_indexes 
                WHERE tablename = 'personal_information' 
                AND indexname LIKE '%student_id%'
            ");
            
            if (empty($indexExists)) {
                Schema::table('personal_information', function (Blueprint $table) {
                    $table->index('student_id');
                });
            }

            // Check if foreign keys already exist
            $fkStudentExists = DB::select("
                SELECT 1 
                FROM information_schema.table_constraints 
                WHERE constraint_name = 'daily_time_records_student_id_foreign' 
                AND table_name = 'daily_time_records'
            ");

            $fkOjtExists = DB::select("
                SELECT 1 
                FROM information_schema.table_constraints 
                WHERE constraint_name = 'daily_time_records_ojt_id_foreign' 
                AND table_name = 'daily_time_records'
            ");

            // Add foreign key constraints if they don't exist
            Schema::table('daily_time_records', function (Blueprint $table) use ($fkStudentExists, $fkOjtExists) {
                if (empty($fkStudentExists)) {
                    // Add foreign key to personal_information table
                    $table->foreign('student_id')
                          ->references('student_id')
                          ->on('personal_information')
                          ->onDelete('cascade')
                          ->onUpdate('cascade');
                }
                
                if (empty($fkOjtExists)) {
                    // Add foreign key to ojt_infomation table
                    $table->foreign('ojt_id')
                          ->references('ojt_id')
                          ->on('ojt_infomation')
                          ->onDelete('cascade')
                          ->onUpdate('cascade');
                }
            });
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

        Schema::table('daily_time_records', function (Blueprint $table) {
            // Drop foreign keys if they exist
            try {
                $table->dropForeign(['student_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, continue
            }
            
            try {
                $table->dropForeign(['ojt_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, continue
            }
        });
    }
};
