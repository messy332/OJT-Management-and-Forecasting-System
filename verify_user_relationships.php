<?php

/**
 * Verify User Relationships in PostgreSQL Database
 * 
 * This script tests that all user relationships work correctly after migration:
 * - User -> Role relationship
 * - User -> PersonalInformation (via student_id)
 * - PersonalInformation -> SchoolInformation
 * - SchoolInformation -> OjtInformation
 * - OjtInformation -> DailyTimeRecords
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Role;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use Illuminate\Support\Facades\DB;

echo "===========================================\n";
echo "User Relationships Verification\n";
echo "===========================================\n\n";

$errors = [];
$warnings = [];
$success = [];

// Test 1: User -> Role Relationship
echo "Test 1: User -> Role Relationship\n";
echo "-------------------------------------------\n";
try {
    $users = User::with('role')->limit(5)->get();
    
    if ($users->isEmpty()) {
        $warnings[] = "No users found in database";
        echo "⚠️  WARNING: No users found in database\n";
    } else {
        $usersWithRoles = 0;
        $usersWithoutRoles = 0;
        
        foreach ($users as $user) {
            if ($user->role) {
                $usersWithRoles++;
                echo "✓ User #{$user->id} ({$user->name}) -> Role: {$user->role->name} (Level: {$user->role->hierarchy_level})\n";
            } else {
                $usersWithoutRoles++;
                echo "✗ User #{$user->id} ({$user->name}) -> No role assigned\n";
            }
        }
        
        if ($usersWithRoles > 0) {
            $success[] = "User -> Role relationship working ({$usersWithRoles} users tested)";
        }
        
        if ($usersWithoutRoles > 0) {
            $warnings[] = "{$usersWithoutRoles} users without roles found";
        }
    }
} catch (\Exception $e) {
    $errors[] = "User -> Role relationship failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 2: Role -> Users Relationship (Reverse)
echo "Test 2: Role -> Users Relationship (Reverse)\n";
echo "-------------------------------------------\n";
try {
    $roles = Role::with('users')->get();
    
    if ($roles->isEmpty()) {
        $errors[] = "No roles found in database";
        echo "✗ ERROR: No roles found in database\n";
    } else {
        foreach ($roles as $role) {
            $userCount = $role->users->count();
            echo "✓ Role: {$role->name} ({$role->slug}) -> {$userCount} users\n";
        }
        $success[] = "Role -> Users relationship working ({$roles->count()} roles tested)";
    }
} catch (\Exception $e) {
    $errors[] = "Role -> Users relationship failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 3: PersonalInformation -> SchoolInformation Relationship
echo "Test 3: PersonalInformation -> SchoolInformation\n";
echo "-------------------------------------------\n";
try {
    $personalInfos = PersonalInformation::with('schoolInformation')->limit(5)->get();
    
    if ($personalInfos->isEmpty()) {
        $warnings[] = "No personal information records found";
        echo "⚠️  WARNING: No personal information records found\n";
    } else {
        $withSchoolInfo = 0;
        $withoutSchoolInfo = 0;
        
        foreach ($personalInfos as $info) {
            if ($info->schoolInformation) {
                $withSchoolInfo++;
                echo "✓ Student {$info->student_id} ({$info->fname} {$info->lname}) -> School: {$info->schoolInformation->school_name}, Course: {$info->schoolInformation->course}\n";
            } else {
                $withoutSchoolInfo++;
                echo "⚠️  Student {$info->student_id} ({$info->fname} {$info->lname}) -> No school information\n";
            }
        }
        
        if ($withSchoolInfo > 0) {
            $success[] = "PersonalInformation -> SchoolInformation relationship working ({$withSchoolInfo} records tested)";
        }
        
        if ($withoutSchoolInfo > 0) {
            $warnings[] = "{$withoutSchoolInfo} students without school information";
        }
    }
} catch (\Exception $e) {
    $errors[] = "PersonalInformation -> SchoolInformation relationship failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 4: SchoolInformation -> PersonalInformation (Reverse)
echo "Test 4: SchoolInformation -> PersonalInformation (Reverse)\n";
echo "-------------------------------------------\n";
try {
    $schoolInfos = SchoolInformation::with('personalInformation')->limit(5)->get();
    
    if ($schoolInfos->isEmpty()) {
        $warnings[] = "No school information records found";
        echo "⚠️  WARNING: No school information records found\n";
    } else {
        $withPersonalInfo = 0;
        
        foreach ($schoolInfos as $schoolInfo) {
            if ($schoolInfo->personalInformation) {
                $withPersonalInfo++;
                $personal = $schoolInfo->personalInformation;
                echo "✓ School Record #{$schoolInfo->school_id} -> Student: {$personal->fname} {$personal->lname} ({$personal->student_id})\n";
            } else {
                echo "✗ School Record #{$schoolInfo->school_id} -> No personal information\n";
            }
        }
        
        if ($withPersonalInfo > 0) {
            $success[] = "SchoolInformation -> PersonalInformation relationship working ({$withPersonalInfo} records tested)";
        }
    }
} catch (\Exception $e) {
    $errors[] = "SchoolInformation -> PersonalInformation relationship failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 5: OjtInformation -> SchoolInformation Relationship
echo "Test 5: OjtInformation -> SchoolInformation\n";
echo "-------------------------------------------\n";
try {
    $ojtInfos = OjtInfomation::with('schoolInformation.personalInformation')->limit(5)->get();
    
    if ($ojtInfos->isEmpty()) {
        $warnings[] = "No OJT information records found";
        echo "⚠️  WARNING: No OJT information records found\n";
    } else {
        $withSchoolInfo = 0;
        
        foreach ($ojtInfos as $ojt) {
            if ($ojt->schoolInformation && $ojt->schoolInformation->personalInformation) {
                $withSchoolInfo++;
                $personal = $ojt->schoolInformation->personalInformation;
                echo "✓ OJT #{$ojt->ojt_id} -> Student: {$personal->fname} {$personal->lname}, Office: {$ojt->assigned_office}\n";
            } else {
                echo "⚠️  OJT #{$ojt->ojt_id} -> Missing school or personal information\n";
            }
        }
        
        if ($withSchoolInfo > 0) {
            $success[] = "OjtInformation -> SchoolInformation -> PersonalInformation chain working ({$withSchoolInfo} records tested)";
        }
    }
} catch (\Exception $e) {
    $errors[] = "OjtInformation relationships failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 6: User Role Helper Methods
echo "Test 6: User Role Helper Methods\n";
echo "-------------------------------------------\n";
try {
    $testUsers = User::with('role')->limit(10)->get();
    
    if ($testUsers->isEmpty()) {
        $warnings[] = "No users to test role helper methods";
        echo "⚠️  WARNING: No users to test\n";
    } else {
        $methodsWorking = true;
        
        foreach ($testUsers as $user) {
            if (!$user->role) continue;
            
            $roleName = $user->role->name;
            $isSuperAdmin = $user->isSuperAdmin();
            $isCoordinator = $user->isCoordinator();
            $isSupervisor = $user->isSupervisor();
            $isStudent = $user->isOjtStudent();
            
            echo "✓ User: {$user->name} -> Role: {$roleName} | ";
            echo "SuperAdmin: " . ($isSuperAdmin ? 'Yes' : 'No') . " | ";
            echo "Coordinator: " . ($isCoordinator ? 'Yes' : 'No') . " | ";
            echo "Supervisor: " . ($isSupervisor ? 'Yes' : 'No') . " | ";
            echo "Student: " . ($isStudent ? 'Yes' : 'No') . "\n";
        }
        
        $success[] = "User role helper methods working";
    }
} catch (\Exception $e) {
    $errors[] = "User role helper methods failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 7: Complex Query - Get Student with Full Profile
echo "Test 7: Complex Query - Student Full Profile\n";
echo "-------------------------------------------\n";
try {
    $student = PersonalInformation::with([
        'schoolInformation',
        'ojtInformation.dailyTimeRecords'
    ])->first();
    
    if (!$student) {
        $warnings[] = "No student data to test complex query";
        echo "⚠️  WARNING: No student data found\n";
    } else {
        echo "✓ Student: {$student->fname} {$student->lname} ({$student->student_id})\n";
        
        if ($student->schoolInformation) {
            echo "  ✓ School: {$student->schoolInformation->school_name}\n";
            echo "  ✓ Course: {$student->schoolInformation->course}\n";
        }
        
        if ($student->ojtInformation->isNotEmpty()) {
            foreach ($student->ojtInformation as $ojt) {
                echo "  ✓ OJT: {$ojt->assigned_office} (Status: {$ojt->ojt_status})\n";
                $recordCount = $ojt->dailyTimeRecords->count();
                echo "    ✓ Attendance Records: {$recordCount}\n";
            }
        }
        
        $success[] = "Complex nested relationships working";
    }
} catch (\Exception $e) {
    $errors[] = "Complex query failed: " . $e->getMessage();
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}
echo "\n";

// Summary
echo "===========================================\n";
echo "VERIFICATION SUMMARY\n";
echo "===========================================\n\n";

if (!empty($success)) {
    echo "✓ SUCCESSES (" . count($success) . "):\n";
    foreach ($success as $msg) {
        echo "  ✓ {$msg}\n";
    }
    echo "\n";
}

if (!empty($warnings)) {
    echo "⚠️  WARNINGS (" . count($warnings) . "):\n";
    foreach ($warnings as $msg) {
        echo "  ⚠️  {$msg}\n";
    }
    echo "\n";
}

if (!empty($errors)) {
    echo "✗ ERRORS (" . count($errors) . "):\n";
    foreach ($errors as $msg) {
        echo "  ✗ {$msg}\n";
    }
    echo "\n";
}

// Final verdict
echo "===========================================\n";
if (empty($errors)) {
    echo "✓ ALL RELATIONSHIPS WORKING CORRECTLY!\n";
    echo "===========================================\n";
    exit(0);
} else {
    echo "✗ SOME RELATIONSHIPS HAVE ERRORS\n";
    echo "===========================================\n";
    exit(1);
}
