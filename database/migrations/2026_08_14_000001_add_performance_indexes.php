<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // ojt_infomation — most queried table
        Schema::table('ojt_infomation', function (Blueprint $table) {
            if (!$this->indexExists('ojt_infomation', 'ojt_student_id_idx')) {
                $table->index('student_id', 'ojt_student_id_idx');
            }
            if (!$this->indexExists('ojt_infomation', 'ojt_status_idx')) {
                $table->index('ojt_status', 'ojt_status_idx');
            }
            if (!$this->indexExists('ojt_infomation', 'ojt_coordinator_idx')) {
                $table->index('coordinator_fname', 'ojt_coordinator_idx');
            }
            if (!$this->indexExists('ojt_infomation', 'ojt_supervisor_idx')) {
                $table->index('supervisor_fname', 'ojt_supervisor_idx');
            }
        });

        // daily_time_records — used heavily in attendance queries
        Schema::table('daily_time_records', function (Blueprint $table) {
            if (!$this->indexExists('daily_time_records', 'dtr_student_date_idx')) {
                $table->index(['student_id', 'date'], 'dtr_student_date_idx');
            }
        });

        // personal_information — email lookup on every student dashboard load
        Schema::table('personal_information', function (Blueprint $table) {
            if (!$this->indexExists('personal_information', 'pi_email_idx')) {
                $table->index('email', 'pi_email_idx');
            }
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->dropIndex('ojt_student_id_idx');
            $table->dropIndex('ojt_status_idx');
            $table->dropIndex('ojt_coordinator_idx');
            $table->dropIndex('ojt_supervisor_idx');
        });
        Schema::table('daily_time_records', function (Blueprint $table) {
            $table->dropIndex('dtr_student_date_idx');
        });
        Schema::table('personal_information', function (Blueprint $table) {
            $table->dropIndex('pi_email_idx');
        });
    }

    private function indexExists(string $table, string $index): bool
    {
        return collect(\DB::select("SELECT indexname FROM pg_indexes WHERE tablename = ? AND indexname = ?", [$table, $index]))->isNotEmpty();
    }
};
