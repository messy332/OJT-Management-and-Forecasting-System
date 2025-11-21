<?php

/**
 * Role Routes and Functionality Test Script
 * This script checks all routes and their middleware configurations
 * Run: php test_role_routes.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Route;

echo "===========================================\n";
echo "ROLE ROUTES AND FUNCTIONALITY AUDIT\n";
echo "===========================================\n\n";

// Define expected routes per role
$roleRoutes = [
    'super_admin' => [
        'dashboard' => 'admin.dashboard',
        'users' => 'admin.users',
        'students' => 'students.personal.index',
        'offices' => 'admin.offices',
        'attendance' => 'admin.attendance',
        'tasks' => 'admin.tasks',
        'evaluations' => 'admin.evaluations',
        'feedback' => 'admin.ojt.feedback',
        'announcements' => 'announcements.index',
    ],
    'hte_admin' => [
        'dashboard' => 'hte.dashboard',
        'users' => 'hte.users',
        'students' => 'students.personal.index',
        'offices' => 'hte.offices',
        'attendance' => 'hte.attendance',
        'tasks' => 'hte.tasks',
        'evaluations' => 'hte.evaluations',
        'feedback' => 'hte.ojt.feedback',
        'announcements' => 'announcements.index',
    ],
    'supervisor' => [
        'dashboard' => 'supervisor.dashboard',
        'students' => 'supervisor.students',
        'attendance' => 'supervisor.attendance',
        'tasks' => 'supervisor.tasks',
        'evaluations' => 'supervisor.evaluations',
        'feedback' => 'supervisor.ojt.feedback',
        'announcements' => 'announcements.index',
    ],
    'coordinator' => [
        'dashboard' => 'coordinator.dashboard',
        'students' => 'students.personal.index',
        'offices' => 'coordinator.offices',
        'attendance' => 'coordinator.attendance',
        'tasks' => 'coordinator.tasks',
        'feedback' => 'coordinator.ojt.feedback',
        'announcements' => 'announcements.index',
    ],
    'ojt_student' => [
        'dashboard' => 'ojt.dashboard',
        'profile' => 'ojt.profile.show',
        'attendance' => 'ojt.attendance',
        'tasks' => 'ojt.tasks',
        'evaluation' => 'ojt.evaluation',
        'feedback' => 'ojt.feedback',
        'announcements' => 'announcements.index',
    ],
];

// Check if routes exist
echo "1. CHECKING ROUTE EXISTENCE\n";
echo "-------------------------------------------\n";

$allRoutes = Route::getRoutes();
$routeNames = [];
foreach ($allRoutes as $route) {
    if ($route->getName()) {
        $routeNames[] = $route->getName();
    }
}

foreach ($roleRoutes as $role => $routes) {
    echo "\n" . strtoupper($role) . ":\n";
    foreach ($routes as $feature => $routeName) {
        $exists = in_array($routeName, $routeNames);
        $status = $exists ? '✓' : '✗';
        echo "  {$status} {$feature}: {$routeName}\n";
    }
}

// Check middleware configuration
echo "\n\n2. CHECKING MIDDLEWARE CONFIGURATION\n";
echo "-------------------------------------------\n";

$middlewareMap = [
    'admin' => ['auth', 'admin', 'prevent-back-history', 'check-password-change'],
    'hte-or-admin' => ['auth', 'hte-or-admin', 'prevent-back-history', 'check-password-change'],
    'supervisor-or-admin' => ['auth', 'supervisor-or-admin', 'prevent-back-history', 'check-password-change'],
    'coordinator-or-admin' => ['auth', 'coordinator-or-admin', 'prevent-back-history', 'check-password-change'],
    'student-manager' => ['auth', 'student-manager', 'prevent-back-history', 'check-password-change'],
];

foreach ($allRoutes as $route) {
    $name = $route->getName();
    if (!$name) continue;
    
    $middleware = $route->middleware();
    
    // Check admin routes
    if (str_starts_with($name, 'admin.')) {
        $hasCorrectMiddleware = count(array_intersect($middlewareMap['admin'], $middleware)) === count($middlewareMap['admin']);
        if (!$hasCorrectMiddleware) {
            echo "⚠ {$name}: Missing or incorrect middleware\n";
            echo "  Expected: " . implode(', ', $middlewareMap['admin']) . "\n";
            echo "  Found: " . implode(', ', $middleware) . "\n";
        }
    }
    
    // Check HTE routes
    if (str_starts_with($name, 'hte.')) {
        $hasCorrectMiddleware = count(array_intersect($middlewareMap['hte-or-admin'], $middleware)) === count($middlewareMap['hte-or-admin']);
        if (!$hasCorrectMiddleware) {
            echo "⚠ {$name}: Missing or incorrect middleware\n";
            echo "  Expected: " . implode(', ', $middlewareMap['hte-or-admin']) . "\n";
            echo "  Found: " . implode(', ', $middleware) . "\n";
        }
    }
    
    // Check supervisor routes
    if (str_starts_with($name, 'supervisor.')) {
        $hasCorrectMiddleware = count(array_intersect($middlewareMap['supervisor-or-admin'], $middleware)) === count($middlewareMap['supervisor-or-admin']);
        if (!$hasCorrectMiddleware) {
            echo "⚠ {$name}: Missing or incorrect middleware\n";
            echo "  Expected: " . implode(', ', $middlewareMap['supervisor-or-admin']) . "\n";
            echo "  Found: " . implode(', ', $middleware) . "\n";
        }
    }
    
    // Check coordinator routes
    if (str_starts_with($name, 'coordinator.')) {
        $hasCorrectMiddleware = count(array_intersect($middlewareMap['coordinator-or-admin'], $middleware)) === count($middlewareMap['coordinator-or-admin']);
        if (!$hasCorrectMiddleware) {
            echo "⚠ {$name}: Missing or incorrect middleware\n";
            echo "  Expected: " . implode(', ', $middlewareMap['coordinator-or-admin']) . "\n";
            echo "  Found: " . implode(', ', $middleware) . "\n";
        }
    }
    
    // Check OJT student routes
    if (str_starts_with($name, 'ojt.')) {
        $hasAuth = in_array('auth', $middleware);
        if (!$hasAuth) {
            echo "⚠ {$name}: Missing auth middleware\n";
        }
    }
}

echo "\n✓ Middleware check complete\n";

// Check role-specific functionality
echo "\n\n3. ROLE-SPECIFIC FUNCTIONALITY\n";
echo "-------------------------------------------\n";

$roleFunctionality = [
    'super_admin' => [
        'Full system access',
        'User management (all roles)',
        'Student management (CRUD)',
        'Office management (CRUD)',
        'Attendance management (all students)',
        'Task management (all students)',
        'Evaluation management (all students)',
        'Feedback management (all)',
        'Announcement management (CRUD)',
    ],
    'hte_admin' => [
        'HTE dashboard access',
        'User management (limited)',
        'Student management (view/edit)',
        'Office management (CRUD)',
        'Attendance management (view/edit)',
        'Task management (view only)',
        'Evaluation management (view only)',
        'Feedback management (view)',
        'Announcement management (CRUD)',
    ],
    'supervisor' => [
        'Supervisor dashboard',
        'Student management (assigned only)',
        'Attendance management (assigned students)',
        'Task management (assigned students)',
        'Evaluation management (assigned students)',
        'Feedback viewing (assigned students)',
        'Announcement creation',
    ],
    'coordinator' => [
        'Coordinator dashboard',
        'Student management (assigned only)',
        'Office management (CRUD)',
        'Attendance management (assigned students)',
        'Task management (view only)',
        'Feedback viewing (assigned students)',
        'Announcement creation',
    ],
    'ojt_student' => [
        'Student dashboard',
        'Profile management',
        'Attendance check-in/out',
        'Task viewing and updates',
        'Evaluation viewing',
        'Feedback form submission',
        'Announcement viewing',
    ],
];

foreach ($roleFunctionality as $role => $features) {
    echo "\n" . strtoupper($role) . ":\n";
    foreach ($features as $feature) {
        echo "  • {$feature}\n";
    }
}

// Check for route conflicts
echo "\n\n4. CHECKING FOR ROUTE CONFLICTS\n";
echo "-------------------------------------------\n";

$routesByUri = [];
foreach ($allRoutes as $route) {
    $uri = $route->uri();
    $methods = implode('|', $route->methods());
    $key = "{$methods}:{$uri}";
    
    if (!isset($routesByUri[$key])) {
        $routesByUri[$key] = [];
    }
    $routesByUri[$key][] = $route->getName() ?? 'unnamed';
}

$conflicts = 0;
foreach ($routesByUri as $key => $names) {
    if (count($names) > 1) {
        $conflicts++;
        echo "⚠ Conflict: {$key}\n";
        echo "  Routes: " . implode(', ', $names) . "\n";
    }
}

if ($conflicts === 0) {
    echo "✓ No route conflicts found\n";
}

// Summary
echo "\n\n5. SUMMARY\n";
echo "-------------------------------------------\n";
echo "Total routes: " . count($allRoutes) . "\n";
echo "Named routes: " . count($routeNames) . "\n";
echo "Route conflicts: {$conflicts}\n";

echo "\n===========================================\n";
echo "AUDIT COMPLETE\n";
echo "===========================================\n";
