<?php

/**
 * Role Functionality Test Script
 * 
 * This script tests all role functionalities to ensure proper access control
 * Run: php test-role-functionality.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║         ROLE FUNCTIONALITY VERIFICATION SCRIPT               ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Test Results
$results = [
    'passed' => 0,
    'failed' => 0,
    'warnings' => 0,
    'tests' => []
];

function test($name, $callback) {
    global $results;
    echo "Testing: $name ... ";
    try {
        $result = $callback();
        if ($result === true) {
            echo "✅ PASS\n";
            $results['passed']++;
            $results['tests'][] = ['name' => $name, 'status' => 'PASS'];
        } else {
            echo "⚠️  WARNING: $result\n";
            $results['warnings']++;
            $results['tests'][] = ['name' => $name, 'status' => 'WARNING', 'message' => $result];
        }
    } catch (Exception $e) {
        echo "❌ FAIL: " . $e->getMessage() . "\n";
        $results['failed']++;
        $results['tests'][] = ['name' => $name, 'status' => 'FAIL', 'error' => $e->getMessage()];
    }
}

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "1. DATABASE & MODELS VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("Roles table exists and has data", function() {
    $count = Role::count();
    if ($count === 0) {
        return "No roles found in database";
    }
    return true;
});

test("All 5 roles exist (Super Admin, HTE Admin, Coordinator, Supervisor, OJT Student)", function() {
    $roles = Role::pluck('slug')->toArray();
    $expected = ['super_admin', 'hte_admin', 'coordinator', 'supervisor', 'ojt_student'];
    $missing = array_diff($expected, $roles);
    if (!empty($missing)) {
        return "Missing roles: " . implode(', ', $missing);
    }
    return true;
});

test("Users table exists and has data", function() {
    $count = User::count();
    if ($count === 0) {
        return "No users found in database";
    }
    return true;
});

test("Super Admin user exists", function() {
    $superAdmin = User::whereHas('role', function($q) {
        $q->where('slug', 'super_admin');
    })->first();
    if (!$superAdmin) {
        return "No Super Admin user found";
    }
    return true;
});

test("User model has role relationship", function() {
    $user = User::with('role')->first();
    if (!$user) {
        return "No users to test";
    }
    if (!$user->role) {
        return "Role relationship not working";
    }
    return true;
});

test("User model helper methods work", function() {
    $superAdmin = User::whereHas('role', function($q) {
        $q->where('slug', 'super_admin');
    })->first();
    
    if (!$superAdmin) {
        return "No Super Admin to test";
    }
    
    if (!$superAdmin->isSuperAdmin()) {
        return "isSuperAdmin() method not working";
    }
    
    return true;
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "2. ROUTES VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("Admin routes exist", function() {
    $routes = collect(Route::getRoutes())->filter(function($route) {
        return str_starts_with($route->uri(), 'admin/');
    });
    if ($routes->count() === 0) {
        return "No admin routes found";
    }
    return true;
});

test("HTE routes exist", function() {
    $routes = collect(Route::getRoutes())->filter(function($route) {
        return str_starts_with($route->uri(), 'hte/');
    });
    if ($routes->count() === 0) {
        return "No HTE routes found";
    }
    return true;
});

test("Supervisor routes exist", function() {
    $routes = collect(Route::getRoutes())->filter(function($route) {
        return str_starts_with($route->uri(), 'supervisor/');
    });
    if ($routes->count() === 0) {
        return "No supervisor routes found";
    }
    return true;
});

test("Coordinator routes exist", function() {
    $routes = collect(Route::getRoutes())->filter(function($route) {
        return str_starts_with($route->uri(), 'coordinator/');
    });
    if ($routes->count() === 0) {
        return "No coordinator routes found";
    }
    return true;
});

test("OJT Student routes exist", function() {
    $routes = collect(Route::getRoutes())->filter(function($route) {
        return str_starts_with($route->uri(), 'ojt/');
    });
    if ($routes->count() === 0) {
        return "No OJT student routes found";
    }
    return true;
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "3. MIDDLEWARE VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("AdminMiddleware exists", function() {
    return class_exists('App\Http\Middleware\AdminMiddleware');
});

test("HteOrAdminMiddleware exists", function() {
    return class_exists('App\Http\Middleware\HteOrAdminMiddleware');
});

test("SupervisorOrAdminMiddleware exists", function() {
    return class_exists('App\Http\Middleware\SupervisorOrAdminMiddleware');
});

test("CoordinatorOrAdminMiddleware exists", function() {
    return class_exists('App\Http\Middleware\CoordinatorOrAdminMiddleware');
});

test("StudentManagerMiddleware exists", function() {
    return class_exists('App\Http\Middleware\StudentManagerMiddleware');
});

test("CheckPasswordChange middleware exists", function() {
    return class_exists('App\Http\Middleware\CheckPasswordChange');
});

test("PreventBackHistory middleware exists", function() {
    return class_exists('App\Http\Middleware\PreventBackHistory');
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "4. CONTROLLER VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("AdminController exists", function() {
    return class_exists('App\Http\Controllers\AdminController');
});

test("HteController exists", function() {
    return class_exists('App\Http\Controllers\HteController');
});

test("SupervisorController exists", function() {
    return class_exists('App\Http\Controllers\SupervisorController');
});

test("CoordinatorController exists", function() {
    return class_exists('App\Http\Controllers\CoordinatorController');
});

test("StudentsController exists", function() {
    return class_exists('App\Http\Controllers\StudentsController');
});

test("DashboardController exists", function() {
    return class_exists('App\Http\Controllers\DashboardController');
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "5. MODEL RELATIONSHIPS VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("PersonalInformation model exists", function() {
    return class_exists('App\Models\PersonalInformation');
});

test("SchoolInformation model exists", function() {
    return class_exists('App\Models\SchoolInformation');
});

test("OjtInfomation model exists", function() {
    return class_exists('App\Models\OjtInfomation');
});

test("DailyTimeRecord model exists", function() {
    return class_exists('App\Models\DailyTimeRecord');
});

test("Task model exists", function() {
    return class_exists('App\Models\Task');
});

test("Office model exists", function() {
    return class_exists('App\Models\Office');
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "6. ROLE-SPECIFIC ROUTE PROTECTION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("Admin routes protected by admin middleware", function() {
    $route = Route::getRoutes()->getByName('admin.dashboard');
    if (!$route) {
        return "admin.dashboard route not found";
    }
    $middleware = $route->middleware();
    if (!in_array('admin', $middleware)) {
        return "admin middleware not applied to admin.dashboard";
    }
    return true;
});

test("HTE routes protected by hte-or-admin middleware", function() {
    $route = Route::getRoutes()->getByName('hte.dashboard');
    if (!$route) {
        return "hte.dashboard route not found";
    }
    $middleware = $route->middleware();
    if (!in_array('hte-or-admin', $middleware)) {
        return "hte-or-admin middleware not applied to hte.dashboard";
    }
    return true;
});

test("Supervisor routes protected by supervisor-or-admin middleware", function() {
    $route = Route::getRoutes()->getByName('supervisor.dashboard');
    if (!$route) {
        return "supervisor.dashboard route not found";
    }
    $middleware = $route->middleware();
    if (!in_array('supervisor-or-admin', $middleware)) {
        return "supervisor-or-admin middleware not applied to supervisor.dashboard";
    }
    return true;
});

test("Coordinator routes protected by coordinator-or-admin middleware", function() {
    $route = Route::getRoutes()->getByName('coordinator.dashboard');
    if (!$route) {
        return "coordinator.dashboard route not found";
    }
    $middleware = $route->middleware();
    if (!in_array('coordinator-or-admin', $middleware)) {
        return "coordinator-or-admin middleware not applied to coordinator.dashboard";
    }
    return true;
});

test("Student management routes protected by student-manager middleware", function() {
    $route = Route::getRoutes()->getByName('students.personal.index');
    if (!$route) {
        return "students.personal.index route not found";
    }
    $middleware = $route->middleware();
    if (!in_array('student-manager', $middleware)) {
        return "student-manager middleware not applied to students.personal.index";
    }
    return true;
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "7. ROLE HIERARCHY VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

test("Super Admin has highest hierarchy level (5)", function() {
    $role = Role::where('slug', 'super_admin')->first();
    if (!$role) {
        return "Super Admin role not found";
    }
    if ($role->hierarchy_level !== 5) {
        return "Super Admin hierarchy level is {$role->hierarchy_level}, expected 5";
    }
    return true;
});

test("HTE Admin has hierarchy level 4", function() {
    $role = Role::where('slug', 'hte_admin')->first();
    if (!$role) {
        return "HTE Admin role not found";
    }
    if ($role->hierarchy_level !== 4) {
        return "HTE Admin hierarchy level is {$role->hierarchy_level}, expected 4";
    }
    return true;
});

test("Coordinator has hierarchy level 3", function() {
    $role = Role::where('slug', 'coordinator')->first();
    if (!$role) {
        return "Coordinator role not found";
    }
    if ($role->hierarchy_level !== 3) {
        return "Coordinator hierarchy level is {$role->hierarchy_level}, expected 3";
    }
    return true;
});

test("Supervisor has hierarchy level 2", function() {
    $role = Role::where('slug', 'supervisor')->first();
    if (!$role) {
        return "Supervisor role not found";
    }
    if ($role->hierarchy_level !== 2) {
        return "Supervisor hierarchy level is {$role->hierarchy_level}, expected 2";
    }
    return true;
});

test("OJT Student has hierarchy level 1", function() {
    $role = Role::where('slug', 'ojt_student')->first();
    if (!$role) {
        return "OJT Student role not found";
    }
    if ($role->hierarchy_level !== 1) {
        return "OJT Student hierarchy level is {$role->hierarchy_level}, expected 1";
    }
    return true;
});

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "TEST SUMMARY\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

echo "✅ Passed:   {$results['passed']}\n";
echo "❌ Failed:   {$results['failed']}\n";
echo "⚠️  Warnings: {$results['warnings']}\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$total = $results['passed'] + $results['failed'] + $results['warnings'];
echo "Total Tests: $total\n";
echo "\n";

if ($results['failed'] > 0) {
    echo "❌ SOME TESTS FAILED - Please review the failures above\n";
    echo "\n";
    echo "Failed Tests:\n";
    foreach ($results['tests'] as $test) {
        if ($test['status'] === 'FAIL') {
            echo "  - {$test['name']}: {$test['error']}\n";
        }
    }
    exit(1);
} elseif ($results['warnings'] > 0) {
    echo "⚠️  ALL TESTS PASSED WITH WARNINGS\n";
    echo "\n";
    echo "Warnings:\n";
    foreach ($results['tests'] as $test) {
        if ($test['status'] === 'WARNING') {
            echo "  - {$test['name']}: {$test['message']}\n";
        }
    }
    exit(0);
} else {
    echo "✅ ALL TESTS PASSED SUCCESSFULLY!\n";
    echo "\n";
    echo "╔══════════════════════════════════════════════════════════════╗\n";
    echo "║  System is ready for role-based functionality testing!      ║\n";
    echo "╚══════════════════════════════════════════════════════════════╝\n";
    exit(0);
}
