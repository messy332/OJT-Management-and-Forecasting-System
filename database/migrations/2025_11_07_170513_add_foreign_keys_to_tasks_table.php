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
        // First, modify column types to match the referenced tables
        Schema::table('tasks', function (Blueprint $table) {
            // Change student_id to match personal_information.student_id (varchar(50))
            $table->string('student_id', 50)->change();
            // Change ojt_id to match ojt_infomation.ojt_id (int)
            DB::statement('ALTER TABLE tasks MODIFY ojt_id INT NULL');
        });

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
        Schema::table('tasks', function (Blueprint $table) {
            // Drop foreign keys
            $table->dropForeign(['student_id']);
            $table->dropForeign(['ojt_id']);
        });
    }
};