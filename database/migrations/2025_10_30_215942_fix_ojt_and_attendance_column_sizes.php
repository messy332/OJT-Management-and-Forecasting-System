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
        // Fix ojt_infomation table column sizes
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->string('assigned_office', 100)->change();
            $table->string('supervisor_fname', 100)->change();
            $table->string('coordinator_fname', 100)->change();
            $table->string('coordinator_contact_number', 50)->change();
            $table->string('skills_specialization', 100)->change();
            $table->string('ojt_status', 50)->change();
        });

        // Fix daily_time_records table column sizes (if it exists)
        if (Schema::hasTable('daily_time_records')) {
            Schema::table('daily_time_records', function (Blueprint $table) {
                if (Schema::hasColumn('daily_time_records', 'assigned_office')) {
                    $table->string('assigned_office', 100)->change();
                }
                if (Schema::hasColumn('daily_time_records', 'ojt_status')) {
                    $table->string('ojt_status', 50)->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert ojt_infomation table column sizes
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->string('assigned_office', 40)->change();
            $table->string('supervisor_fname', 64)->change();
            $table->string('coordinator_fname', 64)->change();
            $table->string('coordinator_contact_number', 30)->change();
            $table->string('skills_specialization', 40)->change();
            $table->string('ojt_status', 40)->change();
        });

        // Revert daily_time_records table column sizes (if it exists)
        if (Schema::hasTable('daily_time_records')) {
            Schema::table('daily_time_records', function (Blueprint $table) {
                if (Schema::hasColumn('daily_time_records', 'assigned_office')) {
                    $table->string('assigned_office', 40)->change();
                }
                if (Schema::hasColumn('daily_time_records', 'ojt_status')) {
                    $table->string('ojt_status', 40)->change();
                }
            });
        }
    }
};
