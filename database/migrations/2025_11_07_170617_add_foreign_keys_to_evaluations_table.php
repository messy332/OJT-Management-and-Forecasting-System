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
        Schema::table('evaluations', function (Blueprint $table) {
            // Change student_id to match personal_information.student_id (varchar(50))
            $table->string('student_id', 50)->change();
            // Change ojt_id to match ojt_infomation.ojt_id (int)
            DB::statement('ALTER TABLE evaluations MODIFY ojt_id INT NULL');
        });

        // Add foreign key constraints
        Schema::table('evaluations', function (Blueprint $table) {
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

            // Add foreign key to users table for evaluator
            $table->foreign('evaluator_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            // Add foreign key to users table for approver
            $table->foreign('approved_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            // Drop foreign keys
            $table->dropForeign(['student_id']);
            $table->dropForeign(['ojt_id']);
            $table->dropForeign(['evaluator_id']);
            $table->dropForeign(['approved_by']);
        });
    }
};