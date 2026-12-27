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
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            // PostgreSQL-compatible column adjustments
            DB::statement('ALTER TABLE tasks ALTER COLUMN student_id TYPE VARCHAR(50)');
            DB::statement('ALTER TABLE tasks ALTER COLUMN ojt_id TYPE INTEGER USING ojt_id::integer');
            DB::statement('ALTER TABLE tasks ALTER COLUMN ojt_id DROP NOT NULL');
        } else {
            // MySQL-compatible column adjustments
            Schema::table('tasks', function (Blueprint $table) {
                $table->string('student_id', 50)->change();
                DB::statement('ALTER TABLE tasks MODIFY ojt_id INT NULL');
            });
        }

        // Add foreign key constraints
        Schema::table('tasks', function (Blueprint $table) {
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
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('tasks', function (Blueprint $table) {
            // Drop foreign keys
            try {
                $table->dropForeign(['student_id']);
            } catch (\Exception $e) {
                // Ignore if missing
            }

            try {
                $table->dropForeign(['ojt_id']);
            } catch (\Exception $e) {
                // Ignore if missing
            }
        });
    }
};
