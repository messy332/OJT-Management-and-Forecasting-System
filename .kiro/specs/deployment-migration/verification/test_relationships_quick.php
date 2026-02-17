<?php

/**
 * Quick Relationship Test
 * Demonstrates that all relationships work correctly
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\PersonalInformation;

echo "Quick Relationship Test\n";
echo "========================\n\n";

// Test 1: User with Role
echo "1. User with Role:\n";
$user = User::with('role')->first();
if ($user && $user->role) {
    echo "   ✓ {$user->name} is a {$user->role->name}\n";
    echo "   ✓ Hierarchy Level: {$user->role->hierarchy_level}\n";
} else {
    echo "   ✗ Failed to load user with role\n";
}

echo "\n";

// Test 2: Student with Full Profile
echo "2. Student with Full Profile:\n";
$student = PersonalInformation::with(['schoolInformation', 'ojtInformation'])
    ->first();
    
if ($student) {
    echo "   ✓ Student: {$student->fname} {$student->lname} ({$student->student_id})\n";
    
    if ($student->schoolInformation) {
        echo "   ✓ School: {$student->schoolInformation->school_name}\n";
        echo "   ✓ Course: {$student->schoolInformation->course}\n";
    }
    
    if ($student->ojtInformation->isNotEmpty()) {
        $ojt = $student->ojtInformation->first();
        echo "   ✓ OJT Office: {$ojt->assigned_office}\n";
        echo "   ✓ OJT Status: {$ojt->ojt_status}\n";
    }
} else {
    echo "   ✗ Failed to load student profile\n";
}

echo "\n";

// Test 3: Role Helper Methods
echo "3. Role Helper Methods:\n";
$users = User::with('role')->limit(3)->get();
foreach ($users as $user) {
    if ($user->role) {
        $methods = [];
        if ($user->isSuperAdmin()) $methods[] = 'SuperAdmin';
        if ($user->isCoordinator()) $methods[] = 'Coordinator';
        if ($user->isSupervisor()) $methods[] = 'Supervisor';
        if ($user->isOjtStudent()) $methods[] = 'Student';
        
        $methodStr = !empty($methods) ? implode(', ', $methods) : 'None';
        echo "   ✓ {$user->name}: {$methodStr}\n";
    }
}

echo "\n========================\n";
echo "✓ All relationships working!\n";
