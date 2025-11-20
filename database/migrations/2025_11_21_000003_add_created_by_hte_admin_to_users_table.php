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
        Schema::table('users', function (Blueprint $table) {
            // Track which HTE admin created this user (for supervisors)
            $table->unsignedBigInteger('created_by_hte_admin_id')->nullable()->after('role_id');
            
            // Add foreign key constraint
            $table->foreign('created_by_hte_admin_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['created_by_hte_admin_id']);
            $table->dropColumn('created_by_hte_admin_id');
        });
    }
};
