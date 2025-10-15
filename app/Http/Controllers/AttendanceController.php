<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Display all attendance records
    public function index()
    {
        // Paginate attendance records - 10 per page
        $attendances = Attendance::with('student')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get all attendances for stats (not paginated)
        $allAttendances = Attendance::all();
        
        $students = Student::orderBy('name')->paginate(10);
        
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
        
        return view('attendance.index', compact('attendances', 'allAttendances', 'students', 'offices'));
    }

    // Store new attendance
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'date' => 'required|date',
            'time_in' => 'required',
            'time_out' => 'nullable',
            'office' => 'required|max:100'
        ]);

        // Combine date and time
        $timeIn = Carbon::parse($validated['date'] . ' ' . $validated['time_in']);
        $timeOut = $validated['time_out'] ? Carbon::parse($validated['date'] . ' ' . $validated['time_out']) : null;

        // Determine status
        $status = 'IN';
        if ($timeOut) {
            $status = 'COMPLETE';
        }

        // Check if attendance already exists for this student on this date
        $existing = Attendance::where('student_id', $validated['student_id'])
            ->whereDate('date', $validated['date'])
            ->first();

        if ($existing) {
            return redirect()->route('attendance.index')
                ->with('error', 'Attendance for this student already exists for this date.');
        }

        Attendance::create([
            'student_id' => $validated['student_id'],
            'date' => $validated['date'],
            'time_in' => $timeIn,
            'time_out' => $timeOut,
            'status' => $status,
            'office' => $validated['office']
        ]);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance recorded successfully!');
    }

    // Get attendance for editing
    public function edit($id)
    {
        $attendance = Attendance::with('student')->findOrFail($id);
        return response()->json([
            'id' => $attendance->id,
            'student_id' => $attendance->student_id,
            'date' => Carbon::parse($attendance->date)->format('Y-m-d'),
            'time_in' => Carbon::parse($attendance->time_in)->format('H:i'),
            'time_out' => $attendance->time_out ? Carbon::parse($attendance->time_out)->format('H:i') : '',
            'office' => $attendance->office,
            'status' => $attendance->status
        ]);
    }

    // Update attendance
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'date' => 'required|date',
            'time_in' => 'required',
            'time_out' => 'nullable',
            'office' => 'required|max:100'
        ]);

        // Combine date and time
        $timeIn = Carbon::parse($validated['date'] . ' ' . $validated['time_in']);
        $timeOut = $validated['time_out'] ? Carbon::parse($validated['date'] . ' ' . $validated['time_out']) : null;

        // Determine status
        $status = 'IN';
        if ($timeOut) {
            $status = 'COMPLETE';
        }

        $attendance->update([
            'student_id' => $validated['student_id'],
            'date' => $validated['date'],
            'time_in' => $timeIn,
            'time_out' => $timeOut,
            'status' => $status,
            'office' => $validated['office']
        ]);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance updated successfully!');
    }

    // Delete attendance
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance deleted successfully!');
    }
}