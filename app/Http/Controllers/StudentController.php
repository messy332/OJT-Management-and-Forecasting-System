<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StudentController extends Controller
{
    // Display all students
    public function index(Request $request)
    {
        $search = $request->query('q');

        // Paginate students - 10 per page, with optional search filter
        $students = Student::query()
            ->when($search, function ($query) use ($search) {
                $like = "%{$search}%";
                $query->where(function ($q) use ($like) {
                    $q->where('student_id', 'like', $like)
                      ->orWhere('name', 'like', $like)
                      ->orWhere('course', 'like', $like)
                      ->orWhere('year_level', 'like', $like)
                      ->orWhere('office', 'like', $like);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(['q' => $search]);
        
        // Get all students for stats (not paginated)
        $allStudents = Student::all();
        
        // Available offices for dropdown
        $offices = [
            'MIS Office',
            'HR Office',
            'Finance Office',
            'Academic Office',
            'Registrar Office',
            'Library',
            'IT Department',
            'Other'
        ];
        
        return view('students.index', compact('students', 'allStudents', 'offices'));
    }

    // Print a student's attendance history (optionally filtered by date range)
    public function attendancePrint(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $from = $request->query('from');
        $to = $request->query('to');

        $query = Attendance::with('student')
            ->where('student_id', $student->student_id)
            ->orderBy('date', 'desc')
            ->orderBy('time_in', 'desc');

        if ($from) {
            $query->whereDate('date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('date', '<=', $to);
        }

        $attendances = $query->get();

        // Provide collections and metadata expected by the print view
        $allAttendances = $attendances; // stats are computed from the same filtered set
        $students = Student::orderBy('name')->get();
        $offices = [
            'MIS Office',
            'HR Office',
            'Finance Office',
            'Academic Office',
            'Registrar Office',
            'Library',
            'IT Department',
            'Other'
        ];

        return view('students.attendance_print', [
            'student' => $student,
            'attendances' => $attendances,
            'allAttendances' => $allAttendances,
            'students' => $students,
            'offices' => $offices,
            'from' => $from,
            'to' => $to,
        ]);
    }

    // Store new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students,student_id|max:50',
            'name' => 'required|max:255',
            'course' => 'required|max:100',
            'year_level' => 'required|max:50',
            'office' => 'required|max:100'
        ], [
            'student_id.required' => 'Student ID is required',
            'student_id.unique' => 'This Student ID is already registered',
            'name.required' => 'Student name is required',
            'course.required' => 'Course is required',
            'year_level.required' => 'Year level is required',
            'office.required' => 'Office assignment is required'
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student registered successfully!');
    }

    // Show edit form (return student data as JSON)
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    // Update student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        // Don't allow changing student_id if attendance records exist
        $validated = $request->validate([
            'name' => 'required|max:255',
            'course' => 'required|max:100',
            'year_level' => 'required|max:50',
            'office' => 'required|max:100'
        ]);

        // Only update these fields, NOT student_id
        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}