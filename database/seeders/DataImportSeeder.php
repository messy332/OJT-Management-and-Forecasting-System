<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DataImportSeeder extends Seeder
{
    public function run()
    {
        $json = File::get(storage_path('app/mysql_export.json'));
        $data = json_decode($json, true);

        // Disable foreign key checks temporarily
        DB::statement('SET CONSTRAINTS ALL DEFERRED');

        foreach ($data as $table => $records) {
            if (empty($records)) {
                echo "Skipping empty table: {$table}\n";
                continue;
            }

            echo "Importing {$table}: " . count($records) . " records\n";
            
            // Convert stdClass objects to arrays
            $records = array_map(function($record) {
                return (array) $record;
            }, $records);

            // Insert in chunks to avoid memory issues
            foreach (array_chunk($records, 100) as $chunk) {
                DB::table($table)->insert($chunk);
            }
        }

        echo "\nData import complete!\n";
    }
}