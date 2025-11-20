<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Seed default roles if not present
        DB::table('roles')->updateOrInsert(
            ['slug' => 'super_admin'],
            ['name' => 'Super Admin', 'slug' => 'super_admin', 'created_at' => now(), 'updated_at' => now()]
        );

        DB::table('roles')->updateOrInsert(
            ['slug' => 'supervisor'],
            ['name' => 'Supervisor', 'slug' => 'supervisor', 'created_at' => now(), 'updated_at' => now()]
        );

        DB::table('roles')->updateOrInsert(
            ['slug' => 'coordinator'],
            ['name' => 'Coordinator', 'slug' => 'coordinator', 'created_at' => now(), 'updated_at' => now()]
        );

        DB::table('roles')->updateOrInsert(
            ['slug' => 'ojt_student'],
            ['name' => 'OJT Student', 'slug' => 'ojt_student', 'created_at' => now(), 'updated_at' => now()]
        );

        DB::table('roles')->updateOrInsert(
            ['slug' => 'hte_admin'],
            ['name' => 'HTE Admin', 'slug' => 'hte_admin', 'created_at' => now(), 'updated_at' => now()]
        );
    }
}
