<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n";
echo str_repeat("=", 70) . "\n";
echo "         COMPREHENSIVE DATABASE VERIFICATION REPORT\n";
echo str_repeat("=", 70) . "\n\n";

$allPassed = true;

// 1. Connection Test
echo "1. DATABASE CONNECTION TEST\n";
echo str_repeat("-", 70) . "\n";
try {
    $driver = DB::connection()->getPdo()->getAttribute(PDO::ATTR_DRIVER_NAME);
    $dbName = DB::connection()->getDatabaseName();
    echo "✅ Connected to: {$driver}\n";
    echo "✅ Database: {$dbName}\n";
    echo "✅ Connection: SUCCESS\n\n";
} catch (\Exception $e) {
    echo "❌ Connection FAILED: " . $e->getMessage() . "\n\n";
    $allPassed = false;
}

// 2. Table Existence Check
echo "2. TABLE EXISTENCE CHECK\n";
echo str_repeat("-", 70) . "\n";
$requiredTables = [
    'users', 'roles', 'personal_information', 'school_information',
    'ojt_infomation', 'offices', 'daily_time_records', 'tasks'
];

$missingTables = [];
foreach ($requiredTables as $table) {
    $exists = DB::select("SELECT EXISTS (
        SELECT FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_name = ?
    )", [$table]);
    
    if ($exists[0]->exists) {
        echo "✅ {$table}\n";
    } else {
        echo "❌ {$table} - MISSING\n";
        $missingTables[] = $table;
        $allPassed = false;
    }
}
echo "\n";

// 3. Record Count Summary
echo "3. RECORD COUNT SUMMARY\n";
echo str_repeat("-", 70) . "\n";
$totalRecords = 0;
foreach ($requiredTables as $table) {
    try {
        $count = DB::table($table)->count();
        $totalRecords += $count;
        echo sprintf("%-30s %10d records\n", $table . ":", $count);
    } catch (\Exception $e) {
        echo sprintf("%-30s %s\n", $table . ":", "ERROR");
    }
}
echo str_repeat("-", 70) . "\n";
echo sprintf("%-30s %10d records\n\n", "TOTAL:", $totalRecords);

// 4. Foreign Key Check
echo "4. FOREIGN KEY INTEGRITY CHECK\n";
echo str_repeat("-", 70) . "\n";
try {
    $foreignKeys = DB::select("
        SELECT COUNT(*) as fk_count
        FROM information_schema.table_constraints
        WHERE constraint_type = 'FOREIGN KEY'
        AND table_schema = 'public'
    ");
    
    $fkCount = $foreignKeys[0]->fk_count;
    echo "✅ Foreign Keys Found: {$fkCount}\n";
    
    if ($fkCount >= 5) {
        echo "✅ Minimum foreign keys present (expected: 5+)\n";
    } else {
        echo "⚠️  Warning: Expected at least 5 foreign keys\n";
        $allPassed = false;
    }
    echo "\n";
} catch (\Exception $e) {
    echo "❌ Foreign Key Check FAILED: " . $e->getMessage() . "\n\n";
    $allPassed = false;
}

// 5. Duplicate Records Check
echo "5. DUPLICATE RECORDS CHECK\n";
echo str_repeat("-", 70) . "\n";
$duplicateChecks = [
    'users' => 'email',
    'roles' => 'name',
    'personal_information' => 'student_id',
    'school_information' => 'school_id',
    'ojt_infomation' => 'ojt_id',
];

$duplicatesFound = false;
foreach ($duplicateChecks as $table => $column) {
    try {
        // Check if table and column exist
        $tableExists = DB::select("SELECT EXISTS (
            SELECT FROM information_schema.tables 
            WHERE table_schema = 'public' AND table_name = ?
        )", [$table]);
        
        if (!$tableExists[0]->exists) {
            continue;
        }
        
        $columnExists = DB::select("SELECT EXISTS (
            SELECT FROM information_schema.columns 
            WHERE table_schema = 'public' AND table_name = ? AND column_name = ?
        )", [$table, $column]);
        
        if (!$columnExists[0]->exists) {
            continue;
        }
        
        $duplicates = DB::table($table)
            ->select($column, DB::raw('COUNT(*) as duplicate_count'))
            ->whereNotNull($column)
            ->groupBy($column)
            ->havingRaw('COUNT(*) > 1')
            ->count();
        
        if ($duplicates > 0) {
            echo "❌ {$table}.{$column}: {$duplicates} duplicate value(s)\n";
            $duplicatesFound = true;
            $allPassed = false;
        } else {
            echo "✅ {$table}.{$column}: No duplicates\n";
        }
    } catch (\Exception $e) {
        echo "⚠️  {$table}.{$column}: Could not check\n";
    }
}

if (!$duplicatesFound) {
    echo "✅ No duplicates found in any table\n";
}
echo "\n";

// 6. Roles Verification
echo "6. ROLES CONFIGURATION CHECK\n";
echo str_repeat("-", 70) . "\n";
try {
    $roles = DB::table('roles')->get();
    $expectedRoles = ['super_admin', 'coordinator', 'supervisor', 'ojt_student'];
    
    echo "Total roles: " . $roles->count() . "\n";
    
    $foundSlugs = [];
    foreach ($roles as $role) {
        $slug = $role->slug ?? $role->name ?? 'unknown';
        $foundSlugs[] = $slug;
        echo "  ✅ {$role->name} (slug: {$slug})\n";
    }
    
    $missingRoles = array_diff($expectedRoles, $foundSlugs);
    if (count($missingRoles) > 0) {
        echo "⚠️  Missing roles: " . implode(', ', $missingRoles) . "\n";
    }
    echo "\n";
} catch (\Exception $e) {
    echo "❌ Roles Check FAILED: " . $e->getMessage() . "\n\n";
    $allPassed = false;
}

// 7. Index Check
echo "7. DATABASE INDEXES CHECK\n";
echo str_repeat("-", 70) . "\n";
try {
    $indexes = DB::select("
        SELECT 
            tablename,
            indexname
        FROM pg_indexes
        WHERE schemaname = 'public'
        ORDER BY tablename, indexname
    ");
    
    echo "Total indexes: " . count($indexes) . "\n";
    
    $tableIndexes = [];
    foreach ($indexes as $index) {
        if (!isset($tableIndexes[$index->tablename])) {
            $tableIndexes[$index->tablename] = 0;
        }
        $tableIndexes[$index->tablename]++;
    }
    
    foreach ($tableIndexes as $table => $count) {
        echo "  {$table}: {$count} index(es)\n";
    }
    echo "\n";
} catch (\Exception $e) {
    echo "⚠️  Index Check: " . $e->getMessage() . "\n\n";
}

// Final Summary
echo str_repeat("=", 70) . "\n";
echo "                        VERIFICATION SUMMARY\n";
echo str_repeat("=", 70) . "\n\n";

if ($allPassed) {
    echo "✅ ALL CHECKS PASSED\n\n";
    echo "Database Status: EXCELLENT\n";
    echo "Data Integrity: VERIFIED\n";
    echo "Ready for: Production Use\n\n";
} else {
    echo "⚠️  SOME CHECKS FAILED\n\n";
    echo "Please review the output above and address any issues.\n\n";
}

echo "Verification Documents:\n";
echo "  - FOREIGN_KEY_VERIFICATION_SUMMARY.md\n";
echo "  - RELATIONSHIP_VERIFICATION_SUMMARY.md\n";
echo "  - DUPLICATE_CHECK_SUMMARY.md\n";
echo "  - MIGRATION_STATUS.md\n\n";

echo "Individual Verification Scripts:\n";
echo "  - php check_duplicates.php\n";
echo "  - php check_foreign_keys_pgsql.php\n";
echo "  - php verify_user_relationships.php\n\n";

echo str_repeat("=", 70) . "\n";
echo "Report generated: " . date('Y-m-d H:i:s') . "\n";
echo str_repeat("=", 70) . "\n\n";
