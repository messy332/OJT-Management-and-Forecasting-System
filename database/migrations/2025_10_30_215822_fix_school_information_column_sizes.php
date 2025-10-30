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
        Schema::table('school_information', function (Blueprint $table) {
            // Increase column sizes to accommodate longer data
            $table->string('school_name', 100)->change();
            $table->string('department', 100)->change();
            $table->string('course', 50)->change();
            $table->string('year_level', 30)->change();
            $table->string('semester', 30)->change();
            $table->string('section', 30)->change();
            $table->string('student_type', 50)->change();
            $table->string('academic_year', 30)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('school_information', function (Blueprint $table) {
            // Revert to original sizes
            $table->string('school_name', 64)->change();
            $table->string('department', 64)->change();
            $table->string('course', 20)->change();
            $table->string('year_level', 20)->change();
            $table->string('semester', 20)->change();
            $table->string('section', 20)->change();
            $table->string('student_type', 40)->change();
            $table->string('academic_year', 15)->change();
        });
    }
};
