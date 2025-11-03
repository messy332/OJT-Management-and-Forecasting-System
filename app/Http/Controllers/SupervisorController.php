<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\OjtInfomation;
use App\Models\Attendance;
use App\Models\PersonalInformation;
use App\Models\Task;
use App\Models\DailyTimeRecord;
use Carbon\Carbon;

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

    public function students(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');

        $query = OjtInfomation::with(['schoolInformation.personalInformation']);

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students
        } else {
            // Regular supervisor sees only their assigned students
            $supervisorName = $user->name;
            $query->where('supervisor_fname', $supervisorName);
        }

        // Apply search filter if provided
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('schoolInformation.personalInformation', function($subQ) use ($search) {
                    $subQ->where('fname', 'LIKE', "%{$search}%")
                         ->orWhere('lname', 'LIKE', "%{$search}%")
                         ->orWhere('student_id', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('schoolInformation', function($subQ) use ($search) {
                    $subQ->where('course', 'LIKE', "%{$search}%");
                });
            });
        }

        $students = $query->paginate(15);

        // Return JSON for AJAX requests
        if ($request->ajax()) {
            return response()->json([
                'html' => view('supervisor.partials.students_table', compact('students'))->render(),
                'pagination' => $students->links()->render()
            ]);
        }

        return view('supervisor.students', compact('students'));
    }



    public function tasks()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all tasks
            $tasks = Task::with(['ojtInformation.schoolInformation.personalInformation'])
                ->orderBy('deadline', 'asc')
                ->paginate(15);
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            // Regular supervisor sees only tasks they assigned
            $supervisorName = $user->name;
            $tasks = Task::with(['ojtInformation.schoolInformation.personalInformation'])
                ->assignedBy($supervisorName)
                ->orderBy('deadline', 'asc')
                ->paginate(15);
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        // Calculate task statistics
        $taskStats = [
            'total' => $tasks->total(),
            'assigned' => Task::assignedBy($user->role->slug === 'super_admin' ? null : $user->name)
                ->where('status', 'Assigned')->count(),
            'in_progress' => Task::assignedBy($user->role->slug === 'super_admin' ? null : $user->name)
                ->where('status', 'In Progress')->count(),
            'submitted' => Task::assignedBy($user->role->slug === 'super_admin' ? null : $user->name)
                ->where('status', 'Submitted')->count(),
            'completed' => Task::assignedBy($user->role->slug === 'super_admin' ? null : $user->name)
                ->where('status', 'Completed')->count(),
            'overdue' => Task::assignedBy($user->role->slug === 'super_admin' ? null : $user->name)
                ->overdue()->count()
        ];

        return view('supervisor.tasks', compact('tasks', 'students', 'taskStats'));
    }

    public function createTask()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin can assign tasks to any student
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            // Regular supervisor can only assign tasks to their students
            $supervisorName = $user->name;
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        return view('supervisor.task_create', compact('students'));
    }

    public function storeTask(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id' => 'required|string|exists:personal_information,student_id',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'deadline' => 'required|date|after:today',
            'priority' => 'required|in:Low,Medium,High'
        ]);

        // Get OJT information for the student
        $ojt = OjtInfomation::whereHas('schoolInformation.personalInformation', function($query) use ($validated) {
            $query->where('student_id', $validated['student_id']);
        })->first();

        if (!$ojt) {
            return back()->withErrors(['student_id' => 'Student OJT information not found.']);
        }

        // Verify supervisor can assign to this student (unless super admin)
        if ($user->role->slug !== 'super_admin' && $ojt->supervisor_fname !== $user->name) {
            return back()->withErrors(['student_id' => 'You can only assign tasks to your assigned students.']);
        }

        Task::create([
            'student_id' => $validated['student_id'],
            'ojt_id' => $ojt->ojt_id,
            'assigned_by' => $user->name,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'deadline' => $validated['deadline'],
            'priority' => $validated['priority'],
            'status' => 'Assigned'
        ]);

        return redirect()->route('supervisor.tasks')
            ->with('success', 'Task assigned successfully to ' . $ojt->schoolInformation->personalInformation->fname . ' ' . $ojt->schoolInformation->personalInformation->lname);
    }

    public function showTask($taskId)
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin can view any task
            $task = Task::with(['ojtInformation.schoolInformation.personalInformation'])->findOrFail($taskId);
        } else {
            // Regular supervisor can only view tasks they assigned
            $supervisorName = $user->name;
            $task = Task::with(['ojtInformation.schoolInformation.personalInformation'])
                ->assignedBy($supervisorName)
                ->findOrFail($taskId);
        }

        return view('supervisor.task_detail', compact('task'));
    }

    public function updateTaskStatus(Request $request, $taskId)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'status' => 'required|in:Assigned,In Progress,Submitted,Completed,Overdue',
            'supervisor_feedback' => 'nullable|string'
        ]);

        if ($user->role->slug === 'super_admin') {
            // Super Admin can update any task
            $task = Task::findOrFail($taskId);
        } else {
            // Regular supervisor can only update tasks they assigned
            $supervisorName = $user->name;
            $task = Task::assignedBy($supervisorName)->findOrFail($taskId);
        }

        $updateData = ['status' => $validated['status']];

        if ($validated['status'] === 'Completed') {
            $updateData['completed_at'] = now();
        }

        if (!empty($validated['supervisor_feedback'])) {
            $updateData['supervisor_feedback'] = $validated['supervisor_feedback'];
        }

        $task->update($updateData);

        return redirect()->back()->with('success', 'Task status updated successfully.');
    }

    public function editTask($taskId)
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            $task = Task::with(['ojtInformation.schoolInformation.personalInformation'])->findOrFail($taskId);
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            $supervisorName = $user->name;
            $task = Task::with(['ojtInformation.schoolInformation.personalInformation'])
                ->assignedBy($supervisorName)
                ->findOrFail($taskId);
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->get();
        }

        return view('supervisor.task_edit', compact('task', 'students'));
    }

    public function updateTask(Request $request, $taskId)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id' => 'required|string|exists:personal_information,student_id',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'status' => 'required|in:Assigned,In Progress,Submitted,Completed,Overdue'
        ]);

        if ($user->role->slug === 'super_admin') {
            $task = Task::findOrFail($taskId);
        } else {
            $supervisorName = $user->name;
            $task = Task::assignedBy($supervisorName)->findOrFail($taskId);
        }

        // Get OJT information for the student
        $ojt = OjtInfomation::whereHas('schoolInformation.personalInformation', function($query) use ($validated) {
            $query->where('student_id', $validated['student_id']);
        })->first();

        if (!$ojt) {
            return back()->withErrors(['student_id' => 'Student OJT information not found.']);
        }

        // Verify supervisor can assign to this student (unless super admin)
        if ($user->role->slug !== 'super_admin' && $ojt->supervisor_fname !== $user->name) {
            return back()->withErrors(['student_id' => 'You can only assign tasks to your assigned students.']);
        }

        $updateData = [
            'student_id' => $validated['student_id'],
            'ojt_id' => $ojt->ojt_id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'deadline' => $validated['deadline'],
            'priority' => $validated['priority'],
            'status' => $validated['status']
        ];

        if ($validated['status'] === 'Completed') {
            $updateData['completed_at'] = now();
        }

        $task->update($updateData);

        return redirect()->route('supervisor.tasks')
            ->with('success', 'Task updated successfully');
    }

    public function deleteTask($taskId)
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            $task = Task::findOrFail($taskId);
        } else {
            $supervisorName = $user->name;
            $task = Task::assignedBy($supervisorName)->findOrFail($taskId);
        }

        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully');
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
        
        if ($user->role->slug === 'super_admin') {
            // Super Admin can view any student
            $student = OjtInfomation::with(['schoolInformation.personalInformation', 'attendance'])
                ->findOrFail($ojtId);
        } else {
            // Regular supervisor can only view their assigned students
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation', 'attendance'])
                ->where('supervisor_fname', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Get attendance statistics
        $attendanceStats = $this->calculateAttendanceStats($student);
        
        // Get recent attendance records
        $recentAttendance = Attendance::where('ojt_id', $ojtId)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('supervisor.student_detail', compact('student', 'attendanceStats', 'recentAttendance'));
    }

    private function calculateAttendanceStats($student)
    {
        $attendance = Attendance::where('ojt_id', $student->ojt_id)->get();
        
        $totalDays = $attendance->count();
        $presentDays = $attendance->where('ojt_status', 'Present')->count();
        $lateDays = $attendance->where('ojt_status', 'Late')->count();
        $absentDays = $attendance->where('ojt_status', 'Absent')->count();
        $excusedDays = $attendance->where('ojt_status', 'Excused')->count();
        
        $attendanceRate = $totalDays > 0 ? (($presentDays + $lateDays) / $totalDays) * 100 : 0;
        
        // Calculate OJT progress
        $requiredHours = $student->required_ojt_hours ?? 0;
        $renderedHours = $student->hours_rendered ?? 0;
        $progressPct = $requiredHours > 0 ? ($renderedHours / $requiredHours) * 100 : 0;
        $remainingHours = max(0, $requiredHours - $renderedHours);
        
        return [
            'total' => $totalDays,
            'present' => $presentDays,
            'late' => $lateDays,
            'absent' => $absentDays,
            'excused' => $excusedDays,
            'attendanceRate' => round($attendanceRate, 1),
            'required' => $requiredHours,
            'completed' => $renderedHours,
            'progressPct' => round($progressPct, 1),
            'remaining' => $remainingHours
        ];
    }

    public function studentAttendance($ojtId, Request $request)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            // Super Admin can view any student's attendance
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->findOrFail($ojtId);
        } else {
            // Regular supervisor can only view their assigned students' attendance
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Get week parameter (default to current week)
        $week = $request->get('week', 1);
        
        // Get DTR records grouped by weeks
        $weeklyAttendance = $this->getWeeklyAttendance($student->schoolInformation->personalInformation->student_id, $week);
        
        // Calculate attendance statistics
        $stats = $this->calculateAttendanceStats($student);

        return view('supervisor.student_attendance', compact('student', 'weeklyAttendance', 'stats', 'week'));
    }

    /**
     * Get weekly attendance data with pagination
     */
    private function getWeeklyAttendance($studentId, $currentWeek = 1)
    {
        // Get all DTR records for the student
        $allRecords = DailyTimeRecord::where('student_id', $studentId)
            ->orderBy('date', 'asc')
            ->get();

        if ($allRecords->isEmpty()) {
            return [
                'records' => collect(),
                'weeks' => [],
                'currentWeek' => 1,
                'totalWeeks' => 0,
                'weekDates' => null
            ];
        }

        // Group records by week
        $weeks = [];
        $weekNumber = 1;
        $currentWeekRecords = collect();
        $lastWeekStart = null;

        foreach ($allRecords as $record) {
            $recordDate = Carbon::parse($record->date);
            $weekStart = $recordDate->copy()->startOfWeek();

            // If this is a new week, save the previous week and start a new one
            if ($lastWeekStart && !$weekStart->isSameDay($lastWeekStart)) {
                $weeks[$weekNumber] = [
                    'records' => $currentWeekRecords,
                    'startDate' => $lastWeekStart,
                    'endDate' => $lastWeekStart->copy()->endOfWeek()
                ];
                $weekNumber++;
                $currentWeekRecords = collect();
            }

            $currentWeekRecords->push($record);
            $lastWeekStart = $weekStart;
        }

        // Add the last week
        if ($currentWeekRecords->isNotEmpty()) {
            $weeks[$weekNumber] = [
                'records' => $currentWeekRecords,
                'startDate' => $lastWeekStart,
                'endDate' => $lastWeekStart->copy()->endOfWeek()
            ];
        }

        // Get the requested week data
        $requestedWeek = $weeks[$currentWeek] ?? null;
        
        return [
            'records' => $requestedWeek ? $requestedWeek['records'] : collect(),
            'weeks' => $weeks,
            'currentWeek' => $currentWeek,
            'totalWeeks' => count($weeks),
            'weekDates' => $requestedWeek ? [
                'start' => $requestedWeek['startDate'],
                'end' => $requestedWeek['endDate']
            ] : null
        ];
    }

    public function createEvaluation($ojtId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            // Super Admin can evaluate any student
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->findOrFail($ojtId);
        } else {
            // Regular supervisor can only evaluate their assigned students
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->findOrFail($ojtId);
        }

        return view('supervisor.evaluation_create', compact('student'));
    }

    public function storeEvaluation(Request $request, $ojtId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            // Super Admin can evaluate any student
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->findOrFail($ojtId);
        } else {
            // Regular supervisor can only evaluate their assigned students
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('supervisor_fname', $supervisorName)
                ->findOrFail($ojtId);
        }

        $validated = $request->validate([
            'evaluation_period' => 'required|string|max:100',
            'technical_skills' => 'required|integer|min:1|max:5',
            'work_quality' => 'required|integer|min:1|max:5',
            'punctuality' => 'required|integer|min:1|max:5',
            'communication' => 'required|integer|min:1|max:5',
            'teamwork' => 'required|integer|min:1|max:5',
            'initiative' => 'required|integer|min:1|max:5',
            'overall_rating' => 'required|integer|min:1|max:5',
            'strengths' => 'nullable|string|max:1000',
            'areas_for_improvement' => 'nullable|string|max:1000',
            'recommendations' => 'nullable|string|max:1000',
            'supervisor_comments' => 'nullable|string|max:1000'
        ]);

        // Store evaluation in OJT remarks for now (until we create evaluations table)
        $evaluationData = [
            'evaluation_date' => now()->format('Y-m-d'),
            'period' => $validated['evaluation_period'],
            'ratings' => [
                'technical_skills' => $validated['technical_skills'],
                'work_quality' => $validated['work_quality'],
                'punctuality' => $validated['punctuality'],
                'communication' => $validated['communication'],
                'teamwork' => $validated['teamwork'],
                'initiative' => $validated['initiative'],
                'overall' => $validated['overall_rating']
            ],
            'feedback' => [
                'strengths' => $validated['strengths'],
                'improvements' => $validated['areas_for_improvement'],
                'recommendations' => $validated['recommendations'],
                'comments' => $validated['supervisor_comments']
            ]
        ];

        // Update OJT record with evaluation
        $currentRemarks = $student->remarks ? json_decode($student->remarks, true) : [];
        if (!is_array($currentRemarks)) {
            $currentRemarks = ['previous_remarks' => $student->remarks];
        }
        
        $currentRemarks['evaluations'][] = $evaluationData;
        
        $student->update([
            'remarks' => json_encode($currentRemarks)
        ]);
        
        return redirect()->route('supervisor.students.show', $ojtId)
            ->with('success', 'Evaluation submitted successfully');
    }


}