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
            DB::statement("ALTER TABLE ojt_infomation ALTER COLUMN hours_rendered TYPE NUMERIC(8,2) USING hours_rendered::numeric");
            DB::statement("ALTER TABLE ojt_infomation ALTER COLUMN hours_rendered SET DEFAULT 0");
            return;
        }

        Schema::table('ojt_infomation', function (Blueprint $table) {
            // Change hours_rendered from integer to decimal(8,2)
            $table->decimal('hours_rendered', 8, 2)->default(0)->change();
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
            DB::statement("ALTER TABLE ojt_infomation ALTER COLUMN hours_rendered TYPE INTEGER USING ROUND(hours_rendered)::integer");
            DB::statement("ALTER TABLE ojt_infomation ALTER COLUMN hours_rendered SET DEFAULT 0");
            return;
        }

        Schema::table('ojt_infomation', function (Blueprint $table) {
            // Revert back to integer
            $table->integer('hours_rendered')->default(0)->change();
        });
    }
};
