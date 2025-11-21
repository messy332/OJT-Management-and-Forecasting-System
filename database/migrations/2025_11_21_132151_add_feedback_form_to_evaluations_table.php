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
        Schema::table('evaluations', function (Blueprint $table) {
            // Training Supervisor's Feedback Form fields
            $table->string('feedback_supervisor_name')->nullable();
            $table->string('feedback_department')->nullable();
            $table->string('feedback_company')->nullable();
            $table->date('feedback_monitoring_date')->nullable();
            
            // 7 Criteria with SA/A/N/D/SD scale
            $table->string('feedback_punctual', 5)->nullable(); // Is punctual in attending work and assignments
            $table->string('feedback_knowledge', 5)->nullable(); // Has sufficient knowledge to contribute
            $table->string('feedback_teamwork', 5)->nullable(); // Knows how to work with the group
            $table->string('feedback_tasks', 5)->nullable(); // Performs tasks as prescribed
            $table->string('feedback_policies', 5)->nullable(); // Follows and abides with policies
            $table->string('feedback_conduct', 5)->nullable(); // Maintains upright conduct
            $table->string('feedback_traits', 5)->nullable(); // Shows desirable traits and work habits
            
            // Additional feedback fields
            $table->text('feedback_problems')->nullable(); // Problems met
            $table->text('feedback_concerns')->nullable(); // Other concerns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn([
                'feedback_supervisor_name',
                'feedback_department',
                'feedback_company',
                'feedback_monitoring_date',
                'feedback_punctual',
                'feedback_knowledge',
                'feedback_teamwork',
                'feedback_tasks',
                'feedback_policies',
                'feedback_conduct',
                'feedback_traits',
                'feedback_problems',
                'feedback_concerns',
            ]);
        });
    }
};
