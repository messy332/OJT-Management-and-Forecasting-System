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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 64);
            $table->unsignedBigInteger('ojt_id')->nullable();
            $table->string('assigned_by', 100); // Supervisor name
            $table->string('title', 200);
            $table->text('description');
            $table->date('deadline');
            $table->enum('priority', ['Low', 'Medium', 'High'])->default('Medium');
            $table->enum('status', ['Assigned', 'In Progress', 'Submitted', 'Completed', 'Overdue'])->default('Assigned');
            $table->text('student_notes')->nullable();
            $table->text('supervisor_feedback')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Add indexes for better performance
            $table->index('student_id');
            $table->index('ojt_id');
            $table->index('assigned_by');
            $table->index('status');
            $table->index('deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};