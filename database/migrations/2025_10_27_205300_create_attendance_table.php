<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->integer('attend_id')->primary();
            $table->string('student_id', 50);
            $table->date('date');
            $table->dateTime('time_in')->nullable();
            $table->dateTime('time_out')->nullable();
            $table->string('ojt_status', 20)->nullable();
            $table->string('assigned_office', 100)->nullable();
            $table->integer('ojt_id');
            $table->timestamps();

            // FK to ojt_infomation
            $table->foreign('ojt_id')->references('ojt_id')->on('ojt_infomation')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};