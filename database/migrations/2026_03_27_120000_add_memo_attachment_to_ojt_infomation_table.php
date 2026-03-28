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
            $table->string('memo_attachment_path')->nullable()->after('ojt_status');
            $table->string('memo_attachment_name')->nullable()->after('memo_attachment_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->dropColumn(['memo_attachment_path', 'memo_attachment_name']);
        });
    }
};
