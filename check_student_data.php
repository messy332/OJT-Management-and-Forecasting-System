<?php

/**
 * Student Data Diagnostic Script
 * Run: php check_student_data.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\PersonalInformation;
use App\Models\Role;

echo "===========================================\n";
echo "STUDENT DATA DIAGNOSTIC\n";
echo "===========================================\n\n";

// Find all OJT student users
$ojtRole = Role::where('slug', 'ojt_student')->first();

if (!$ojtRole) {
    echo "❌ ERROR: ojt_student role not found!\n";
    exit(1);
}

echo "✓ Found ojt_student role (ID: {$ojtRole->id})\n\n";

$ojtStudents = User::where('role_id', $ojtRole->id)->get();

echo "Found {$ojtStudents->count()} OJT student user(s)\n";
echo "-------------------------------------------\n\n";

foreach ($ojtStudents as $user) {
    echo "User ID: {$user->id}\n";
    echo "Name: {$user->name}\n";
    echo "Email: {$user->email}\n";
    
    // Try to find matching student record
    $student = PersonalInformation::where('email', $user->email)->first();
    
    if ($student) {
        echo "✓ Student Record Found:\n";
        echo "  - per_id: {$student->per_id}\n";
        echo "  - student_id: {$student->student_id}\n";
        echo "  - Name: {$student->fname} {$student->lname}\n";
        echo "  - Email: {$student->email}\n";
        echo "  - Username: {$student->username}\n";
    } else {
        echo "❌ NO MATCHING STUDENT RECORD FOUND\n";
        echo "  Searching by email: {$user->email}\n";
        
        // Try by name
        $nameParts = explode(' ', $user->name);
        if (count($nameParts) >= 2) {
            $firstName = $nameParts[0];
            $lastName = $nameParts[count($nameParts) - 1];
            
            $studentByName = PersonalInformation::where('fname', 'like', "%{$firstName}%")
                ->where('lname', 'like', "%{$lastName}%")
                ->first();
            
            if ($studentByName) {
                echo "  ⚠ Found possible match by name:\n";
                echo "    - per_id: {$studentByName->per_id}\n";
                echo "    - student_id: {$studentByName->student_id}\n";
                echo "    - Name: {$studentByName->fname} {$studentByName->lname}\n";
                echo "    - Email: {$studentByName->email}\n";
                echo "    - Username: {$studentByName->username}\n";
                echo "  \n";
                echo "  FIX: Update student email to match user:\n";
                echo "  UPDATE personal_information SET email = '{$user->email}' WHERE per_id = {$studentByName->per_id};\n";
            } else {
                echo "  ❌ No student record found by name either\n";
                echo "  \n";
                echo "  FIX: Create student record or delete user account\n";
            }
        }
    }
    
    echo "\n-------------------------------------------\n\n";
}

// Show all students without user accounts
echo "\nSTUDENTS WITHOUT USER ACCOUNTS:\n";
echo "-------------------------------------------\n";

$studentsWithoutUsers = PersonalInformation::whereNotNull('email')
    ->whereNotIn('email', function($query) {
        $query->select('email')->from('users');
    })
    ->get();

if ($studentsWithoutUsers->count() > 0) {
    foreach ($studentsWithoutUsers as $student) {
        echo "Student ID: {$student->student_id}\n";
        echo "Name: {$student->fname} {$student->lname}\n";
        echo "Email: {$student->email}\n";
        echo "Username: {$student->username}\n\n";
    }
} else {
    echo "✓ All students with emails have user accounts\n";
}

echo "\n===========================================\n";
echo "DIAGNOSTIC COMPLETE\n";
echo "===========================================\n";
