<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supervisor_student_evaluations', function (Blueprint $table) {
            if (!Schema::hasColumn('supervisor_student_evaluations', 'coord_school_year')) {
                $table->string('coord_school_year', 50)->nullable()->after('status');
            }
            if (!Schema::hasColumn('supervisor_student_evaluations', 'coord_in_plant_percentage')) {
                $table->decimal('coord_in_plant_percentage', 5, 2)->nullable()->after('coord_school_year');
            }
            if (!Schema::hasColumn('supervisor_student_evaluations', 'coord_requirements_percentage')) {
                $table->decimal('coord_requirements_percentage', 5, 2)->nullable()->after('coord_in_plant_percentage');
            }
            if (!Schema::hasColumn('supervisor_student_evaluations', 'coord_total_percentage')) {
                $table->decimal('coord_total_percentage', 5, 2)->nullable()->after('coord_requirements_percentage');
            }
            if (!Schema::hasColumn('supervisor_student_evaluations', 'coord_final_grade')) {
                $table->string('coord_final_grade', 100)->nullable()->after('coord_total_percentage');
            }
            if (!Schema::hasColumn('supervisor_student_evaluations', 'coord_rater_name')) {
                $table->string('coord_rater_name')->nullable()->after('coord_final_grade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('supervisor_student_evaluations', function (Blueprint $table) {
            $columns = [
                'coord_rater_name',
                'coord_final_grade',
                'coord_total_percentage',
                'coord_requirements_percentage',
                'coord_in_plant_percentage',
                'coord_school_year',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('supervisor_student_evaluations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
