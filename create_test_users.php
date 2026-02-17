<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== CREATING TEST USERS FOR EACH ROLE ===\n\n";

// Get role IDs dynamically
$superAdminRole = Role::where('slug', 'super_admin')->first();
$coordinatorRole = Role::where('slug', 'coordinator')->first();
$supervisorRole = Role::where('slug', 'supervisor')->first();
$studentRole = Role::where('slug', 'ojt_student')->first();

if (!$superAdminRole || !$coordinatorRole || !$supervisorRole || !$studentRole) {
    echo "❌ ERROR: Not all roles found in database. Please run RolesTableSeeder first.\n";
    exit(1);
}

// Create or update Super Admin user
$superAdmin = User::updateOrCreate(
    ['email' => 'admin@gmail.com'],
    [
        'name' => 'Super Admin',
        'password' => Hash::make('admin_1010'),
        'role_id' => $superAdminRole->id,
        'email_verified_at' => now(),
        'is_active' => true,
    ]
);
echo "✅ Created Super Admin user: admin@gmail.com / admin_1010\n";

// Create or update Coordinator user
$coordinator = User::updateOrCreate(
    ['email' => 'coordinator@gmail.com'],
    [
        'name' => 'Test Coordinator',
        'password' => Hash::make('coordinator_1010'),
        'role_id' => $coordinatorRole->id,
        'email_verified_at' => now(),
        'is_active' => true,
    ]
);
echo "✅ Created Coordinator user: coordinator@gmail.com / coordinator_1010\n";

// Create or update Supervisor user
$supervisor = User::updateOrCreate(
    ['email' => 'supervisor@gmail.com'],
    [
        'name' => 'Test Supervisor',
        'password' => Hash::make('supervisor_1010'),
        'role_id' => $supervisorRole->id,
        'email_verified_at' => now(),
        'is_active' => true,
    ]
);
echo "✅ Created Supervisor user: supervisor@gmail.com / supervisor_1010\n";

// Create or update OJT Student user
$student = User::updateOrCreate(
    ['email' => 'student@gmail.com'],
    [
        'name' => 'Test Student',
        'password' => Hash::make('student_1010'),
        'role_id' => $studentRole->id,
        'email_verified_at' => now(),
        'is_active' => true,
        'must_change_password' => false,
        'is_default_password' => false,
    ]
);
echo "✅ Created OJT Student user: student@gmail.com / student_1010\n";

echo "\n=== VERIFICATION ===\n";
echo "Total users created: " . User::count() . "\n\n";

echo "Users by role:\n";
foreach (Role::orderBy('hierarchy_level', 'desc')->get() as $role) {
    $count = User::where('role_id', $role->id)->count();
    $users = User::where('role_id', $role->id)->pluck('email')->toArray();
    echo "  {$role->name}: {$count} user(s)";
    if ($count > 0) {
        echo " - " . implode(', ', $users);
    }
    echo "\n";
}

echo "\n=== TEST USER CREDENTIALS ===\n";
echo "Super Admin: admin@gmail.com / admin_1010\n";
echo "Coordinator: coordinator@gmail.com / coordinator_1010\n";
echo "Supervisor: supervisor@gmail.com / supervisor_1010\n";
echo "OJT Student: student@gmail.com / student_1010\n";

echo "\n✅ All test users created successfully!\n";
