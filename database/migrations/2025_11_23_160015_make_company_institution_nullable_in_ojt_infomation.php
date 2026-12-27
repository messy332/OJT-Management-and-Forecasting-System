<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE ojt_infomation ALTER COLUMN company_institution DROP NOT NULL");
            return;
        }

        Schema::table('ojt_infomation', function (Blueprint $table) {
            // Make company_institution nullable since it's no longer used
            $table->string('company_institution', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE ojt_infomation ALTER COLUMN company_institution SET NOT NULL");
            return;
        }

        Schema::table('ojt_infomation', function (Blueprint $table) {
            // Revert back to not nullable
            $table->string('company_institution', 100)->nullable(false)->change();
        });
    }
};
