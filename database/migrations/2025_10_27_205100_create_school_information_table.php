<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_information', function (Blueprint $table) {
            $table->integer('school_id')->primary();
            $table->string('student_id', 50);
            $table->string('school_name', 150);
            $table->string('department', 100);
            $table->string('course', 100);
            $table->string('year_level', 50);
            $table->string('semester', 10);
            $table->string('section', 20);
            $table->string('student_type', 50);
            $table->string('academic_year', 20);
            $table->integer('per_id');
            $table->timestamps();

            // FK to personal_information
            $table->foreign('per_id')->references('per_id')->on('personal_information')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_information');
    }
};