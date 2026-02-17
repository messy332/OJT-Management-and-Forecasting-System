<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Checking Roles Table for Duplicates ===\n\n";

// Get all roles
$roles = DB::table('roles')->get();

echo "Total roles: " . $roles->count() . "\n\n";

// Display all roles
echo "All roles:\n";
echo str_repeat("-", 60) . "\n";
foreach ($roles as $role) {
    $columns = get_object_vars($role);
    echo "ID: {$role->id}\n";
    foreach ($columns as $key => $value) {
        if ($key !== 'id') {
            echo "  {$key}: {$value}\n";
        }
    }
    echo "\n";
}

// Check for duplicate IDs
$idCounts = [];
foreach ($roles as $role) {
    if (!isset($idCounts[$role->id])) {
        $idCounts[$role->id] = 0;
    }
    $idCounts[$role->id]++;
}

$duplicateIds = array_filter($idCounts, function($count) {
    return $count > 1;
});

if (count($duplicateIds) > 0) {
    echo "❌ Found duplicate IDs:\n";
    foreach ($duplicateIds as $id => $count) {
        echo "  ID {$id} appears {$count} times\n";
    }
} else {
    echo "✅ No duplicate IDs found\n";
}

// Check for duplicate role names (if column exists)
$firstRole = $roles->first();
if ($firstRole) {
    $columns = get_object_vars($firstRole);
    $nameColumn = null;
    
    if (isset($columns['role_name'])) {
        $nameColumn = 'role_name';
    } elseif (isset($columns['name'])) {
        $nameColumn = 'name';
    }
    
    if ($nameColumn) {
        $nameCounts = [];
        foreach ($roles as $role) {
            $name = $role->$nameColumn;
            if (!isset($nameCounts[$name])) {
                $nameCounts[$name] = 0;
            }
            $nameCounts[$name]++;
        }
        
        $duplicateNames = array_filter($nameCounts, function($count) {
            return $count > 1;
        });
        
        if (count($duplicateNames) > 0) {
            echo "\n❌ Found duplicate role names:\n";
            foreach ($duplicateNames as $name => $count) {
                echo "  '{$name}' appears {$count} times\n";
            }
        } else {
            echo "\n✅ No duplicate role names found\n";
        }
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
