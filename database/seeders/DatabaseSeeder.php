<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $seeders = [
            RolesTableSeeder::class,
            AdminUserSeeder::class,
            StudentsDataSeeder::class,
            BackfillStudentUsersSeeder::class,
            BackfillStudentRecordsWithMoaAndEvaluationsSeeder::class,
            RoleVisibilityTestDataSeeder::class,
        ];

        foreach ($seeders as $seeder) {
            $this->command?->info("Seeding: {$seeder}");
            $this->call($seeder);
            $this->command?->info("Done: {$seeder}");
        }
    }

}
