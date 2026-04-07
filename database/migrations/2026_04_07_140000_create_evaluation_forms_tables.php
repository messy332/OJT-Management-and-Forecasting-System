<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('student_supervisor_evaluations')) {
            Schema::create('student_supervisor_evaluations', function (Blueprint $table) {
                $table->id();
                $table->string('student_id')->index();
                $table->string('student_name')->nullable();
                $table->string('course')->nullable();
                $table->string('year_level')->nullable();
                $table->string('company_name')->nullable();
                $table->string('department')->nullable();
                $table->date('monitoring_date')->nullable();
                $table->json('ratings')->nullable();
                $table->text('problems_met')->nullable();
                $table->text('other_concerns')->nullable();
                $table->string('signature_name')->nullable();
                $table->unsignedBigInteger('submitted_by_user_id')->nullable()->index();
                $table->string('status')->default('submitted');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('supervisor_student_evaluations')) {
            Schema::create('supervisor_student_evaluations', function (Blueprint $table) {
                $table->id();
                $table->string('student_id')->index();
                $table->string('student_name')->nullable();
                $table->string('course_year')->nullable();
                $table->string('company_name')->nullable();
                $table->string('company_address')->nullable();
                $table->string('semester')->nullable();
                $table->string('training_hours')->nullable();
                $table->date('evaluation_date')->nullable();
                $table->json('ratings')->nullable();
                $table->unsignedInteger('total_points')->nullable();
                $table->text('strengths')->nullable();
                $table->text('weaknesses')->nullable();
                $table->text('comments_suggestions')->nullable();
                $table->string('rated_by_name')->nullable();
                $table->unsignedBigInteger('evaluator_user_id')->nullable()->index();
                $table->string('status')->default('submitted');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('supervisor_student_evaluations');
        Schema::dropIfExists('student_supervisor_evaluations');
    }
};
