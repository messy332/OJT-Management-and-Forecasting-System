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
            // Add HTE Admin field to track which HTE Admin the student is assigned to
            $table->string('hte_admin_fname', 255)->nullable()->after('coordinator_fname');
            
            // Add index for better query performance
            $table->index('hte_admin_fname');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->dropIndex(['hte_admin_fname']);
            $table->dropColumn('hte_admin_fname');
        });
    }
};
