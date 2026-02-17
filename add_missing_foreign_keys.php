<?php

/**
 * Add Missing Foreign Keys to daily_time_records
 * 
 * This script adds the missing foreign key constraints that failed
 * during the original migration due to MySQL-specific syntax.
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║    ADD MISSING FOREIGN KEYS TO DAILY_TIME_RECORDS              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Check database connection
$connection = config('database.default');
$driver = DB::connection()->getPdo()->getAttribute(PDO::ATTR_DRIVER_NAME);

echo "Database Connection: " . strtoupper($connection) . "\n";
echo "Database Driver: " . strtoupper($driver) . "\n";
echo "\n";

if ($driver !== 'pgsql') {
    echo "⚠️  WARNING: This script is designed for PostgreSQL.\n";
    echo "   Current driver: $driver\n";
    exit(1);
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 1: Checking Current Foreign Keys\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Check if foreign keys already exist
$fkStudentExists = DB::select("
    SELECT 1 
    FROM information_schema.table_constraints 
    WHERE constraint_name = 'daily_time_records_student_id_foreign' 
    AND table_name = 'daily_time_records'
");

$fkOjtExists = DB::select("
    SELECT 1 
    FROM information_schema.table_constraints 
    WHERE constraint_name = 'daily_time_records_ojt_id_foreign' 
    AND table_name = 'daily_time_records'
");

if (!empty($fkStudentExists)) {
    echo "✅ Foreign key already exists: daily_time_records.student_id\n";
} else {
    echo "❌ Missing: daily_time_records.student_id → personal_information.student_id\n";
}

if (!empty($fkOjtExists)) {
    echo "✅ Foreign key already exists: daily_time_records.ojt_id\n";
} else {
    echo "❌ Missing: daily_time_records.ojt_id → ojt_infomation.ojt_id\n";
}

echo "\n";

if (!empty($fkStudentExists) && !empty($fkOjtExists)) {
    echo "✅ All foreign keys already exist. Nothing to do.\n";
    echo "\n";
    exit(0);
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 2: Adding Missing Foreign Keys\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

try {
    // Check if student_id has a unique constraint
    $uniqueExists = DB::select("
        SELECT 1 
        FROM information_schema.table_constraints 
        WHERE table_name = 'personal_information' 
        AND constraint_type = 'UNIQUE'
        AND constraint_name LIKE '%student_id%'
    ");
    
    if (empty($uniqueExists)) {
        echo "Adding UNIQUE constraint to personal_information.student_id...\n";
        DB::statement('ALTER TABLE personal_information ADD CONSTRAINT personal_information_student_id_unique UNIQUE (student_id)');
        echo "✅ UNIQUE constraint created\n";
    } else {
        echo "✅ UNIQUE constraint already exists on personal_information.student_id\n";
    }
    echo "\n";

    // Add foreign key for student_id
    if (empty($fkStudentExists)) {
        echo "Adding foreign key: daily_time_records.student_id → personal_information.student_id...\n";
        
        DB::statement('
            ALTER TABLE daily_time_records
            ADD CONSTRAINT daily_time_records_student_id_foreign
            FOREIGN KEY (student_id) 
            REFERENCES personal_information(student_id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        ');
        
        echo "✅ Foreign key added successfully\n";
    }
    echo "\n";

    // Add foreign key for ojt_id
    if (empty($fkOjtExists)) {
        echo "Adding foreign key: daily_time_records.ojt_id → ojt_infomation.ojt_id...\n";
        
        DB::statement('
            ALTER TABLE daily_time_records
            ADD CONSTRAINT daily_time_records_ojt_id_foreign
            FOREIGN KEY (ojt_id) 
            REFERENCES ojt_infomation(ojt_id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        ');
        
        echo "✅ Foreign key added successfully\n";
    }
    echo "\n";

    echo "═══════════════════════════════════════════════════════════════\n";
    echo "STEP 3: Verifying Foreign Keys\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";

    // Verify the foreign keys were added
    $foreignKeys = DB::select("
        SELECT
            tc.table_name,
            kcu.column_name,
            ccu.table_name AS foreign_table_name,
            ccu.column_name AS foreign_column_name,
            rc.delete_rule
        FROM information_schema.table_constraints AS tc
        JOIN information_schema.key_column_usage AS kcu
            ON tc.constraint_name = kcu.constraint_name
        JOIN information_schema.constraint_column_usage AS ccu
            ON ccu.constraint_name = tc.constraint_name
        JOIN information_schema.referential_constraints AS rc
            ON rc.constraint_name = tc.constraint_name
        WHERE tc.constraint_type = 'FOREIGN KEY'
            AND tc.table_schema = 'public'
            AND tc.table_name = 'daily_time_records'
        ORDER BY kcu.column_name
    ");

    if (count($foreignKeys) >= 2) {
        echo "✅ SUCCESS! Found " . count($foreignKeys) . " foreign key(s) on daily_time_records:\n";
        echo "\n";
        
        foreach ($foreignKeys as $fk) {
            echo "  • {$fk->column_name} → {$fk->foreign_table_name}.{$fk->foreign_column_name} (ON DELETE {$fk->delete_rule})\n";
        }
        echo "\n";
        
        echo "✅ All foreign keys have been successfully added!\n";
        echo "\n";
        echo "You can now mark the foreign key verification task as complete.\n";
    } else {
        echo "⚠️  Warning: Expected at least 2 foreign keys, but found " . count($foreignKeys) . "\n";
    }

} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\n";
    echo "This might happen if:\n";
    echo "1. The tables don't exist yet\n";
    echo "2. The columns have incompatible data types\n";
    echo "3. There are orphaned records in the database\n";
    echo "\n";
    exit(1);
}

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";
