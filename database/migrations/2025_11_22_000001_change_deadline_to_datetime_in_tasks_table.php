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
            DB::statement("ALTER TABLE tasks ALTER COLUMN deadline TYPE TIMESTAMP USING deadline::timestamp");
            return;
        }

        Schema::table('tasks', function (Blueprint $table) {
            $table->dateTime('deadline')->change();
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
            DB::statement("ALTER TABLE tasks ALTER COLUMN deadline TYPE DATE USING deadline::date");
            return;
        }

        Schema::table('tasks', function (Blueprint $table) {
            $table->date('deadline')->change();
        });
    }
};
