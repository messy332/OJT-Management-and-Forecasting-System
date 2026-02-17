<?php

/**
 * Supabase Database Setup Script
 * 
 * This script will:
 * 1. Test connection to Supabase PostgreSQL
 * 2. Run all Laravel migrations
 * 3. Verify tables were created
 * 4. Check foreign keys
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Artisan;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║         SUPABASE DATABASE SETUP & MIGRATION                    ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Configure PostgreSQL connection
echo "Step 1: Configuring PostgreSQL connection...\n";
echo "─────────────────────────────────────────────────────────────────\n";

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

Config::set('database.connections.pgsql_setup', $pgConfig);
Config::set('database.default', 'pgsql_setup');

echo "Host: {$pgConfig['host']}\n";
echo "Database: {$pgConfig['database']}\n";
echo "Username: {$pgConfig['username']}\n";
echo "\n";

// Test connection
echo "Step 2: Testing database connection...\n";
echo "─────────────────────────────────────────────────────────────────\n";

try {
    $pdo = DB::connection()->getPdo();
    $version = DB::select("SELECT version()")[0]->version;
    
    echo "✅ Connection successful!\n";
    echo "PostgreSQL Version: " . substr($version, 0, 50) . "...\n";
    echo "\n";
    
} catch (Exception $e) {
    echo "❌ Connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\n";
    echo "Please check:\n";
    echo "1. Internet connection is active\n";
    echo "2. Supabase project is active\n";
    echo "3. Credentials are correct\n";
    echo "4. pdo_pgsql extension is enabled\n";
    echo "\n";
    exit(1);
}

// Check current tables
echo "Step 3: Checking existing tables...\n";
echo "─────────────────────────────────────────────────────────────────\n";

try {
    $tables = DB::select("
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_type = 'BASE TABLE'
        ORDER BY table_name
    ");
    
    if (empty($tables)) {
        echo "⚠️  No tables found in database (this is expected for a new setup)\n";
    } else {
        echo "Found " . count($tables) . " existing table(s):\n";
        foreach ($tables as $table) {
            echo "  • {$table->table_name}\n";
        }
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "⚠️  Could not check tables: " . $e->getMessage() . "\n";
    echo "\n";
}

// Run migrations
echo "Step 4: Running Laravel migrations...\n";
echo "─────────────────────────────────────────────────────────────────\n";
echo "This may take a few minutes...\n";
echo "\n";

try {
    // Run migrations
    Artisan::call('migrate', [
        '--force' => true,
        '--database' => 'pgsql_setup'
    ]);
    
    $output = Artisan::output();
    echo $output;
    
    echo "✅ Migrations completed!\n";
    echo "\n";
    
} catch (Exception $e) {
    echo "❌ Migration failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\n";
    exit(1);
}

// Verify tables were created
echo "Step 5: Verifying tables were created...\n";
echo "─────────────────────────────────────────────────────────────────\n";

try {
    $tables = DB::select("
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_type = 'BASE TABLE'
        ORDER BY table_name
    ");
    
    echo "✅ Found " . count($tables) . " table(s):\n";
    foreach ($tables as $table) {
        echo "  • {$table->table_name}\n";
    }
    echo "\n";
    
    // Check for expected tables
    $expectedTables = [
        'migrations',
        'roles',
        'users',
        'personal_information',
        'school_information',
        'ojt_infomation',
        'daily_time_records',
        'offices',
        'tasks',
        'announcements',
        'cache',
        'cache_locks',
        'sessions'
    ];
    
    $tableNames = array_map(fn($t) => $t->table_name, $tables);
    $missingTables = array_diff($expectedTables, $tableNames);
    
    if (empty($missingTables)) {
        echo "✅ All expected tables are present!\n";
    } else {
        echo "⚠️  Some expected tables are missing:\n";
        foreach ($missingTables as $missing) {
            echo "  • $missing\n";
        }
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "❌ Could not verify tables: " . $e->getMessage() . "\n";
    echo "\n";
}

// Check foreign keys
echo "Step 6: Checking foreign key constraints...\n";
echo "─────────────────────────────────────────────────────────────────\n";

try {
    $foreignKeys = DB::select("
        SELECT
            tc.table_name,
            kcu.column_name,
            ccu.table_name AS foreign_table_name,
            ccu.column_name AS foreign_column_name
        FROM information_schema.table_constraints AS tc
        JOIN information_schema.key_column_usage AS kcu
            ON tc.constraint_name = kcu.constraint_name
        JOIN information_schema.constraint_column_usage AS ccu
            ON ccu.constraint_name = tc.constraint_name
        WHERE tc.constraint_type = 'FOREIGN KEY'
            AND tc.table_schema = 'public'
        ORDER BY tc.table_name
    ");
    
    if (empty($foreignKeys)) {
        echo "⚠️  No foreign keys found!\n";
        echo "This means foreign key migrations may not have run.\n";
        echo "\n";
    } else {
        echo "✅ Found " . count($foreignKeys) . " foreign key constraint(s):\n";
        foreach ($foreignKeys as $fk) {
            echo "  • {$fk->table_name}.{$fk->column_name} → {$fk->foreign_table_name}.{$fk->foreign_column_name}\n";
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "⚠️  Could not check foreign keys: " . $e->getMessage() . "\n";
    echo "\n";
}

// Check migration status
echo "Step 7: Checking migration status...\n";
echo "─────────────────────────────────────────────────────────────────\n";

try {
    $migrations = DB::select("SELECT migration, batch FROM migrations ORDER BY batch, id");
    
    echo "Total migrations run: " . count($migrations) . "\n";
    echo "\n";
    
    // Check for foreign key migrations
    $fkMigrations = array_filter($migrations, function($m) {
        return strpos($m->migration, 'foreign') !== false;
    });
    
    if (empty($fkMigrations)) {
        echo "⚠️  No foreign key migrations found in migration history\n";
        echo "Foreign key migrations may need to be run separately.\n";
    } else {
        echo "✅ Foreign key migrations found:\n";
        foreach ($fkMigrations as $m) {
            echo "  • {$m->migration} (batch {$m->batch})\n";
        }
    }
    echo "\n";
    
} catch (Exception $e) {
    echo "⚠️  Could not check migration status: " . $e->getMessage() . "\n";
    echo "\n";
}

// Summary
echo "═══════════════════════════════════════════════════════════════\n";
echo "SETUP SUMMARY\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

try {
    $tableCount = DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE'")[0]->count;
    $fkCount = DB::select("SELECT COUNT(*) as count FROM information_schema.table_constraints WHERE constraint_type = 'FOREIGN KEY' AND table_schema = 'public'")[0]->count;
    
    echo "✅ Database connection: Working\n";
    echo "✅ Tables created: $tableCount\n";
    echo "✅ Foreign keys: $fkCount\n";
    echo "\n";
    
    if ($tableCount > 0 && $fkCount >= 5) {
        echo "🎉 SUCCESS! Your Supabase database is ready!\n";
        echo "\n";
        echo "Next steps:\n";
        echo "1. Import data from MySQL (if you have existing data)\n";
        echo "   Run: php complete_migration_verification.php\n";
        echo "\n";
        echo "2. Or seed fresh test data:\n";
        echo "   Run: php artisan db:seed\n";
        echo "\n";
        echo "3. Update your .env file to use PostgreSQL:\n";
        echo "   DB_CONNECTION=pgsql\n";
        echo "   DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co\n";
        echo "   DB_PORT=5432\n";
        echo "   DB_DATABASE=postgres\n";
        echo "   DB_USERNAME=postgres.pwwbocrcjkhlqzkxytks\n";
        echo "   DB_PASSWORD=Parminder#1010\n";
        echo "   DB_SSLMODE=require\n";
        echo "\n";
    } else {
        echo "⚠️  Setup incomplete!\n";
        echo "\n";
        if ($tableCount == 0) {
            echo "Issue: No tables were created\n";
            echo "Solution: Check migration errors above\n";
        }
        if ($fkCount < 5) {
            echo "Issue: Foreign keys are missing ($fkCount found, expected at least 5)\n";
            echo "Solution: Run foreign key migrations manually\n";
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "⚠️  Could not generate summary: " . $e->getMessage() . "\n";
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";
