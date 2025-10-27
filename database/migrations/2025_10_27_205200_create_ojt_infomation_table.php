<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ojt_infomation', function (Blueprint $table) {
            $table->integer('ojt_id')->primary();
            $table->string('student_id', 50);
            $table->string('assigned_office', 100);
            $table->integer('required_ojt_hours');
            $table->integer('hours_rendered')->default(0);
            $table->date('ojt_start_date');
            $table->date('ojt_end_date');
            $table->string('supervisor_fname', 100);
            $table->string('coordinator_fname', 100);
            $table->string('coordinator_contact_number', 30);
            $table->string('skills_specialization', 50);
            $table->string('ojt_status', 20)->default('Pending');
            $table->text('remarks')->nullable();
            $table->timestamp('register_at')->nullable();
            $table->integer('school_id');
            $table->timestamps();

            // FK to school_information
            $table->foreign('school_id')->references('school_id')->on('school_information')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ojt_infomation');
    }
};