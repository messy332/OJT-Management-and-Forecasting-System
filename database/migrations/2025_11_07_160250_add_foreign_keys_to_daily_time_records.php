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
        // This migration contains MySQL-specific SQL.
        // Skip it for PostgreSQL because a dedicated pgsql migration exists.
        if (DB::getDriverName() === 'pgsql') {
            return;
        }

        // Add index to personal_information.student_id if it doesn't exist
        if (!Schema::hasColumn('personal_information', 'student_id') || 
            count(DB::select("SHOW INDEXES FROM personal_information WHERE Column_name = 'student_id'")) == 0) {
            Schema::table('personal_information', function (Blueprint $table) {
                $table->index('student_id');
            });
        }

        // Modify column types to match the referenced tables
        Schema::table('daily_time_records', function (Blueprint $table) {
            $table->string('student_id', 50)->change(); // Match personal_information.student_id
            // Change ojt_id to match ojt_infomation.ojt_id (int, not unsigned)
            DB::statement('ALTER TABLE daily_time_records MODIFY ojt_id INT NULL');
        });

        // Add foreign key constraints
        Schema::table('daily_time_records', function (Blueprint $table) {
            // Add foreign key to personal_information table
            $table->foreign('student_id')
                  ->references('student_id')
                  ->on('personal_information')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // Add foreign key to ojt_infomation table
            $table->foreign('ojt_id')
                  ->references('ojt_id')
                  ->on('ojt_infomation')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            return;
        }

        Schema::table('daily_time_records', function (Blueprint $table) {
            // Drop foreign keys
            $table->dropForeign(['student_id']);
            $table->dropForeign(['ojt_id']);
        });

        Schema::table('personal_information', function (Blueprint $table) {
            $table->dropIndex(['student_id']);
        });
    }
};
