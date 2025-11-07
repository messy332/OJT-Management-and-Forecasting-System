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
            Schema::table('admin_overrides', function (Blueprint $table) {
                // Add foreign key to users table for admin
                $table->foreign('admin_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('cascade')
                      ->onUpdate('cascade');
            });
        }

        // Add foreign key to unauthorized_scan_log table
        if (Schema::hasTable('unauthorized_scan_log')) {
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