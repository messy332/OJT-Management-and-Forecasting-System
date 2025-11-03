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
        Schema::create('daily_time_records', function (Blueprint $table) {
            $table->id();
            $table->string('student_id');
            $table->unsignedBigInteger('ojt_id')->nullable();
            $table->date('date');
            
            // AM Session
            $table->datetime('am_time_in')->nullable();
            $table->datetime('am_time_out')->nullable();
            $table->enum('am_status', ['Present', 'Late', 'Absent', 'Excused'])->default('Absent');
            
            // PM Session  
            $table->datetime('pm_time_in')->nullable();
            $table->datetime('pm_time_out')->nullable();
            $table->enum('pm_status', ['Present', 'Late', 'Absent', 'Excused'])->default('Absent');
            
            // Daily Summary
            $table->enum('daily_status', ['Present', 'Late', 'Absent', 'Excused'])->default('Absent');
            $table->decimal('total_hours', 5, 2)->default(0);
            $table->text('remarks')->nullable();
            
            // Supervisor Approval
            $table->boolean('supervisor_approved')->default(false);
            $table->datetime('approved_at')->nullable();
            $table->string('approved_by')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['student_id', 'date']);
            $table->index(['ojt_id', 'date']);
            $table->unique(['student_id', 'date']); // One record per student per day
            
            // Foreign key constraints (if needed)
            // $table->foreign('student_id')->references('student_id')->on('personal_information');
            // $table->foreign('ojt_id')->references('ojt_id')->on('ojt_infomation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_time_records');
    }
};
