<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceControllerCopy extends Controller
{
    public function index()
    {
        // Get today's attendance with student info
        $attendances = Attendance::with('student')
            ->whereDate('date', today())
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function students()
    {
        // Get all registered students
        $students = Student::orderBy('name')->get();
        return view('students.index', compact('students'));
    }
}
