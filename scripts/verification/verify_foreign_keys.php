<?php

/**
 * Foreign Key Verification Script
 * 
 * This script verifies that all foreign key constraints are intact
 * in the PostgreSQL database after migration from MySQL.
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║         FOREIGN KEY INTEGRITY VERIFICATION                     ║\n";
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
    echo "   Please switch to PostgreSQL in your .env file.\n";
    echo "\n";
    exit(1);
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 1: Checking Foreign Key Constraints in Database Schema\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Query to get all foreign key constraints in PostgreSQL
$foreignKeys = DB::select("
    SELECT
        tc.table_name,
        kcu.column_name,
        ccu.table_name AS foreign_table_name,
        ccu.column_name AS foreign_column_name,
        tc.constraint_name,
        rc.update_rule,
        rc.delete_rule
    FROM information_schema.table_constraints AS tc
    JOIN information_schema.key_column_usage AS kcu
        ON tc.constraint_name = kcu.constraint_name
        AND tc.table_schema = kcu.table_schema
    JOIN information_schema.constraint_column_usage AS ccu
        ON ccu.constraint_name = tc.constraint_name
        AND ccu.table_schema = tc.table_schema
    JOIN information_schema.referential_constraints AS rc
        ON rc.constraint_name = tc.constraint_name
        AND rc.constraint_schema = tc.table_schema
    WHERE tc.constraint_type = 'FOREIGN KEY'
        AND tc.table_schema = 'public'
    ORDER BY tc.table_name, kcu.column_name
");

if (empty($foreignKeys)) {
    echo "❌ NO FOREIGN KEYS FOUND!\n";
    echo "   This indicates that foreign key constraints were not created.\n";
    echo "\n";
} else {
    echo "✅ Found " . count($foreignKeys) . " foreign key constraint(s)\n";
    echo "\n";
    
    echo "Foreign Key Details:\n";
    echo str_repeat("─", 120) . "\n";
    printf("%-25s %-20s %-25s %-20s %-15s %-15s\n", 
        "Table", "Column", "References Table", "References Column", "On Update", "On Delete");
    echo str_repeat("─", 120) . "\n";
    
    foreach ($foreignKeys as $fk) {
        printf("%-25s %-20s %-25s %-20s %-15s %-15s\n",
            $fk->table_name,
            $fk->column_name,
            $fk->foreign_table_name,
            $fk->foreign_column_name,
            $fk->update_rule,
            $fk->delete_rule
        );
    }
    echo str_repeat("─", 120) . "\n";
    echo "\n";
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 2: Verifying Expected Foreign Key Relationships\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Define expected foreign key relationships based on the application schema
$expectedForeignKeys = [
    [
        'table' => 'school_information',
        'column' => 'student_id',
        'references_table' => 'personal_information',
        'references_column' => 'student_id',
        'description' => 'School info links to personal info'
    ],
    [
        'table' => 'ojt_infomation',
        'column' => 'student_id',
        'references_table' => 'personal_information',
        'references_column' => 'student_id',
        'description' => 'OJT info links to personal info'
    ],
    [
        'table' => 'daily_time_records',
        'column' => 'student_id',
        'references_table' => 'personal_information',
        'references_column' => 'student_id',
        'description' => 'Daily time records link to personal info'
    ],
    [
        'table' => 'daily_time_records',
        'column' => 'ojt_id',
        'references_table' => 'ojt_infomation',
        'references_column' => 'ojt_id',
        'description' => 'Daily time records link to OJT info'
    ],
    [
        'table' => 'users',
        'column' => 'role_id',
        'references_table' => 'roles',
        'references_column' => 'id',
        'description' => 'Users link to roles'
    ]
];

$allPassed = true;

foreach ($expectedForeignKeys as $expected) {
    $found = false;
    
    foreach ($foreignKeys as $fk) {
        if ($fk->table_name === $expected['table'] &&
            $fk->column_name === $expected['column'] &&
            $fk->foreign_table_name === $expected['references_table'] &&
            $fk->foreign_column_name === $expected['references_column']) {
            $found = true;
            break;
        }
    }
    
    if ($found) {
        echo "✅ {$expected['table']}.{$expected['column']} → {$expected['references_table']}.{$expected['references_column']}\n";
        echo "   {$expected['description']}\n";
    } else {
        echo "❌ MISSING: {$expected['table']}.{$expected['column']} → {$expected['references_table']}.{$expected['references_column']}\n";
        echo "   {$expected['description']}\n";
        $allPassed = false;
    }
    echo "\n";
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 3: Testing Foreign Key Integrity with Sample Data\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Test 1: Verify referential integrity - check for orphaned records
echo "Test 1: Checking for orphaned records in school_information\n";
$orphanedSchool = DB::select("
    SELECT si.id, si.student_id
    FROM school_information si
    LEFT JOIN personal_information pi ON si.student_id = pi.student_id
    WHERE pi.student_id IS NULL
    LIMIT 5
");

if (empty($orphanedSchool)) {
    echo "✅ No orphaned records found in school_information\n";
} else {
    echo "❌ Found " . count($orphanedSchool) . " orphaned record(s) in school_information\n";
    foreach ($orphanedSchool as $record) {
        echo "   - ID: {$record->id}, Student ID: {$record->student_id}\n";
    }
    $allPassed = false;
}
echo "\n";

echo "Test 2: Checking for orphaned records in ojt_infomation\n";
$orphanedOjt = DB::select("
    SELECT oi.id, oi.student_id
    FROM ojt_infomation oi
    LEFT JOIN personal_information pi ON oi.student_id = pi.student_id
    WHERE pi.student_id IS NULL
    LIMIT 5
");

if (empty($orphanedOjt)) {
    echo "✅ No orphaned records found in ojt_infomation\n";
} else {
    echo "❌ Found " . count($orphanedOjt) . " orphaned record(s) in ojt_infomation\n";
    foreach ($orphanedOjt as $record) {
        echo "   - ID: {$record->id}, Student ID: {$record->student_id}\n";
    }
    $allPassed = false;
}
echo "\n";

echo "Test 3: Checking for orphaned records in daily_time_records\n";
$orphanedDtr = DB::select("
    SELECT dtr.id, dtr.student_id
    FROM daily_time_records dtr
    LEFT JOIN personal_information pi ON dtr.student_id = pi.student_id
    WHERE pi.student_id IS NULL
    LIMIT 5
");

if (empty($orphanedDtr)) {
    echo "✅ No orphaned records found in daily_time_records\n";
} else {
    echo "❌ Found " . count($orphanedDtr) . " orphaned record(s) in daily_time_records\n";
    foreach ($orphanedDtr as $record) {
        echo "   - ID: {$record->id}, Student ID: {$record->student_id}\n";
    }
    $allPassed = false;
}
echo "\n";

echo "Test 4: Checking for orphaned records in users (role_id)\n";
$orphanedUsers = DB::select("
    SELECT u.id, u.name, u.role_id
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE u.role_id IS NOT NULL AND r.id IS NULL
    LIMIT 5
");

if (empty($orphanedUsers)) {
    echo "✅ No orphaned records found in users\n";
} else {
    echo "❌ Found " . count($orphanedUsers) . " orphaned record(s) in users\n";
    foreach ($orphanedUsers as $record) {
        echo "   - ID: {$record->id}, Name: {$record->name}, Role ID: {$record->role_id}\n";
    }
    $allPassed = false;
}
echo "\n";

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 4: Testing Cascade Behavior (Read-Only Test)\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

echo "Checking cascade rules for foreign keys:\n";
foreach ($foreignKeys as $fk) {
    $cascadeInfo = "";
    if ($fk->delete_rule === 'CASCADE') {
        $cascadeInfo = "⚠️  DELETE CASCADE enabled";
    } elseif ($fk->delete_rule === 'SET NULL') {
        $cascadeInfo = "ℹ️  DELETE SET NULL enabled";
    } elseif ($fk->delete_rule === 'RESTRICT' || $fk->delete_rule === 'NO ACTION') {
        $cascadeInfo = "✅ DELETE RESTRICTED (safe)";
    }
    
    echo "  {$fk->table_name}.{$fk->column_name}: {$cascadeInfo}\n";
}
echo "\n";

echo "═══════════════════════════════════════════════════════════════\n";
echo "FINAL SUMMARY\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

if ($allPassed && !empty($foreignKeys)) {
    echo "✅ ALL FOREIGN KEY INTEGRITY CHECKS PASSED!\n";
    echo "\n";
    echo "Summary:\n";
    echo "  • Found " . count($foreignKeys) . " foreign key constraint(s)\n";
    echo "  • All expected foreign keys are present\n";
    echo "  • No orphaned records detected\n";
    echo "  • Referential integrity is intact\n";
    echo "\n";
    echo "✅ Foreign keys are intact and working correctly.\n";
} else {
    echo "❌ FOREIGN KEY INTEGRITY ISSUES DETECTED!\n";
    echo "\n";
    if (empty($foreignKeys)) {
        echo "CRITICAL: No foreign key constraints found in the database.\n";
        echo "This means the migration did not create foreign key constraints.\n";
        echo "\n";
        echo "Recommended Actions:\n";
        echo "1. Check your migration files for foreign key definitions\n";
        echo "2. Ensure migrations were run successfully\n";
        echo "3. Consider re-running migrations with: php artisan migrate:fresh\n";
    } else {
        echo "Issues found:\n";
        echo "  • Some expected foreign keys may be missing\n";
        echo "  • Orphaned records detected in one or more tables\n";
        echo "\n";
        echo "Recommended Actions:\n";
        echo "1. Review the detailed output above\n";
        echo "2. Clean up orphaned records\n";
        echo "3. Add missing foreign key constraints\n";
    }
}

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";
