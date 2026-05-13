<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * Student Dashboard - READ ONLY ACCESS
     * STUDENT FUNCTIONALITY:
     * 1. Attendance Management - View personal attendance history, mark check-in/out, submit justifications
     * 2. Task Management - View assigned tasks, mark as completed
     * 3. Communication & Requests - Submit requests/corrections to supervisor/coordinator
     * LIMITATIONS: 
     * - Can only view their own data
     * - Cannot view/modify other students' data
     * - Cannot approve/reject leave or manipulate OJT status
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get student's personal information
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        if (!$personalInfo) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your profile first.');
        }

        // Get student's OJT information
        $ojtInfo = OjtInfomation::where('student_id', $personalInfo->student_id)->first();
        
        // Get recent attendance
        $recentAttendance = DailyTimeRecord::where('student_id', $personalInfo->student_id)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // Get assigned tasks
        $tasks = Task::where('student_id', $personalInfo->student_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Single aggregate query replaces 5 separate COUNT queries
        $metricRow = DB::table('daily_time_records')
            ->where('student_id', $personalInfo->student_id)
            ->selectRaw("
                COUNT(*) as total_attendance,
                SUM(CASE WHEN daily_status = 'Present' THEN 1 ELSE 0 END) as present_days
            ")
            ->first();

        $taskRow = DB::table('tasks')
            ->where('student_id', $personalInfo->student_id)
            ->selectRaw("
                COUNT(*) as total_tasks,
                SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed_tasks,
                SUM(CASE WHEN status IN ('Assigned', 'In Progress') THEN 1 ELSE 0 END) as pending_tasks
            ")
            ->first();

        $metrics = [
            'total_attendance'  => (int) ($metricRow->total_attendance ?? 0),
            'present_days'      => (int) ($metricRow->present_days ?? 0),
            'total_tasks'       => (int) ($taskRow->total_tasks ?? 0),
            'completed_tasks'   => (int) ($taskRow->completed_tasks ?? 0),
            'pending_tasks'     => (int) ($taskRow->pending_tasks ?? 0),
        ];

        // Calculate attendance rate
        $metrics['attendance_rate'] = $metrics['total_attendance'] > 0 
            ? round(($metrics['present_days'] / $metrics['total_attendance']) * 100, 1) 
            : 0;

        return view('student.dashboard', compact(
            'personalInfo', 
            'ojtInfo', 
            'recentAttendance', 
            'tasks', 
            'metrics'
        ));
    }

    /**
     * View personal attendance history (READ ONLY)
     */
    public function attendance(Request $request)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        if (!$personalInfo) {
            return redirect()->route('profile.edit')->with('error', 'Profile not found.');
        }

        // Get OJT information
        $ojtInfo = DB::table('ojt_infomation')
            ->where('student_id', $personalInfo->student_id)
            ->first();

        // Build query with same structure as admin
        $query = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->select(
                'dtr.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'oi.assigned_office',
                'oi.company_institution as supervisor_fname',
                'oi.coordinator_fname',
                'oi.ojt_status'
            )
            ->where('dtr.student_id', $personalInfo->student_id);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('dtr.daily_status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('dtr.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('dtr.date', '<=', $request->date_to);
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'date');
        $sortOrder = in_array($request->get('order'), ['asc', 'desc']) ? $request->get('order') : 'desc';

        switch ($sortBy) {
            case 'status':
                $query->orderBy('dtr.daily_status', $sortOrder);
                break;
            case 'hours':
                $query->orderBy('dtr.total_hours', $sortOrder);
                break;
            default:
                $query->orderBy('dtr.date', $sortOrder);
        }

        $attendanceRecords = $query->paginate(25)->appends($request->query());

        // Get filter options
        $statuses = ['Present', 'Late', 'Absent', 'Excused'];

        // Calculate summary statistics
        $totalRecords = DailyTimeRecord::where('student_id', $personalInfo->student_id)->count();
        $presentCount = DailyTimeRecord::where('student_id', $personalInfo->student_id)->where('daily_status', 'Present')->count();
        $lateCount = DailyTimeRecord::where('student_id', $personalInfo->student_id)->where('daily_status', 'Late')->count();
        $absentCount = DailyTimeRecord::where('student_id', $personalInfo->student_id)->where('daily_status', 'Absent')->count();
        $excusedCount = DailyTimeRecord::where('student_id', $personalInfo->student_id)->where('daily_status', 'Excused')->count();

        $stats = [
            'total' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        // Legacy compatibility
        $student = $personalInfo;
        $attendanceStats = [
            'total_records' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'attendance_rate' => $stats['attendance_rate']
        ];

        return view('ojt.attendance.index', compact('attendanceRecords', 'statuses', 'stats', 'student', 'ojtInfo', 'attendanceStats'));
    }

    /**
     * Submit attendance justification or correction request
     */
    public function submitAttendanceRequest(Request $request)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        $request->validate([
            'date' => 'required|date',
            'reason' => 'required|string|max:500',
            'request_type' => 'required|in:correction,justification',
        ]);

        // Find or create attendance record for the date
        $attendanceRecord = DailyTimeRecord::firstOrCreate(
            [
                'student_id' => $personalInfo->student_id,
                'date' => $request->date,
            ],
            [
                'daily_status' => 'Excused',
                'time_in_am' => null,
                'time_out_am' => null,
                'time_in_pm' => null,
                'time_out_pm' => null,
                'supervisor_approved' => false,
            ]
        );

        // Add student's request to remarks
        $attendanceRecord->update([
            'remarks' => "Student Request ({$request->request_type}): " . $request->reason,
            'daily_status' => $request->request_type === 'justification' ? 'Excused' : $attendanceRecord->daily_status,
        ]);

        return redirect()->back()->with('success', 'Attendance request submitted successfully. Awaiting coordinator approval.');
    }

    /**
     * View assigned tasks (READ ONLY)
     */
    public function tasks(Request $request)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        if (!$personalInfo) {
            return redirect()->route('profile.edit')->with('error', 'Profile not found.');
        }

        $query = Task::where('student_id', $personalInfo->student_id);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(20);

        // Task statistics
        $taskStats = [
            'total' => Task::where('student_id', $personalInfo->student_id)->count(),
            'assigned' => Task::where('student_id', $personalInfo->student_id)->where('status', 'Assigned')->count(),
            'in_progress' => Task::where('student_id', $personalInfo->student_id)->where('status', 'In Progress')->count(),
            'completed' => Task::where('student_id', $personalInfo->student_id)->where('status', 'Completed')->count(),
            'overdue' => Task::where('student_id', $personalInfo->student_id)
                ->where('deadline', '<', now())
                ->whereNotIn('status', ['Completed'])
                ->count(),
        ];

        return view('student.tasks', compact('tasks', 'taskStats', 'personalInfo'));
    }

    /**
     * Mark task as completed (STUDENT CAN ONLY MARK AS DONE)
     */
    public function markTaskCompleted(Request $request, $taskId)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        $task = Task::where('id', $taskId)
            ->where('student_id', $personalInfo->student_id)
            ->firstOrFail();

        $request->validate([
            'completion_notes' => 'nullable|string|max:1000',
        ]);

        $task->update([
            'status' => 'Submitted', // Student marks as submitted, supervisor approves as completed
            'student_notes' => $request->completion_notes,
            'submitted_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Task marked as completed. Awaiting supervisor review.');
    }

    /**
     * View personal profile (READ ONLY with limited edit)
     */
    public function profile()
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        $schoolInfo = $personalInfo ? $personalInfo->schoolInformation : null;
        $ojtInfo = $personalInfo ? OjtInfomation::where('student_id', $personalInfo->student_id)->first() : null;

        return view('student.profile', compact('personalInfo', 'schoolInfo', 'ojtInfo'));
    }

    /**
     * Submit request or correction to supervisor/coordinator
     */
    public function submitRequest(Request $request)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        $request->validate([
            'request_type' => 'required|in:attendance_correction,task_clarification,general_inquiry',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'priority' => 'required|in:Low,Medium,High',
        ]);

        // Create a task record for the request (supervisor will see this)
        Task::create([
            'student_id' => $personalInfo->student_id,
            'title' => "Student Request: " . $request->subject,
            'description' => $request->message,
            'assigned_by' => 'Student Request',
            'status' => 'Assigned',
            'priority' => $request->priority,
            'deadline' => now()->addDays(3), // 3 days for response
            'task_type' => $request->request_type,
        ]);

        return redirect()->back()->with('success', 'Request submitted successfully. Your supervisor will respond soon.');
    }

    /**
     * Daily check-in/check-out (if self-reporting is allowed)
     */
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        $today = Carbon::today();
        
        // Check if attendance record exists for today
        $attendanceRecord = DailyTimeRecord::where('student_id', $personalInfo->student_id)
            ->where('date', $today)
            ->first();

        if (!$attendanceRecord) {
            // Create new attendance record
            $attendanceRecord = DailyTimeRecord::create([
                'student_id' => $personalInfo->student_id,
                'date' => $today,
                'time_in_am' => now()->format('H:i:s'),
                'daily_status' => 'Present',
                'supervisor_approved' => false, // Needs supervisor approval
                'remarks' => 'Self-reported check-in',
            ]);
        } else {
            // Update existing record
            if (!$attendanceRecord->time_in_am) {
                $attendanceRecord->update(['time_in_am' => now()->format('H:i:s')]);
            } elseif (!$attendanceRecord->time_in_pm) {
                $attendanceRecord->update(['time_in_pm' => now()->format('H:i:s')]);
            }
        }

        return redirect()->back()->with('success', 'Check-in recorded. Awaiting supervisor approval.');
    }

    /**
     * Daily check-out
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $personalInfo = PersonalInformation::where('email', $user->email)->first();
        
        $today = Carbon::today();
        
        $attendanceRecord = DailyTimeRecord::where('student_id', $personalInfo->student_id)
            ->where('date', $today)
            ->first();

        if ($attendanceRecord) {
            if ($attendanceRecord->time_in_am && !$attendanceRecord->time_out_am) {
                $attendanceRecord->update(['time_out_am' => now()->format('H:i:s')]);
            } elseif ($attendanceRecord->time_in_pm && !$attendanceRecord->time_out_pm) {
                $attendanceRecord->update(['time_out_pm' => now()->format('H:i:s')]);
            }
        }

        return redirect()->back()->with('success', 'Check-out recorded.');
    }
}