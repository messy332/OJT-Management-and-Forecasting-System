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
            // Part I - Supervisor Evaluation (In-Plant Performance Appraisal)
            $table->integer('part1_reports_on_time')->nullable();
            $table->integer('part1_reports_regularly')->nullable();
            $table->integer('part1_request_permission')->nullable();
            $table->integer('part1_knows_work_well')->nullable();
            $table->integer('part1_completes_assignment')->nullable();
            $table->integer('part1_works_with_speed')->nullable();
            $table->integer('part1_ensures_quality')->nullable();
            $table->integer('part1_produces_output')->nullable();
            $table->integer('part1_displays_resourcefulness')->nullable();
            $table->integer('part1_requires_less_supervision')->nullable();
            $table->integer('part1_has_initiative')->nullable();
            $table->integer('part1_shows_interest')->nullable();
            $table->integer('part1_accepts_suggestions')->nullable();
            $table->integer('part1_cooperates_well')->nullable();
            $table->integer('part1_exhibits_honesty')->nullable();
            $table->integer('part1_follows_instruction')->nullable();
            $table->integer('part1_observes_safety')->nullable();
            $table->integer('part1_accepts_responsibility')->nullable();
            $table->integer('part1_respects_superiors')->nullable();
            $table->integer('part1_shows_friendliness')->nullable();
            $table->decimal('part1_total_points', 5, 2)->nullable();
            $table->text('part1_strengths')->nullable();
            $table->text('part1_weaknesses')->nullable();
            $table->text('part1_comments')->nullable();
            $table->unsignedBigInteger('part1_evaluator_id')->nullable();
            $table->timestamp('part1_submitted_at')->nullable();
            
            // Part II - Coordinator Evaluation (Performance Appraisal and Requirements)
            $table->decimal('part2_in_plant_performance', 5, 2)->nullable(); // 60%
            $table->decimal('part2_coordinator_appraisal', 5, 2)->nullable(); // 40%
            $table->decimal('part2_final_grade', 5, 2)->nullable();
            $table->text('part2_comments')->nullable();
            $table->unsignedBigInteger('part2_evaluator_id')->nullable();
            $table->timestamp('part2_submitted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn([
                'part1_reports_on_time',
                'part1_reports_regularly',
                'part1_request_permission',
                'part1_knows_work_well',
                'part1_completes_assignment',
                'part1_works_with_speed',
                'part1_ensures_quality',
                'part1_produces_output',
                'part1_displays_resourcefulness',
                'part1_requires_less_supervision',
                'part1_has_initiative',
                'part1_shows_interest',
                'part1_accepts_suggestions',
                'part1_cooperates_well',
                'part1_exhibits_honesty',
                'part1_follows_instruction',
                'part1_observes_safety',
                'part1_accepts_responsibility',
                'part1_respects_superiors',
                'part1_shows_friendliness',
                'part1_total_points',
                'part1_strengths',
                'part1_weaknesses',
                'part1_comments',
                'part1_evaluator_id',
                'part1_submitted_at',
                'part2_in_plant_performance',
                'part2_coordinator_appraisal',
                'part2_final_grade',
                'part2_comments',
                'part2_evaluator_id',
                'part2_submitted_at',
            ]);
        });
    }
};
