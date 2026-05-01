<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ojt_infomation — heavily filtered by these columns in every dashboard
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->index('coordinator_fname', 'idx_ojt_coordinator_fname');
            $table->index('company_institution', 'idx_ojt_company_institution');
            $table->index('ojt_status', 'idx_ojt_status');
            $table->index('student_id', 'idx_ojt_student_id');
            $table->index('hte_admin_fname', 'idx_ojt_hte_admin_fname');
        });

        // daily_time_records — filtered by supervisor_approved and daily_status frequently
        Schema::table('daily_time_records', function (Blueprint $table) {
            $table->index('supervisor_approved', 'idx_dtr_supervisor_approved');
            $table->index('daily_status', 'idx_dtr_daily_status');
            $table->index('approved_by', 'idx_dtr_approved_by');
        });

        // personal_information — looked up by email and student_id constantly
        Schema::table('personal_information', function (Blueprint $table) {
            $table->index('email', 'idx_pi_email');
        });

        // school_information — grouped by department in analytics
        Schema::table('school_information', function (Blueprint $table) {
            $table->index('department', 'idx_si_department');
        });

        // tasks — filtered by status and deadline
        Schema::table('tasks', function (Blueprint $table) {
            $table->index('status', 'idx_tasks_status');
            $table->index('student_id', 'idx_tasks_student_id');
            $table->index(['status', 'deadline'], 'idx_tasks_status_deadline');
        });
    }

    public function down(): void
    {
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->dropIndex('idx_ojt_coordinator_fname');
            $table->dropIndex('idx_ojt_company_institution');
            $table->dropIndex('idx_ojt_status');
            $table->dropIndex('idx_ojt_student_id');
            $table->dropIndex('idx_ojt_hte_admin_fname');
        });

        Schema::table('daily_time_records', function (Blueprint $table) {
            $table->dropIndex('idx_dtr_supervisor_approved');
            $table->dropIndex('idx_dtr_daily_status');
            $table->dropIndex('idx_dtr_approved_by');
        });

        Schema::table('personal_information', function (Blueprint $table) {
            $table->dropIndex('idx_pi_email');
        });

        Schema::table('school_information', function (Blueprint $table) {
            $table->dropIndex('idx_si_department');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('idx_tasks_status');
            $table->dropIndex('idx_tasks_student_id');
            $table->dropIndex('idx_tasks_status_deadline');
        });
    }
};
