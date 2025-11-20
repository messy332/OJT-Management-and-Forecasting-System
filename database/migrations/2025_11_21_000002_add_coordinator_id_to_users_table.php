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
            // Add coordinator_id to link HTE Admins to their assigned coordinator
            $table->unsignedBigInteger('coordinator_id')->nullable()->after('role_id');
            
            // Add foreign key constraint
            $table->foreign('coordinator_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
            
            // Add index for better query performance
            $table->index('coordinator_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['coordinator_id']);
            $table->dropIndex(['coordinator_id']);
            $table->dropColumn('coordinator_id');
        });
    }
};
