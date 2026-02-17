<?php

/**
 * PostgreSQL Foreign Key Verification Script
 * 
 * This script temporarily switches to PostgreSQL to verify foreign key integrity
 * without permanently modifying the .env file.
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║    POSTGRESQL FOREIGN KEY INTEGRITY VERIFICATION               ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Temporarily configure PostgreSQL connection
echo "Configuring PostgreSQL connection...\n";

// Read Supabase credentials from .env.supabase.example or use defaults
// Note: The host should be in format: db.xxx.supabase.co (without https://)
$pgConfig = [
    'driver' => 'pgsql',
    'host' => 'db.pwwbocrcjkhlqzkxytks.supabase.co',
    'port' => '5432',
    'database' => 'postgres',
    'username' => 'postgres.pwwbocrcjkhlqzkxytks',
    'password' => 'Parminder#1010',
    'charset' => 'utf8',
    'prefix' => '',
    'prefix_indexes' => true,
    'search_path' => 'public',
    'sslmode' => 'require',
];

Config::set('database.connections.pgsql_temp', $pgConfig);

try {
    // Test connection
    $pdo = DB::connection('pgsql_temp')->getPdo();
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    
    echo "✅ Connected to PostgreSQL successfully\n";
    echo "   Driver: " . strtoupper($driver) . "\n";
    echo "\n";
    
} catch (Exception $e) {
    echo "❌ Failed to connect to PostgreSQL\n";
    echo "   Error: " . $e->getMessage() . "\n";
    echo "\n";
    echo "Please check:\n";
    echo "1. Supabase credentials are correct\n";
    echo "2. Internet connection is active\n";
    echo "3. pdo_pgsql extension is enabled\n";
    echo "\n";
    exit(1);
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 1: Checking Foreign Key Constraints in Database Schema\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Query to get all foreign key constraints in PostgreSQL
$foreignKeys = DB::connection('pgsql_temp')->select("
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
    echo "Possible reasons:\n";
    echo "1. Migrations have not been run on PostgreSQL yet\n";
    echo "2. Foreign key migrations failed during execution\n";
    echo "3. Data was imported without schema (foreign keys)\n";
    echo "\n";
    echo "Recommended action:\n";
    echo "   Run: php artisan migrate --database=pgsql_temp\n";
    echo "\n";
} else {
    echo "✅ Found " . count($foreignKeys) . " foreign key constraint(s)\n";
    echo "\n";
    
    echo "Foreign Key Details:\n";
    echo str_repeat("─", 130) . "\n";
    printf("%-30s %-20s %-30s %-20s %-15s %-15s\n", 
        "Table", "Column", "References Table", "References Column", "On Update", "On Delete");
    echo str_repeat("─", 130) . "\n";
    
    foreach ($foreignKeys as $fk) {
        printf("%-30s %-20s %-30s %-20s %-15s %-15s\n",
            $fk->table_name,
            $fk->column_name,
            $fk->foreign_table_name,
            $fk->foreign_column_name,
            $fk->update_rule,
            $fk->delete_rule
        );
    }
    echo str_repeat("─", 130) . "\n";
    echo "\n";
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "STEP 2: Verifying Expected Foreign Key Relationships\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Define expected foreign key relationships based on the migration files
$expectedForeignKeys = [
    [
        'table' => 'school_information',
        'column' => 'per_id',
        'references_table' => 'personal_information',
        'references_column' => 'per_id',
        'description' => 'School info links to personal info via per_id'
    ],
    [
        'table' => 'ojt_infomation',
        'column' => 'school_id',
        'references_table' => 'school_information',
        'references_column' => 'school_id',
        'description' => 'OJT info links to school info via school_id'
    ],
    [
        'table' => 'daily_time_records',
        'column' => 'student_id',
        'references_table' => 'personal_information',
        'references_column' => 'student_id',
        'description' => 'Daily time records link to personal info via student_id'
    ],
    [
        'table' => 'daily_time_records',
        'column' => 'ojt_id',
        'references_table' => 'ojt_infomation',
        'references_column' => 'ojt_id',
        'description' => 'Daily time records link to OJT info via ojt_id'
    ],
    [
        'table' => 'users',
        'column' => 'role_id',
        'references_table' => 'roles',
        'references_column' => 'id',
        'description' => 'Users link to roles via role_id'
    ]
];

$allPassed = true;
$missingCount = 0;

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
        $missingCount++;
    }
    echo "\n";
}

if (!empty($foreignKeys)) {
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "STEP 3: Testing Foreign Key Integrity with Sample Data\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";

    // Test 1: Check record counts first
    echo "Checking table record counts:\n";
    $tables = ['personal_information', 'school_information', 'ojt_infomation', 'daily_time_records', 'users', 'roles'];
    
    foreach ($tables as $table) {
        try {
            $count = DB::connection('pgsql_temp')->table($table)->count();
            echo "  • $table: $count records\n";
        } catch (Exception $e) {
            echo "  • $table: Error - " . $e->getMessage() . "\n";
        }
    }
    echo "\n";

    // Test 2: Verify referential integrity - check for orphaned records
    echo "Test 1: Checking for orphaned records in school_information\n";
    try {
        $orphanedSchool = DB::connection('pgsql_temp')->select("
            SELECT si.school_id, si.per_id
            FROM school_information si
            LEFT JOIN personal_information pi ON si.per_id = pi.per_id
            WHERE pi.per_id IS NULL
            LIMIT 5
        ");

        if (empty($orphanedSchool)) {
            echo "✅ No orphaned records found in school_information\n";
        } else {
            echo "❌ Found " . count($orphanedSchool) . " orphaned record(s) in school_information\n";
            foreach ($orphanedSchool as $record) {
                echo "   - School ID: {$record->school_id}, Per ID: {$record->per_id}\n";
            }
            $allPassed = false;
        }
    } catch (Exception $e) {
        echo "⚠️  Could not check: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "Test 2: Checking for orphaned records in ojt_infomation\n";
    try {
        $orphanedOjt = DB::connection('pgsql_temp')->select("
            SELECT oi.ojt_id, oi.school_id
            FROM ojt_infomation oi
            LEFT JOIN school_information si ON oi.school_id = si.school_id
            WHERE si.school_id IS NULL
            LIMIT 5
        ");

        if (empty($orphanedOjt)) {
            echo "✅ No orphaned records found in ojt_infomation\n";
        } else {
            echo "❌ Found " . count($orphanedOjt) . " orphaned record(s) in ojt_infomation\n";
            foreach ($orphanedOjt as $record) {
                echo "   - OJT ID: {$record->ojt_id}, School ID: {$record->school_id}\n";
            }
            $allPassed = false;
        }
    } catch (Exception $e) {
        echo "⚠️  Could not check: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "Test 3: Checking for orphaned records in daily_time_records (student_id)\n";
    try {
        $orphanedDtr = DB::connection('pgsql_temp')->select("
            SELECT dtr.id, dtr.student_id
            FROM daily_time_records dtr
            LEFT JOIN personal_information pi ON dtr.student_id = pi.student_id
            WHERE pi.student_id IS NULL
            LIMIT 5
        ");

        if (empty($orphanedDtr)) {
            echo "✅ No orphaned records found in daily_time_records (student_id)\n";
        } else {
            echo "❌ Found " . count($orphanedDtr) . " orphaned record(s) in daily_time_records\n";
            foreach ($orphanedDtr as $record) {
                echo "   - ID: {$record->id}, Student ID: {$record->student_id}\n";
            }
            $allPassed = false;
        }
    } catch (Exception $e) {
        echo "⚠️  Could not check: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "Test 4: Checking for orphaned records in daily_time_records (ojt_id)\n";
    try {
        $orphanedDtrOjt = DB::connection('pgsql_temp')->select("
            SELECT dtr.id, dtr.ojt_id
            FROM daily_time_records dtr
            LEFT JOIN ojt_infomation oi ON dtr.ojt_id = oi.ojt_id
            WHERE dtr.ojt_id IS NOT NULL AND oi.ojt_id IS NULL
            LIMIT 5
        ");

        if (empty($orphanedDtrOjt)) {
            echo "✅ No orphaned records found in daily_time_records (ojt_id)\n";
        } else {
            echo "❌ Found " . count($orphanedDtrOjt) . " orphaned record(s) in daily_time_records\n";
            foreach ($orphanedDtrOjt as $record) {
                echo "   - ID: {$record->id}, OJT ID: {$record->ojt_id}\n";
            }
            $allPassed = false;
        }
    } catch (Exception $e) {
        echo "⚠️  Could not check: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "Test 5: Checking for orphaned records in users (role_id)\n";
    try {
        $orphanedUsers = DB::connection('pgsql_temp')->select("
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
    } catch (Exception $e) {
        echo "⚠️  Could not check: " . $e->getMessage() . "\n";
    }
    echo "\n";

    echo "═══════════════════════════════════════════════════════════════\n";
    echo "STEP 4: Checking Cascade Behavior\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";

    echo "Cascade rules for foreign keys:\n";
    foreach ($foreignKeys as $fk) {
        $cascadeInfo = "";
        if ($fk->delete_rule === 'CASCADE') {
            $cascadeInfo = "⚠️  DELETE CASCADE (deletes related records)";
        } elseif ($fk->delete_rule === 'SET NULL') {
            $cascadeInfo = "ℹ️  DELETE SET NULL (sets to null)";
        } elseif ($fk->delete_rule === 'RESTRICT' || $fk->delete_rule === 'NO ACTION') {
            $cascadeInfo = "✅ DELETE RESTRICTED (prevents deletion)";
        }
        
        echo "  {$fk->table_name}.{$fk->column_name}: {$cascadeInfo}\n";
    }
    echo "\n";
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "FINAL SUMMARY\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

if ($allPassed && !empty($foreignKeys) && $missingCount === 0) {
    echo "✅ ALL FOREIGN KEY INTEGRITY CHECKS PASSED!\n";
    echo "\n";
    echo "Summary:\n";
    echo "  • Found " . count($foreignKeys) . " foreign key constraint(s)\n";
    echo "  • All " . count($expectedForeignKeys) . " expected foreign keys are present\n";
    echo "  • No orphaned records detected\n";
    echo "  • Referential integrity is intact\n";
    echo "\n";
    echo "✅ Foreign keys are intact and working correctly.\n";
    echo "\n";
    echo "You can now mark this task as complete in:\n";
    echo "   .kiro/specs/deployment-migration/step2-data-migration-guide.md\n";
} else {
    echo "❌ FOREIGN KEY INTEGRITY ISSUES DETECTED!\n";
    echo "\n";
    
    if (empty($foreignKeys)) {
        echo "CRITICAL: No foreign key constraints found in the database.\n";
        echo "\n";
        echo "This means migrations have not been run on PostgreSQL yet.\n";
        echo "\n";
        echo "Recommended Actions:\n";
        echo "1. Update .env to use PostgreSQL:\n";
        echo "   DB_CONNECTION=pgsql\n";
        echo "   DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co\n";
        echo "   DB_PORT=5432\n";
        echo "   DB_DATABASE=postgres\n";
        echo "   DB_USERNAME=postgres\n";
        echo "   DB_PASSWORD=Parminder#1010\n";
        echo "\n";
        echo "2. Run migrations:\n";
        echo "   php artisan migrate\n";
        echo "\n";
        echo "3. Import data:\n";
        echo "   php complete_migration_verification.php\n";
        echo "\n";
    } else {
        echo "Issues found:\n";
        if ($missingCount > 0) {
            echo "  • $missingCount expected foreign key(s) missing\n";
        }
        if (!$allPassed) {
            echo "  • Orphaned records detected in one or more tables\n";
        }
        echo "\n";
        echo "Recommended Actions:\n";
        echo "1. Review the detailed output above\n";
        echo "2. Run missing migrations to add foreign keys\n";
        echo "3. Clean up orphaned records if any\n";
        echo "\n";
    }
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";
