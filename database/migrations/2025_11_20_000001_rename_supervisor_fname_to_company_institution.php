<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->renameColumn('supervisor_fname', 'company_institution');
        });
    }

    public function down(): void
    {
        Schema::table('ojt_infomation', function (Blueprint $table) {
            $table->renameColumn('company_institution', 'supervisor_fname');
        });
    }
};
