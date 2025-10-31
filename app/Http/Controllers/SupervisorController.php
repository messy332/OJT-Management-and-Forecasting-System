<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\OjtInfomation;
use App\Models\Attendance;
use App\Models\PersonalInformation;

class SupervisorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // If Super Admin, show all students; if Supervisor, show only assigned students
        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students
            $assignedStudents = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            // Regular supervisor sees only their assigned students
            $supervisorName = $user->name;
            $assignedStudents = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        // Calculate metrics for assigned students
        $totalAssigned = $assignedStudents->count();
        $activeStudents = $assignedStudents->where('ojt_status', 'Ongoing')->count();
        $completedStudents = $assignedStudents->where('ojt_status', 'Completed')->count();

        // Get recent attendance records for assigned students
        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all attendance records
            $recentAttendance = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
                ->orderBy('date', 'desc')
                ->limit(10)
                ->get();

            $pendingApprovals = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
                ->where('date', '>=', now()->subDays(7))
                ->orderBy('date', 'desc')
                ->get();
        } else {
            // Regular supervisor sees only their students' attendance
            $supervisorName = $user->name;
            $recentAttendance = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
                ->whereHas('ojtInfomation', function($query) use ($supervisorName) {
                    $query->where('supervisor_fname', $supervisorName);
                })
                ->orderBy('date', 'desc')
                ->limit(10)
                ->get();

            $pendingApprovals = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
                ->whereHas('ojtInfomation', function($query) use ($supervisorName) {
                    $query->where('supervisor_fname', $supervisorName);
                })
                ->where('date', '>=', now()->subDays(7))
                ->orderBy('date', 'desc')
                ->get();
        }

        return view('supervisor.dashboard', [
            'metrics' => [
                'total_assigned' => $totalAssigned,
                'active_students' => $activeStudents,
                'completed_students' => $completedStudents,
                'pending_approvals' => $pendingApprovals->count(),
            ],
            'assignedStudents' => $assignedStudents,
            'recentAttendance' => $recentAttendance,
            'pendingApprovals' => $pendingApprovals,
        ]);
    }

    public function students()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->paginate(15);
        } else {
            // Regular supervisor sees only their assigned students
            $supervisorName = $user->name;
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->paginate(15);
        }

        return view('supervisor.students', compact('students'));
    }

    public function attendance()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all attendance records
            $attendance = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
                ->orderByDesc('date')
                ->paginate(15);
        } else {
            // Regular supervisor sees only their students' attendance
            $supervisorName = $user->name;
            $attendance = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
                ->whereHas('ojtInfomation', function($query) use ($supervisorName) {
                    $query->where('supervisor_fname', $supervisorName);
                })
                ->orderBy('date', 'desc')
                ->paginate(20);
        }

        return view('supervisor.attendance', compact('attendance'));
    }

    public function approveAttendance(Request $request, $attendId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $attendance = Attendance::whereHas('ojtInfomation', function($query) use ($supervisorName) {
            $query->where('supervisor_fname', $supervisorName);
        })->findOrFail($attendId);

        // Add approval logic here (we'll need to add approval fields to attendance table)
        // For now, just mark as approved
        $attendance->update(['approved_by_supervisor' => true, 'approved_at' => now()]);

        return redirect()->back()->with('success', 'Attendance approved successfully');
    }

    public function rejectAttendance(Request $request, $attendId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $attendance = Attendance::whereHas('ojtInfomation', function($query) use ($supervisorName) {
            $query->where('supervisor_fname', $supervisorName);
        })->findOrFail($attendId);

        // Add rejection logic
        $attendance->update([
            'approved_by_supervisor' => false,
            'rejected_reason' => $request->reason,
            'rejected_at' => now()
        ]);

        return redirect()->back()->with('success', 'Attendance rejected');
    }

    public function tasks()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            // Regular supervisor sees only their assigned students
            $supervisorName = $user->name;
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        return view('supervisor.tasks', compact('students'));
    }

    public function evaluations()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            // Regular supervisor sees only their assigned students
            $supervisorName = $user->name;
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        return view('supervisor.evaluations', compact('students'));
    }

    public function charges()
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        // Get charges/violations for assigned students
        // This assumes we have a charges table - for now, we'll show empty
        $charges = collect(); // Placeholder

        return view('supervisor.charges', compact('charges'));
    }

    public function reports()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            // Regular supervisor sees only their assigned students
            $supervisorName = $user->name;
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        return view('supervisor.reports', compact('students'));
    }

    public function generateReport($ojtId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $ojt = OjtInfomation::with(['schoolInformation.personalInformation', 'attendance'])
            ->where('supervisor_fname', $supervisorName)
            ->findOrFail($ojtId);

        // Generate PDF report logic here
        // For now, return view
        return view('supervisor.report_detail', compact('ojt'));
    }

    public function showStudent($ojtId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $student = OjtInfomation::with(['schoolInformation.personalInformation', 'attendance'])
            ->where('supervisor_fname', $supervisorName)
            ->findOrFail($ojtId);

        return view('supervisor.student_detail', compact('student'));
    }

    public function studentAttendance($ojtId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('supervisor_fname', $supervisorName)
            ->findOrFail($ojtId);

        $attendance = Attendance::where('ojt_id', $ojtId)
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('supervisor.student_attendance', compact('student', 'attendance'));
    }

    public function createEvaluation($ojtId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('supervisor_fname', $supervisorName)
            ->findOrFail($ojtId);

        return view('supervisor.evaluation_create', compact('student'));
    }

    public function storeEvaluation(Request $request, $ojtId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('supervisor_fname', $supervisorName)
            ->findOrFail($ojtId);

        // Validation and storage logic for evaluations
        // This would require an evaluations table
        
        return redirect()->route('supervisor.evaluations')->with('success', 'Evaluation submitted successfully');
    }
}