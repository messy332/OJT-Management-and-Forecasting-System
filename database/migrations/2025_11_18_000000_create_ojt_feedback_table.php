<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ojt_feedback', function (Blueprint $table) {
            $table->id();
            $table->string('student_id');
            $table->unsignedBigInteger('office_id')->nullable();
            $table->text('feedback');
            $table->integer('rating')->nullable(); // 1-5 rating
            $table->enum('feedback_type', ['company', 'supervisor', 'experience', 'general'])->default('company');
            $table->enum('status', ['pending', 'reviewed', 'resolved'])->default('pending');
            $table->text('admin_response')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('student_id')->on('personal_information')->onDelete('cascade');
            $table->foreign('office_id')->references('id')->on('offices')->onDelete('set null');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ojt_feedback');
    }
};
