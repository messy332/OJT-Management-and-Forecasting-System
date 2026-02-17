<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DataExportSeeder extends Seeder
{
    public function run()
    {
        $tables = [
            'roles',
            'users',
            'personal_information',
            'school_information',
            'ojt_infomation',
            'offices',
            'daily_time_records',
            'tasks',
            'announcements',
            'cache',
        ];

        $exports = [];

        foreach ($tables as $table) {
            $data = DB::table($table)->get()->toArray();
            $exports[$table] = $data;
            
            echo "Exported {$table}: " . count($data) . " records\n";
        }

        // Save to JSON file
        $json = json_encode($exports, JSON_PRETTY_PRINT);
        File::put(storage_path('app/mysql_export.json'), $json);
        
        echo "\nData exported to: storage/app/mysql_export.json\n";
    }
}