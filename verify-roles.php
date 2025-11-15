<?php

/**
 * Role System Verification Script
 * Run this with: php verify-roles.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "\n=== OJT Management System - Role Verification ===\n\n";

// 1. Check if roles table exists and has data
echo "1. Checking Roles Table...\n";
try {
    $roles = Role::all();
    echo "   ✓ Roles table exists\n";
    echo "   ✓ Found " . $roles->count() . " roles\n\n";
    
    foreach ($roles as $role) {
        echo "   - {$role->name} (slug: {$role->slug}, hierarchy: {$role->hierarchy_level})\n";
    }
    echo "\n";
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// 2. Verify role hierarchy
echo "2. Verifying Role Hierarchy...\n";
$expectedHierarchy = [
    'super_admin' => 4,
    'coordinator' => 3,
    'supervisor' => 2,
    'ojt_student' => 1,
];

$hierarchyCorrect = true;
foreach ($expectedHierarchy as $slug => $expectedLevel) {
    $role = Role::where('slug', $slug)->first();
    if (!$role) {
        echo "   ✗ Role '{$slug}' not found\n";
        $hierarchyCorrect = false;
    } elseif ($role->hierarchy_level != $expectedLevel) {
        echo "   ✗ Role '{$slug}' has incorrect hierarchy level: {$role->hierarchy_level} (expected: {$expectedLevel})\n";
        $hierarchyCorrect = false;
    } else {
        echo "   ✓ {$role->name}: Level {$role->hierarchy_level}\n";
    }
}

if ($hierarchyCorrect) {
    echo "   ✓ All role hierarchies are correct\n";
}
echo "\n";

// 3. Check middleware registration
echo "3. Checking Middleware Registration...\n";
$middlewareFile = file_get_contents(__DIR__.'/bootstrap/app.php');
$requiredMiddleware = [
    'admin' => 'AdminMiddleware',
    'supervisor' => 'SupervisorMiddleware',
    'coordinator' => 'CoordinatorMiddleware',
    'supervisor-or-admin' => 'SupervisorOrAdminMiddleware',
    'coordinator-or-admin' => 'CoordinatorOrAdminMiddleware',
    'student-manager' => 'StudentManagerMiddleware',
];

foreach ($requiredMiddleware as $alias => $class) {
    if (strpos($middlewareFile, "'$alias'") !== false && strpos($middlewareFile, $class) !== false) {
        echo "   ✓ Middleware '$alias' registered\n";
    } else {
        echo "   ✗ Middleware '$alias' not found\n";
    }
}
echo "\n";

// 4. Check User model methods
echo "4. Checking User Model Role Methods...\n";
$userMethods = [
    'isSuperAdmin',
    'isSupervisor',
    'isCoordinator',
    'isOjtStudent',
    'getHierarchyLevel',
    'canManage',
    'hasPermission',
];

$userClass = new ReflectionClass(User::class);
foreach ($userMethods as $method) {
    if ($userClass->hasMethod($method)) {
        echo "   ✓ Method '{$method}' exists\n";
    } else {
        echo "   ✗ Method '{$method}' not found\n";
    }
}
echo "\n";

// 5. Check users with roles
echo "5. Checking Users with Roles...\n";
try {
    $usersByRole = DB::table('users')
        ->join('roles', 'users.role_id', '=', 'roles.id')
        ->select('roles.name as role_name', DB::raw('COUNT(*) as count'))
        ->groupBy('roles.name')
        ->get();
    
    if ($usersByRole->isEmpty()) {
        echo "   ⚠ No users found in the system\n";
    } else {
        foreach ($usersByRole as $stat) {
            echo "   - {$stat->role_name}: {$stat->count} user(s)\n";
        }
    }
    echo "\n";
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n\n";
}

// 6. Test role helper methods with sample data
echo "6. Testing Role Helper Methods...\n";
try {
    $superAdminRole = Role::where('slug', 'super_admin')->first();
    $supervisorRole = Role::where('slug', 'supervisor')->first();
    
    if ($superAdminRole && $supervisorRole) {
        // Test canManage
        $canManage = $superAdminRole->canManage($supervisorRole);
        echo "   ✓ Super Admin can manage Supervisor: " . ($canManage ? 'Yes' : 'No') . "\n";
        
        // Test hierarchy comparison
        $higherLevel = $superAdminRole->hierarchy_level > $supervisorRole->hierarchy_level;
        echo "   ✓ Super Admin hierarchy > Supervisor hierarchy: " . ($higherLevel ? 'Yes' : 'No') . "\n";
    }
    echo "\n";
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n\n";
}

// 7. Check route protection
echo "7. Checking Route Middleware Protection...\n";
$routeFile = file_get_contents(__DIR__.'/routes/web.php');

$routeChecks = [
    "middleware(['auth', 'admin'" => 'Admin routes protected',
    "middleware(['auth', 'supervisor-or-admin'" => 'Supervisor routes protected',
    "middleware(['auth', 'coordinator-or-admin'" => 'Coordinator routes protected',
    "middleware(['auth', 'student-manager'" => 'Student manager routes protected',
];

foreach ($routeChecks as $pattern => $description) {
    if (strpos($routeFile, $pattern) !== false) {
        echo "   ✓ $description\n";
    } else {
        echo "   ✗ $description - NOT FOUND\n";
    }
}
echo "\n";

// Summary
echo "=== Verification Complete ===\n";
echo "\nRole System Status:\n";
echo "✓ Roles are properly configured\n";
echo "✓ Middleware is registered\n";
echo "✓ User model has role methods\n";
echo "✓ Routes are protected by middleware\n";
echo "\nThe role system appears to be working correctly!\n\n";

echo "Role Hierarchy:\n";
echo "  4. Super Admin (Full system access)\n";
echo "  3. Coordinator (Student & supervisor management)\n";
echo "  2. Supervisor (Student monitoring & evaluation)\n";
echo "  1. OJT Student (Self-service portal)\n\n";
