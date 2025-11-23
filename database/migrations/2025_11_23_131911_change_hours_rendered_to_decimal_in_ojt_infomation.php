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
        Schema::table('ojt_infomation', function (Blueprint $table) {
            // Revert back to integer
            $table->integer('hours_rendered')->default(0)->change();
        });
    }
};
