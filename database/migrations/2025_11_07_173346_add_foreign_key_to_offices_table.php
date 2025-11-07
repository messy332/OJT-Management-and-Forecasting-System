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
        Schema::table('offices', function (Blueprint $table) {
            // Add foreign key to users table for supervisor
            $table->foreign('supervisor_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null') // If supervisor is deleted, set to null (office remains)
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offices', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['supervisor_id']);
        });
    }
};