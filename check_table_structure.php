<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n=== personal_information table structure ===\n\n";

$columns = DB::select("
    SELECT column_name, data_type, is_nullable, column_default
    FROM information_schema.columns
    WHERE table_name = 'personal_information'
    ORDER BY ordinal_position
");

foreach ($columns as $col) {
    echo "{$col->column_name}: {$col->data_type} (nullable: {$col->is_nullable})\n";
}

echo "\n=== Indexes and constraints on personal_information ===\n\n";

$indexes = DB::select("
    SELECT indexname, indexdef
    FROM pg_indexes
    WHERE tablename = 'personal_information'
");

foreach ($indexes as $idx) {
    echo "{$idx->indexname}: {$idx->indexdef}\n";
}

echo "\n=== ojt_infomation table structure ===\n\n";

$columns2 = DB::select("
    SELECT column_name, data_type, is_nullable
    FROM information_schema.columns
    WHERE table_name = 'ojt_infomation'
    AND column_name IN ('ojt_id', 'school_id')
    ORDER BY ordinal_position
");

foreach ($columns2 as $col) {
    echo "{$col->column_name}: {$col->data_type} (nullable: {$col->is_nullable})\n";
}

echo "\n=== Indexes on ojt_infomation ===\n\n";

$indexes2 = DB::select("
    SELECT indexname, indexdef
    FROM pg_indexes
    WHERE tablename = 'ojt_infomation'
");

foreach ($indexes2 as $idx) {
    echo "{$idx->indexname}: {$idx->indexdef}\n";
}

echo "\n";
