<?php

/**
 * Fix Student Relationships Script
 * 
 * This script fixes students that were created without proper per_id and school_id relationships.
 * It ensures all PersonalInformation, SchoolInformation, and OjtInfomation records are properly linked.
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use Illuminate\Support\Facades\DB;

echo "=== Student Relationship Fixer ===\n\n";

try {
    DB::beginTransaction();
    
    // Step 1: Find OJT records without school_id
    echo "Step 1: Finding OJT records without school_id...\n";
    $ojtsWithoutSchoolId = OjtInfomation::whereNull('school_id')
        ->orWhere('school_id', 0)
        ->get();
    
    echo "Found " . $ojtsWithoutSchoolId->count() . " OJT records without school_id\n\n";
    
    foreach ($ojtsWithoutSchoolId as $ojt) {
        echo "Processing OJT ID: {$ojt->ojt_id}, Student ID: {$ojt->student_id}\n";
        
        // Find the school information for this student
        $school = SchoolInformation::where('student_id', $ojt->student_id)->first();
        
        if ($school) {
            $ojt->school_id = $school->school_id;
            $ojt->save();
            echo "  ✓ Linked to school_id: {$school->school_id}\n";
        } else {
            echo "  ✗ No school information found for this student\n";
        }
    }
    
    echo "\n";
    
    // Step 2: Find School records without per_id
    echo "Step 2: Finding School records without per_id...\n";
    $schoolsWithoutPerId = SchoolInformation::whereNull('per_id')
        ->orWhere('per_id', 0)
        ->get();
    
    echo "Found " . $schoolsWithoutPerId->count() . " School records without per_id\n\n";
    
    foreach ($schoolsWithoutPerId as $school) {
        echo "Processing School ID: {$school->school_id}, Student ID: {$school->student_id}\n";
        
        // Find the personal information for this student
        $personal = PersonalInformation::where('student_id', $school->student_id)->first();
        
        if ($personal) {
            $school->per_id = $personal->per_id;
            $school->save();
            echo "  ✓ Linked to per_id: {$personal->per_id}\n";
        } else {
            echo "  ✗ No personal information found for this student\n";
        }
    }
    
    echo "\n";
    
    // Step 3: Verify all relationships
    echo "Step 3: Verifying relationships...\n";
    
    $totalOjt = OjtInfomation::count();
    $ojtWithSchool = OjtInfomation::whereNotNull('school_id')->where('school_id', '>', 0)->count();
    
    $totalSchool = SchoolInformation::count();
    $schoolWithPer = SchoolInformation::whereNotNull('per_id')->where('per_id', '>', 0)->count();
    
    echo "OJT Records: {$ojtWithSchool}/{$totalOjt} have school_id\n";
    echo "School Records: {$schoolWithPer}/{$totalSchool} have per_id\n";
    
    DB::commit();
    
    echo "\n✓ All relationships fixed successfully!\n";
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== Done ===\n";
