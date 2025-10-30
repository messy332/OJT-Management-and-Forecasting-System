<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Insert default roles
        DB::table('roles')->insert([
            ['name' => 'Super Admin', 'slug' => 'super_admin'],
            ['name' => 'Supervisor', 'slug' => 'supervisor'],
            ['name' => 'Coordinator', 'slug' => 'coordinator'],
            ['name' => 'OJT Student', 'slug' => 'ojt_student'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
};
