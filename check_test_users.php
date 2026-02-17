<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Role;
use App\Models\User;

echo "=== ROLES IN DATABASE ===\n";
$roles = Role::orderBy('hierarchy_level', 'desc')->get(['id', 'name', 'slug', 'hierarchy_level']);
foreach ($roles as $role) {
    echo "{$role->id} - {$role->name} ({$role->slug}) - Level: {$role->hierarchy_level}\n";
}

echo "\n=== USERS IN DATABASE ===\n";
$users = User::with('role')->get(['id', 'name', 'email', 'role_id']);
foreach ($users as $user) {
    $roleName = $user->role ? $user->role->name : 'No Role';
    echo "{$user->id} - {$user->name} ({$user->email}) - Role: {$roleName}\n";
}

echo "\n=== USERS BY ROLE ===\n";
foreach ($roles as $role) {
    $count = User::where('role_id', $role->id)->count();
    echo "{$role->name}: {$count} user(s)\n";
}
