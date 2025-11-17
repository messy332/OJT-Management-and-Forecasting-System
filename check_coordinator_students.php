<?php

/**
 * Check Coordinator Students Script
 * 
 * This script checks which students are assigned to which coordinators
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\OjtInfomation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "=== Coordinator Students Checker ===\n\n";

// Get all coordinators
$coordinators = User::whereHas('role', function($q) {
    $q->where('slug', 'coordinator');
})->get();

echo "Found " . $coordinators->count() . " coordinator(s)\n\n";

foreach ($coordinators as $coordinator) {
    echo "Coordinator: {$coordinator->name} (ID: {$coordinator->id})\n";
    echo str_repeat("-", 50) . "\n";
    
    // Count students assigned to this coordinator
    $studentCount = OjtInfomation::where('coordinator_fname', $coordinator->name)->count();
    echo "Students assigned: {$studentCount}\n";
    
    if ($studentCount > 0) {
        $students = OjtInfomation::where('coordinator_fname', $coordinator->name)
            ->with('schoolInformation.personalInformation')
            ->get();
        
        foreach ($students as $ojt) {
            $personal = $ojt->schoolInformation->personalInformation ?? null;
            if ($personal) {
                echo "  - {$personal->fname} {$personal->lname} (Student ID: {$personal->student_id})\n";
            } else {
                echo "  - [No personal info] (OJT ID: {$ojt->ojt_id})\n";
            }
        }
    }
    echo "\n";
}

// Check for students without coordinator
echo "\nStudents WITHOUT coordinator assigned:\n";
echo str_repeat("-", 50) . "\n";
$noCoordinator = OjtInfomation::whereNull('coordinator_fname')
    ->orWhere('coordinator_fname', '')
    ->with('schoolInformation.personalInformation')
    ->get();

echo "Found " . $noCoordinator->count() . " student(s) without coordinator\n";
if ($noCoordinator->count() > 0) {
    foreach ($noCoordinator as $ojt) {
        $personal = $ojt->schoolInformation->personalInformation ?? null;
        if ($personal) {
            echo "  - {$personal->fname} {$personal->lname} (Student ID: {$personal->student_id}, OJT ID: {$ojt->ojt_id})\n";
        } else {
            echo "  - [No personal info] (OJT ID: {$ojt->ojt_id})\n";
        }
    }
}

echo "\n=== Summary ===\n";
$totalOjt = OjtInfomation::count();
$withCoordinator = OjtInfomation::whereNotNull('coordinator_fname')
    ->where('coordinator_fname', '!=', '')
    ->count();
echo "Total OJT records: {$totalOjt}\n";
echo "With coordinator: {$withCoordinator}\n";
echo "Without coordinator: " . ($totalOjt - $withCoordinator) . "\n";

echo "\n=== Done ===\n";
