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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 64); // Links to personal_information.student_id
            $table->unsignedBigInteger('ojt_id')->nullable(); // Links to ojt_infomation.ojt_id
            $table->unsignedBigInteger('evaluator_id'); // Links to users.id (supervisor/coordinator)
            $table->string('evaluation_type', 50)->default('performance'); // performance, midterm, final
            $table->date('evaluation_date');
            
            // Performance Ratings (1-5 scale)
            $table->integer('attendance_rating')->nullable();
            $table->integer('punctuality_rating')->nullable();
            $table->integer('work_quality_rating')->nullable();
            $table->integer('productivity_rating')->nullable();
            $table->integer('initiative_rating')->nullable();
            $table->integer('teamwork_rating')->nullable();
            $table->integer('communication_rating')->nullable();
            $table->integer('professionalism_rating')->nullable();
            $table->integer('technical_skills_rating')->nullable();
            $table->integer('problem_solving_rating')->nullable();
            
            // Overall
            $table->decimal('overall_rating', 3, 2)->nullable(); // Average of all ratings
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('comments')->nullable();
            $table->text('recommendations')->nullable();
            
            // Status
            $table->string('status', 20)->default('draft'); // draft, submitted, approved
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable(); // Links to users.id
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('student_id');
            $table->index('ojt_id');
            $table->index('evaluator_id');
            $table->index('evaluation_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};