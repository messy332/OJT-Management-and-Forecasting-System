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
            $table->boolean('manual_status_override')->default(false);
            $table->unsignedBigInteger('status_modified_by')->nullable();
            $table->timestamp('status_last_modified')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->dropColumn(['manual_status_override', 'status_last_modified', 'status_modified_by']);
        });
    }
};
