<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\OjtInfomation;
use App\Models\Evaluation;
use App\Models\PersonalInformation;
use App\Models\Task;
use App\Models\DailyTimeRecord;
use App\Models\Office;
use App\Models\User;
use Carbon\Carbon;

class SupervisorController extends Controller
{
    /**
     * Fix legacy supervisor manual attendance rows that were auto-marked as approved.
     */
    private function normalizeIncorrectAutoApprovedAttendance($studentId = null): void
    {
        $supervisorIdentifiers = User::whereHas('role', function ($query) {
                $query->whereIn('slug', ['supervisor', 'super_admin']);
            })
            ->get()
            ->flatMap(function ($user) {
                return array_filter([$user->name, (string) $user->id]);
            })
            ->unique()
            ->values()
            ->all();

        if (empty($supervisorIdentifiers)) {
            return;
        }

        $query = DailyTimeRecord::where('supervisor_approved', true)
            ->whereIn('approved_by', $supervisorIdentifiers)
            ->whereNotNull('approved_at')
            ->whereNotNull('created_at')
            ->whereRaw('ABS(EXTRACT(EPOCH FROM (approved_at - created_at))) <= 5');

        if ($studentId !== null) {
            $query->where('student_id', $studentId);
        }

        $query->update([
            'supervisor_approved' => false,
            'approved_at' => null,
            'approved_by' => null,
        ]);
    }

    /**
     * Supervisor Dashboard
     * SUPERVISOR FUNCTIONALITY:
     * 1. Add new students under their supervision
     * 2. View assigned students and their profiles
     * 3. Manipulate OJT status (update student's current OJT stage/progress)
     * 4. Task Management - Assign tasks, review completion
     * 5. Attendance Management - Record/approve daily attendance
     * 6. Generate weekly attendance reports
     * 7. Post announcements for assigned students
     * LIMITATIONS: Cannot approve/reject leave requests (Coordinator handles this)
     */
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
                ->where('company_institution', $supervisorName)
                ->get();
        }

        // Calculate metrics for assigned students
        $totalAssigned = $assignedStudents->count();
        $activeStudents = $assignedStudents->where('ojt_status', 'Ongoing')->count();
        $completedStudents = $assignedStudents->where('ojt_status', 'Completed')->count();

        // Get recent attendance records for assigned students
        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all attendance records
            $recentAttendance = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
                ->orderBy('date', 'desc')
                ->limit(10)
                ->get();

            $pendingApprovals = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
                ->where('date', '>=', now()->subDays(7))
                ->where('supervisor_approved', false)
                ->orderBy('date', 'desc')
                ->get();
        } else {
            // Regular supervisor sees only their students' attendance
            $supervisorName = $user->name;
            $recentAttendance = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
                ->whereHas('ojtInformation', function($query) use ($supervisorName) {
                    $query->where('company_institution', $supervisorName);
                })
                ->orderBy('date', 'desc')
                ->limit(10)
                ->get();

            $pendingApprovals = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
                ->whereHas('ojtInformation', function($query) use ($supervisorName) {
                    $query->where('company_institution', $supervisorName);
                })
                ->where('date', '>=', now()->subDays(7))
                ->where('supervisor_approved', false)
                ->orderBy('date', 'desc')
                ->get();
        }

        // Task statistics (same as admin)
        if ($user->role->slug === 'super_admin') {
            $taskStats = [
                'pending' => Task::where('status', 'Assigned')->count(),
                'in_progress' => Task::where('status', 'In Progress')->count(),
                'completed' => Task::where('status', 'Completed')->count(),
                'overdue' => Task::where('status', 'Assigned')
                    ->where('deadline', '<', now())
                    ->count(),
            ];
        } else {
            $supervisorName = $user->name;
            $taskStats = [
                'pending' => Task::assignedBy($supervisorName)->where('status', 'Assigned')->count(),
                'in_progress' => Task::assignedBy($supervisorName)->where('status', 'In Progress')->count(),
                'completed' => Task::assignedBy($supervisorName)->where('status', 'Completed')->count(),
                'overdue' => Task::assignedBy($supervisorName)
                    ->where('status', 'Assigned')
                    ->where('deadline', '<', now())
                    ->count(),
            ];
        }

        // Evaluation statistics (same as admin)
        if ($user->role->slug === 'super_admin') {
            $evaluationStats = [
                'pending' => DB::table('ojt_infomation')->where('ojt_status', 'Pending')->count(),
                'ongoing' => DB::table('ojt_infomation')->where('ojt_status', 'Ongoing')->count(),
                'completed' => DB::table('ojt_infomation')->where('ojt_status', 'Completed')->count(),
                'total_students' => PersonalInformation::count(),
            ];
        } else {
            $supervisorName = $user->name;
            $evaluationStats = [
                'pending' => DB::table('ojt_infomation')->where('company_institution', $supervisorName)->where('ojt_status', 'Pending')->count(),
                'ongoing' => DB::table('ojt_infomation')->where('company_institution', $supervisorName)->where('ojt_status', 'Ongoing')->count(),
                'completed' => DB::table('ojt_infomation')->where('company_institution', $supervisorName)->where('ojt_status', 'Completed')->count(),
                'total_students' => $assignedStudents->count(),
            ];
        }

        // Chart Data: Bar Graph - Students by Status
        $studentsByStatus = [];
        if ($user->role->slug === 'super_admin') {
            $studentsByStatus = OjtInfomation::select('ojt_status', DB::raw('count(*) as count'))
                ->groupBy('ojt_status')
                ->pluck('count', 'ojt_status')
                ->toArray();
        } else {
            $supervisorName = $user->name;
            $studentsByStatus = OjtInfomation::where('company_institution', $supervisorName)
                ->select('ojt_status', DB::raw('count(*) as count'))
                ->groupBy('ojt_status')
                ->pluck('count', 'ojt_status')
                ->toArray();
        }

        // Chart Data: Pie Chart - Most Acquired Skills
        if ($user->role->slug === 'super_admin') {
            $topSkills = OjtInfomation::select('skills_specialization', DB::raw('count(*) as skill_count'))
                ->whereNotNull('skills_specialization')
                ->where('skills_specialization', '!=', '')
                ->groupBy('skills_specialization')
                ->orderBy('skill_count', 'desc')
                ->limit(5)
                ->get();
        } else {
            $supervisorName = $user->name;
            $topSkills = OjtInfomation::where('company_institution', $supervisorName)
                ->select('skills_specialization', DB::raw('count(*) as skill_count'))
                ->whereNotNull('skills_specialization')
                ->where('skills_specialization', '!=', '')
                ->groupBy('skills_specialization')
                ->orderBy('skill_count', 'desc')
                ->limit(5)
                ->get();
        }

        // Single query for weekly attendance — replaces 7 separate queries
        $weekStart = Carbon::now()->subDays(6)->startOfDay();
        $weeklyAttendance = [];
        for ($i = 6; $i >= 0; $i--) {
            $weeklyAttendance[Carbon::now()->subDays($i)->format('Y-m-d')] = 0;
        }

        if ($user->role->slug === 'super_admin') {
            $weeklyRows = DailyTimeRecord::selectRaw("DATE(date) as day, COUNT(*) as cnt")
                ->whereBetween('date', [$weekStart, Carbon::now()->endOfDay()])
                ->whereIn('daily_status', ['Present', 'Late'])
                ->groupByRaw('DATE(date)')
                ->pluck('cnt', 'day');
        } else {
            $supervisorName = $user->name;
            $weeklyRows = DailyTimeRecord::selectRaw("DATE(date) as day, COUNT(*) as cnt")
                ->whereBetween('date', [$weekStart, Carbon::now()->endOfDay()])
                ->whereIn('daily_status', ['Present', 'Late'])
                ->whereHas('ojtInformation', function ($query) use ($supervisorName) {
                    $query->where('company_institution', $supervisorName);
                })
                ->groupByRaw('DATE(date)')
                ->pluck('cnt', 'day');
        }

        foreach ($weeklyRows as $day => $cnt) {
            $weeklyAttendance[$day] = (int) $cnt;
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
            'taskStats' => $taskStats,
            'evaluationStats' => $evaluationStats,
            'studentsByStatus' => $studentsByStatus,
            'topSkills' => $topSkills,
            'weeklyAttendance' => $weeklyAttendance,
        ]);
    }

    /**
     * Redirect to personal information tab (default view)
     */
    public function students(Request $request)
    {
        return redirect()->route('supervisor.students.personal.index');
    }

    /**
     * Personal Information Tab - Shows only supervisor's assigned students
     */
    public function studentsPersonalIndex(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('q', '');

        // Base query for personal information
        $query = DB::table('personal_information as pi')
            ->leftJoin('school_information as si', 'pi.student_id', '=', 'si.student_id');

        // Filter by supervisor (unless super admin)
        if ($user->role->slug !== 'super_admin') {
            // For supervisors, only show students assigned to them (INNER JOIN with ojt_infomation)
            $supervisorName = $user->name;
            $query->join('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
                ->where('oi.company_institution', $supervisorName)
                ->select(
                    'pi.*',
                    'si.school_id',
                    'si.course',
                    'si.year_level',
                    'oi.ojt_id',
                    'oi.ojt_status',
                    'oi.assigned_office',
                    'oi.company_institution',
                    'oi.hte_name',
                    'oi.coordinator_fname'
                );
        } else {
            // For super admin, show all students (LEFT JOIN to include students without OJT)
            $query->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
                ->select(
                    'pi.*',
                    'si.school_id',
                    'si.course',
                    'si.year_level',
                    'oi.ojt_id',
                    'oi.ojt_status',
                    'oi.assigned_office',
                    'oi.company_institution',
                    'oi.hte_name',
                    'oi.coordinator_fname'
                );
        }

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('si.course', 'LIKE', "%{$search}%");
            });
        }

        $people = $query->orderByDesc('pi.created_at')->paginate(15)->appends(['q' => $search]);

        // Calculate statistics
        $statsQuery = DB::table('personal_information as pi')
            ->leftJoin('school_information as si', 'pi.student_id', '=', 'si.student_id');

        if ($user->role->slug !== 'super_admin') {
            // For supervisors, only count students assigned to them
            $statsQuery->join('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
                ->where('oi.company_institution', $user->name);
            
            $statistics = [
                'total' => $statsQuery->count(),
                'complete' => (clone $statsQuery)->whereNotNull('si.school_id')->count(),
                'school_only' => (clone $statsQuery)->whereNotNull('si.school_id')->count(),
                'personal_only' => 0, // Supervisors only see students with OJT records
                'ojt_enrolled' => (clone $statsQuery)->count(), // All their students have OJT
            ];
        } else {
            // For super admin, show all statistics
            $statsQuery->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id');
            
            $statistics = [
                'total' => $statsQuery->count(),
                'complete' => (clone $statsQuery)->whereNotNull('si.school_id')->whereNotNull('oi.ojt_id')->count(),
                'school_only' => (clone $statsQuery)->whereNotNull('si.school_id')->whereNull('oi.ojt_id')->count(),
                'personal_only' => (clone $statsQuery)->whereNull('si.school_id')->whereNull('oi.ojt_id')->count(),
                'ojt_enrolled' => (clone $statsQuery)->whereNotNull('oi.ojt_id')->count(),
            ];
        }

        return view('supervisor.students.personal', compact('people', 'statistics'));
    }

    /**
     * School Information Tab - Shows only supervisor's assigned students
     */
    public function studentsSchoolIndex(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('q', '');

        $query = DB::table('school_information as si')
            ->join('personal_information as pi', 'si.student_id', '=', 'pi.student_id');

        // Filter by supervisor (unless super admin)
        if ($user->role->slug !== 'super_admin') {
            // For supervisors, only show students assigned to them (INNER JOIN with ojt_infomation)
            $supervisorName = $user->name;
            $query->join('ojt_infomation as oi', 'si.student_id', '=', 'oi.student_id')
                ->where('oi.company_institution', $supervisorName)
                ->select(
                    'si.*',
                    'pi.fname',
                    'pi.lname',
                    'pi.per_id',
                    'pi.student_id',
                    'oi.ojt_id',
                    'oi.ojt_status',
                    'oi.assigned_office',
                    'oi.company_institution',
                    'oi.hte_name',
                    'oi.coordinator_fname'
                );
        } else {
            // For super admin, show all students (LEFT JOIN to include students without OJT)
            $query->leftJoin('ojt_infomation as oi', 'si.student_id', '=', 'oi.student_id')
                ->select(
                    'si.*',
                    'pi.fname',
                    'pi.lname',
                    'pi.per_id',
                    'pi.student_id',
                    'oi.ojt_id',
                    'oi.ojt_status',
                    'oi.assigned_office',
                    'oi.company_institution',
                    'oi.hte_name',
                    'oi.coordinator_fname'
                );
        }

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('si.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('si.course', 'LIKE', "%{$search}%");
            });
        }

        $schools = $query->orderByDesc('pi.created_at')->paginate(15)->appends(['q' => $search]);

        // Calculate statistics
        $statsQuery = DB::table('school_information as si')
            ->join('personal_information as pi', 'si.student_id', '=', 'pi.student_id');

        if ($user->role->slug !== 'super_admin') {
            // For supervisors, only count students assigned to them
            $statsQuery->join('ojt_infomation as oi', 'si.student_id', '=', 'oi.student_id')
                ->where('oi.company_institution', $user->name);
            
            $statistics = [
                'total' => $statsQuery->count(),
                'with_ojt' => (clone $statsQuery)->count(), // All their students have OJT
                'without_ojt' => 0, // Supervisors only see students with OJT records
            ];
        } else {
            // For super admin, show all statistics
            $statsQuery->leftJoin('ojt_infomation as oi', 'si.student_id', '=', 'oi.student_id');
            
            $statistics = [
                'total' => $statsQuery->count(),
                'with_ojt' => (clone $statsQuery)->whereNotNull('oi.ojt_id')->count(),
                'without_ojt' => (clone $statsQuery)->whereNull('oi.ojt_id')->count(),
            ];
        }

        return view('supervisor.students.school', compact('schools', 'statistics'));
    }

    /**
     * OJT Information Tab - Shows only supervisor's assigned students
     */
    public function studentsOjtIndex(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('q', '');

        $query = OjtInfomation::with(['schoolInformation.personalInformation']);

        // Filter by supervisor (unless super admin)
        if ($user->role->slug !== 'super_admin') {
            $supervisorName = $user->name;
            $query->where('company_institution', $supervisorName);
        }

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('schoolInformation.personalInformation', function($subQ) use ($search) {
                    $subQ->where('fname', 'LIKE', "%{$search}%")
                         ->orWhere('lname', 'LIKE', "%{$search}%")
                         ->orWhere('student_id', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('schoolInformation', function($subQ) use ($search) {
                    $subQ->where('course', 'LIKE', "%{$search}%");
                })
                ->orWhere('assigned_office', 'LIKE', "%{$search}%")
                ->orWhere('ojt_status', 'LIKE', "%{$search}%");
            });
        }

        $ojts = $query->orderBy('created_at', 'desc')->paginate(15)->appends(['q' => $search]);

        // Calculate statistics
        $statsQuery = OjtInfomation::query();
        
        if ($user->role->slug !== 'super_admin') {
            $statsQuery->where('company_institution', $user->name);
        }

        $statistics = [
            'total' => $statsQuery->count(),
            'ongoing' => $statsQuery->where('ojt_status', 'Ongoing')->count(),
            'completed' => $statsQuery->where('ojt_status', 'Completed')->count(),
            'pending' => $statsQuery->where('ojt_status', 'Pending')->count(),
        ];

        return view('supervisor.students.ojt', compact('ojts', 'statistics'));
    }



    public function tasks(Request $request)
    {
        $user = Auth::user();

        // Build base query
        $query = Task::with(['ojtInformation.schoolInformation.personalInformation']);

        if ($user->role->slug !== 'super_admin') {
            // Regular supervisor sees tasks for their assigned students (regardless of who assigned them)
            $supervisorName = $user->name;
            $assignedStudentIds = OjtInfomation::where('company_institution', $supervisorName)
                ->pluck('student_id');
            $query->whereIn('student_id', $assignedStudentIds);
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhereHas('ojtInformation.schoolInformation.personalInformation', function($q) use ($search) {
                      $q->where('fname', 'like', "%{$search}%")
                        ->orWhere('lname', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('office')) {
            $office = $request->office;
            $query->whereHas('ojtInformation', function ($q) use ($office) {
                $q->where('assigned_office', $office);
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply priority filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->orderBy('deadline', 'asc')->paginate(15)->withQueryString();

        // Get students for task assignment
        if ($user->role->slug === 'super_admin') {
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])->get();
        } else {
            $supervisorName = $user->name;
            $students = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('company_institution', $supervisorName)
                ->get();
        }

        $offices = $students->pluck('assigned_office')->filter()->unique()->sort()->values();
        $statuses = ['Assigned', 'In Progress', 'Submitted', 'Completed', 'Overdue'];
        $priorities = ['High', 'Medium', 'Low'];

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

        return view('supervisor.tasks', compact('tasks', 'students', 'taskStats', 'offices', 'statuses', 'priorities'));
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
                ->where('company_institution', $supervisorName)
                ->get();
        }

        return view('supervisor.task_create', compact('students'));
    }

    public function storeTask(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id' => 'required|string|exists:personal_information,student_id',
            'title' => [
                'required',
                'string',
                'max:200',
                function ($attribute, $value, $fail) {
                    // Check for numbers first
                    if (preg_match('/\d/', $value)) {
                        $fail('The task title cannot contain numbers.');
                        return;
                    }
                    // Check for special characters
                    if (preg_match('/[^a-zA-Z\s\-\']/', $value)) {
                        $fail('The task title cannot contain special characters.');
                        return;
                    }
                    // Check if all uppercase
                    if ($value === strtoupper($value) && $value !== strtolower($value)) {
                        $fail('The task title cannot be all uppercase.');
                        return;
                    }
                    // Check each word starts with capital and rest lowercase
                    $words = preg_split('/\s+/', trim($value));
                    foreach ($words as $word) {
                        $cleanWord = preg_replace('/^[-\']+|[-\']+$/', '', $word);
                        if (strlen($cleanWord) > 1) {
                            if (!ctype_upper($cleanWord[0])) {
                                $fail('Each word in the task title must start with a capital letter.');
                                return;
                            }
                            for ($i = 1; $i < strlen($cleanWord); $i++) {
                                if (ctype_alpha($cleanWord[$i]) && !in_array($cleanWord[$i-1], ['-', '\'']) && ctype_upper($cleanWord[$i])) {
                                    $fail('After the first capital letter, subsequent letters must be lowercase.');
                                    return;
                                }
                            }
                        }
                    }
                },
            ],
            'description' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Check for numbers first
                    if (preg_match('/\d/', $value)) {
                        $fail('The description cannot contain numbers.');
                        return;
                    }
                    // Check for special characters
                    if (preg_match('/[^a-zA-Z\s\-\']/', $value)) {
                        $fail('The description cannot contain special characters.');
                        return;
                    }
                    // Check if all uppercase
                    if ($value === strtoupper($value) && $value !== strtolower($value)) {
                        $fail('The description cannot be all uppercase.');
                        return;
                    }
                    // Check each word starts with capital and rest lowercase
                    $words = preg_split('/\s+/', trim($value));
                    foreach ($words as $word) {
                        $cleanWord = preg_replace('/^[-\']+|[-\']+$/', '', $word);
                        if (strlen($cleanWord) > 1) {
                            if (!ctype_upper($cleanWord[0])) {
                                $fail('Each word in the description must start with a capital letter.');
                                return;
                            }
                            for ($i = 1; $i < strlen($cleanWord); $i++) {
                                if (ctype_alpha($cleanWord[$i]) && !in_array($cleanWord[$i-1], ['-', '\'']) && ctype_upper($cleanWord[$i])) {
                                    $fail('After the first capital letter, subsequent letters must be lowercase.');
                                    return;
                                }
                            }
                        }
                    }
                },
            ],
            'deadline' => 'required|date|after:today',
            'deadline_time' => 'required|date_format:H:i',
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
        if ($user->role->slug !== 'super_admin' && $ojt->company_institution !== $user->name) {
            return back()->withErrors(['student_id' => 'You can only assign tasks to your assigned students.']);
        }

        // Combine date and time for deadline
        $deadline = $validated['deadline'] . ' ' . $validated['deadline_time'] . ':00';

        Task::create([
            'student_id' => $validated['student_id'],
            'ojt_id' => $ojt->ojt_id,
            'assigned_by' => $user->name,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'deadline' => $deadline,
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

    /**
     * View all tasks for a specific student
     */
    public function viewStudentTasks($studentId)
    {
        $user = Auth::user();
        
        // Get student information
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        
        // Build tasks query
        if ($user->role->slug === 'super_admin') {
            // Super Admin can view all tasks for any student
            $tasks = Task::where('student_id', $studentId)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // Regular supervisor can only view tasks they assigned to their students
            $supervisorName = $user->name;
            
            // First verify this student is assigned to this supervisor
            $ojt = OjtInfomation::whereHas('schoolInformation.personalInformation', function($query) use ($studentId) {
                $query->where('student_id', $studentId);
            })->first();
            
            if (!$ojt || $ojt->company_institution !== $supervisorName) {
                abort(403, 'You can only view tasks for your assigned students.');
            }
            
            $tasks = Task::where('student_id', $studentId)
                ->assignedBy($supervisorName)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        return view('supervisor.student_tasks_view', compact('student', 'tasks'));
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
                ->where('company_institution', $supervisorName)
                ->get();
        }

        return view('supervisor.task_edit', compact('task', 'students'));
    }

    public function updateTask(Request $request, $taskId)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id' => 'required|string|exists:personal_information,student_id',
            'title' => [
                'required',
                'string',
                'max:200',
                function ($attribute, $value, $fail) {
                    // Check for numbers first
                    if (preg_match('/\d/', $value)) {
                        $fail('The task title cannot contain numbers.');
                        return;
                    }
                    // Check for special characters
                    if (preg_match('/[^a-zA-Z\s\-\']/', $value)) {
                        $fail('The task title cannot contain special characters.');
                        return;
                    }
                    // Check if all uppercase
                    if ($value === strtoupper($value) && $value !== strtolower($value)) {
                        $fail('The task title cannot be all uppercase.');
                        return;
                    }
                    // Check each word starts with capital and rest lowercase
                    $words = preg_split('/\s+/', trim($value));
                    foreach ($words as $word) {
                        $cleanWord = preg_replace('/^[-\']+|[-\']+$/', '', $word);
                        if (strlen($cleanWord) > 1) {
                            if (!ctype_upper($cleanWord[0])) {
                                $fail('Each word in the task title must start with a capital letter.');
                                return;
                            }
                            for ($i = 1; $i < strlen($cleanWord); $i++) {
                                if (ctype_alpha($cleanWord[$i]) && !in_array($cleanWord[$i-1], ['-', '\'']) && ctype_upper($cleanWord[$i])) {
                                    $fail('After the first capital letter, subsequent letters must be lowercase.');
                                    return;
                                }
                            }
                        }
                    }
                },
            ],
            'description' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Check for numbers first
                    if (preg_match('/\d/', $value)) {
                        $fail('The description cannot contain numbers.');
                        return;
                    }
                    // Check for special characters
                    if (preg_match('/[^a-zA-Z\s\-\']/', $value)) {
                        $fail('The description cannot contain special characters.');
                        return;
                    }
                    // Check if all uppercase
                    if ($value === strtoupper($value) && $value !== strtolower($value)) {
                        $fail('The description cannot be all uppercase.');
                        return;
                    }
                    // Check each word starts with capital and rest lowercase
                    $words = preg_split('/\s+/', trim($value));
                    foreach ($words as $word) {
                        $cleanWord = preg_replace('/^[-\']+|[-\']+$/', '', $word);
                        if (strlen($cleanWord) > 1) {
                            if (!ctype_upper($cleanWord[0])) {
                                $fail('Each word in the description must start with a capital letter.');
                                return;
                            }
                            for ($i = 1; $i < strlen($cleanWord); $i++) {
                                if (ctype_alpha($cleanWord[$i]) && !in_array($cleanWord[$i-1], ['-', '\'']) && ctype_upper($cleanWord[$i])) {
                                    $fail('After the first capital letter, subsequent letters must be lowercase.');
                                    return;
                                }
                            }
                        }
                    }
                },
            ],
            'deadline' => 'required|date|after_or_equal:today',
            'deadline_time' => 'required|date_format:H:i',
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
        if ($user->role->slug !== 'super_admin' && $ojt->company_institution !== $user->name) {
            return back()->withErrors(['student_id' => 'You can only assign tasks to your assigned students.']);
        }

        // Combine date and time for deadline
        $deadline = $validated['deadline'] . ' ' . $validated['deadline_time'] . ':00';

        $updateData = [
            'student_id' => $validated['student_id'],
            'ojt_id' => $ojt->ojt_id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'deadline' => $deadline,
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
            $task = Task::assignedBy($supervisorName)->where('id', $taskId)->firstOrFail();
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
                ->where('company_institution', $supervisorName)
                ->get();
        }

        return view('supervisor.evaluations', compact('students'));
    }

    public function showEvaluation($ojtId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            // Super Admin can view any student's evaluation
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->findOrFail($ojtId);
        } else {
            // Regular supervisor can only view their assigned students' evaluations
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Get evaluations from the evaluations table
        $evaluations = Evaluation::where('ojt_id', $ojtId)
            ->orderBy('evaluation_date', 'desc')
            ->get();

        return view('supervisor.evaluation_show', compact('student', 'evaluations'));
    }

    public function editEvaluation($ojtId, $evaluationId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->findOrFail($ojtId);
        } else {
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Get the specific evaluation
        $evaluation = Evaluation::where('ojt_id', $ojtId)
            ->where('id', $evaluationId)
            ->firstOrFail();

        // Supervisors have full access to edit evaluations for their assigned students
        // No need to check evaluator_id - if they can access the student, they can edit the evaluation

        return view('supervisor.evaluation_edit', compact('student', 'evaluation'));
    }

    public function updateEvaluation(Request $request, $ojtId, $evaluationId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            $student = OjtInfomation::findOrFail($ojtId);
        } else {
            $supervisorName = $user->name;
            $student = OjtInfomation::where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        $validated = $request->validate([
            'evaluation_date' => 'nullable|date',
            'technical_skills' => 'required|integer|min:1|max:5',
            'work_quality' => 'nullable|integer|min:1|max:5',
            'punctuality' => 'required|integer|min:1|max:5',
            'communication' => 'required|integer|min:1|max:5',
            'teamwork' => 'required|integer|min:1|max:5',
            'initiative' => 'required|integer|min:1|max:5',
            'strengths' => 'nullable|string|max:1000',
            'areas_for_improvement' => 'nullable|string|max:1000',
            'recommendations' => 'nullable|string|max:1000',
            'supervisor_comments' => 'nullable|string|max:1000'
        ]);

        // Calculate overall rating as average of the 5 ratings
        $overallRating = round((
            $validated['technical_skills'] +
            $validated['communication'] +
            $validated['teamwork'] +
            $validated['punctuality'] +
            $validated['initiative']
        ) / 5, 1);

        // Get the evaluation
        $evaluation = Evaluation::where('ojt_id', $ojtId)
            ->where('id', $evaluationId)
            ->firstOrFail();

        // Supervisors have full access to update evaluations for their assigned students
        // No need to check evaluator_id - if they can access the student, they can update the evaluation

        // Update the evaluation
        $updateData = [
            'evaluation_date' => $validated['evaluation_date'] ?? $evaluation->evaluation_date,
            'technical_skills_rating' => $validated['technical_skills'],
            'punctuality_rating' => $validated['punctuality'],
            'communication_rating' => $validated['communication'],
            'teamwork_rating' => $validated['teamwork'],
            'initiative_rating' => $validated['initiative'],
            'overall_rating' => $overallRating,
            'strengths' => $validated['strengths'],
            'areas_for_improvement' => $validated['areas_for_improvement'],
            'recommendations' => $validated['recommendations'],
            'comments' => $validated['supervisor_comments'],
        ];

        // Only update work_quality if provided
        if (isset($validated['work_quality'])) {
            $updateData['work_quality_rating'] = $validated['work_quality'];
        }

        $evaluation->update($updateData);

        return redirect()->route('supervisor.evaluations.show', $ojtId)
            ->with('success', 'Evaluation updated successfully');
    }

    public function deleteEvaluation($ojtId, $evaluationId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            $student = OjtInfomation::findOrFail($ojtId);
        } else {
            $supervisorName = $user->name;
            $student = OjtInfomation::where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Get the evaluation
        $evaluation = Evaluation::where('ojt_id', $ojtId)
            ->where('id', $evaluationId)
            ->first();

        if (!$evaluation) {
            return response()->json(['success' => false, 'message' => 'Evaluation not found'], 404);
        }

        // Supervisors have full access to delete evaluations for their assigned students
        // No need to check evaluator_id - if they can access the student, they can delete the evaluation

        $evaluation->delete();

        return response()->json(['success' => true]);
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
                ->where('company_institution', $supervisorName)
                ->get();
        }

        return view('supervisor.reports', compact('students'));
    }

    public function generateReport($ojtId)
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            $student = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
                ->findOrFail($ojtId);
        } else {
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        $attendanceStats = $this->calculateAttendanceStats($student);

        $tasks = \App\Models\Task::where('ojt_id', $ojtId)
            ->orderBy('created_at', 'desc')
            ->get();

        $evaluation = \App\Models\SupervisorStudentEvaluation::where('ojt_id', $ojtId)
            ->latest()
            ->first();

        return view('supervisor.report_detail', compact('student', 'attendanceStats', 'tasks', 'evaluation'));
    }

    public function showStudent($ojtId)
    {
        $user = Auth::user();
        
        if ($user->role->slug === 'super_admin') {
            // Super Admin can view any student
            $student = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
                ->findOrFail($ojtId);
        } else {
            // Regular supervisor can only view their assigned students
            $supervisorName = $user->name;
            $student = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Get attendance statistics
        $attendanceStats = $this->calculateAttendanceStats($student);
        
        // Get recent attendance records
        $recentAttendance = DailyTimeRecord::where('ojt_id', $ojtId)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        return view('supervisor.student_detail', compact('student', 'attendanceStats', 'recentAttendance'));
    }

    private function calculateAttendanceStats($student)
    {
        $attendance = DailyTimeRecord::where('ojt_id', $student->ojt_id)->get();
        
        $totalDays = $attendance->count();
        $presentDays = $attendance->where('daily_status', 'Present')->count();
        $lateDays = $attendance->where('daily_status', 'Late')->count();
        $absentDays = $attendance->where('daily_status', 'Absent')->count();
        $excusedDays = $attendance->where('daily_status', 'Excused')->count();
        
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
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        $studentId = $student->schoolInformation->personalInformation->student_id;
        $this->normalizeIncorrectAutoApprovedAttendance($studentId);

        // Get attendance records for the student
        $attendance = DailyTimeRecord::where('student_id', $studentId)
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Calculate summary statistics
        $allRecords = DailyTimeRecord::where('student_id', $studentId)->get();
        
        $summary = [
            'total_days' => $allRecords->count(),
            'present_days' => $allRecords->where('daily_status', 'Present')->count(),
            'late_days' => $allRecords->where('daily_status', 'Late')->count(),
            'absent_days' => $allRecords->where('daily_status', 'Absent')->count(),
            'excused_days' => $allRecords->where('daily_status', 'Excused')->count(),
            'total_hours' => $allRecords->sum('total_hours') ?? 0,
            'attendance_rate' => $allRecords->count() > 0 
                ? round(($allRecords->whereIn('daily_status', ['Present', 'Late'])->count() / $allRecords->count()) * 100, 1) 
                : 0
        ];

        // Calculate weekly attendance data
        $weeklyData = DailyTimeRecord::where('student_id', $studentId)
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy(function($record) {
                return \Carbon\Carbon::parse($record->date)->startOfWeek()->format('Y-m-d');
            })
            ->map(function($weekRecords, $weekStart) {
                $present = $weekRecords->where('daily_status', 'Present')->count();
                $late = $weekRecords->where('daily_status', 'Late')->count();
                $absent = $weekRecords->where('daily_status', 'Absent')->count();
                
                // Count undertime (less than expected hours OR missing afternoon session)
                $undertime = $weekRecords->filter(function($record) {
                    // Undertime if: has some hours but less than 8, OR has AM session but no PM session
                    $hasAmSession = $record->am_time_in && $record->am_time_out;
                    $hasPmSession = $record->pm_time_in && $record->pm_time_out;
                    
                    return ($record->total_hours < 8 && $record->total_hours > 0) || 
                           ($hasAmSession && !$hasPmSession);
                })->count();
                
                // Count missed time in - when AM time in is missing OR PM time in is missing (but not both absent)
                $missedTimeIn = $weekRecords->filter(function($record) {
                    // Missed time in if: missing AM time in OR missing PM time in (but has some attendance)
                    $missingAmIn = !$record->am_time_in;
                    $missingPmIn = !$record->pm_time_in;
                    $hasAnyAttendance = $record->am_time_in || $record->am_time_out || $record->pm_time_in || $record->pm_time_out;
                    
                    // Count if missing either time in AND has some attendance (not fully absent)
                    return ($missingAmIn || $missingPmIn) && $hasAnyAttendance;
                })->count();
                
                // Count missed time out - when AM time out is missing OR PM time out is missing (but has time in)
                $missedTimeOut = $weekRecords->filter(function($record) {
                    // Missed time out if: has time in but missing time out
                    $missingAmOut = $record->am_time_in && !$record->am_time_out;
                    $missingPmOut = $record->pm_time_in && !$record->pm_time_out;
                    
                    return $missingAmOut || $missingPmOut;
                })->count();
                
                $totalHours = $weekRecords->sum('total_hours');
                
                return [
                    'week_start' => $weekStart,
                    'week_end' => \Carbon\Carbon::parse($weekStart)->endOfWeek()->format('Y-m-d'),
                    'present' => $present,
                    'late' => $late,
                    'absent' => $absent,
                    'undertime' => $undertime,
                    'missed_time_in' => $missedTimeIn,
                    'missed_time_out' => $missedTimeOut,
                    'total_hours' => round($totalHours, 2),
                    'total_days' => $weekRecords->count()
                ];
            })
            ->values()
            ->map(function($week, $index) {
                $week['week_number'] = $index + 1;
                return $week;
            });

        return view('supervisor.student_attendance', compact('student', 'summary', 'weeklyData'))
            ->with('records', $attendance);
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
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Check if evaluation already exists for this student
        $existingEvaluation = Evaluation::where('ojt_id', $ojtId)->first();
        
        if ($existingEvaluation) {
            // Redirect to edit the existing evaluation instead
            return redirect()->route('supervisor.evaluations.edit', ['ojtId' => $ojtId, 'evaluationId' => $existingEvaluation->id])
                ->with('info', 'An evaluation already exists for this student. You can edit it here.');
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
                ->where('company_institution', $supervisorName)
                ->findOrFail($ojtId);
        }

        // Check if evaluation already exists for this student
        $existingEvaluation = Evaluation::where('ojt_id', $ojtId)->first();
        
        if ($existingEvaluation) {
            return redirect()->route('supervisor.evaluations.edit', ['ojtId' => $ojtId, 'evaluationId' => $existingEvaluation->id])
                ->with('error', 'An evaluation already exists for this student. Please edit the existing evaluation instead.');
        }

        $validated = $request->validate([
            'evaluation_date' => 'nullable|date',
            'technical_skills' => 'required|integer|min:1|max:5',
            'work_quality' => 'required|integer|min:1|max:5',
            'punctuality' => 'required|integer|min:1|max:5',
            'communication' => 'required|integer|min:1|max:5',
            'teamwork' => 'required|integer|min:1|max:5',
            'initiative' => 'required|integer|min:1|max:5',
            'strengths' => 'nullable|string|max:1000',
            'areas_for_improvement' => 'nullable|string|max:1000',
            'recommendations' => 'nullable|string|max:1000',
            'comments' => 'nullable|string|max:1000'
        ]);

        // Calculate overall rating as average of the 5 ratings
        $overallRating = round((
            $validated['technical_skills'] +
            $validated['communication'] +
            $validated['teamwork'] +
            $validated['punctuality'] +
            $validated['initiative']
        ) / 5, 1);

        // Create evaluation in the evaluations table
        Evaluation::create([
            'student_id' => $student->schoolInformation->personalInformation->student_id,
            'ojt_id' => $ojtId,
            'evaluator_id' => $user->id,
            'evaluation_type' => 'performance',
            'evaluation_date' => $validated['evaluation_date'] ?? now(),
            'evaluation_period' => now()->format('F Y'),
            'technical_skills_rating' => $validated['technical_skills'],
            'work_quality_rating' => $validated['work_quality'],
            'punctuality_rating' => $validated['punctuality'],
            'communication_rating' => $validated['communication'],
            'teamwork_rating' => $validated['teamwork'],
            'initiative_rating' => $validated['initiative'],
            'overall_rating' => $overallRating,
            'strengths' => $validated['strengths'],
            'areas_for_improvement' => $validated['areas_for_improvement'],
            'recommendations' => $validated['recommendations'],
            'comments' => $validated['comments'],
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Notify the coordinator assigned to this student
        $coordinatorName = $student->coordinator_fname ?? null;
        if ($coordinatorName) {
            $coordinator = User::where('name', $coordinatorName)->first();
            if ($coordinator) {
                $studentName = $student->schoolInformation->personalInformation->fname
                    . ' ' . $student->schoolInformation->personalInformation->lname;
                $coordinator->notify(new \App\Notifications\OjtNotification(
                    'Evaluation Submitted',
                    "Supervisor {$user->name} submitted an evaluation for {$studentName}.",
                    'info'
                ));
            }
        }

        return redirect()->route('supervisor.evaluations')
            ->with('success', 'Evaluation submitted successfully for ' . $student->schoolInformation->personalInformation->fname . ' ' . $student->schoolInformation->personalInformation->lname);
    }

    /**
     * View attendance records for all supervisor's students
     * Uses EXACT same query structure as admin, filtered by supervisor
     */
    public function attendanceRecords(Request $request)
    {
        $user = Auth::user();
        $this->normalizeIncorrectAutoApprovedAttendance();
        $latestRecordConstraint = "dtr.id = (
            SELECT dtr_latest.id
            FROM daily_time_records as dtr_latest
            WHERE dtr_latest.student_id = dtr.student_id
            ORDER BY dtr_latest.date DESC, dtr_latest.id DESC
            LIMIT 1
        )";

        // Build base query
        $query = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->select(
                'dtr.*',
                'dtr.id as dtr_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'oi.ojt_id',
                'oi.assigned_office',
                'oi.company_institution',
                'oi.coordinator_fname',
                'oi.ojt_status'
            );

        $query->whereRaw($latestRecordConstraint);

        // Filter by supervisor (unless super admin)
        if ($user->role->slug !== 'super_admin') {
            $supervisorName = $user->name;
            $query->where('oi.company_institution', $supervisorName);
        }

        // Apply filters (same as admin)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('office')) {
            $query->where('oi.assigned_office', $request->office);
        }

        if ($request->filled('status')) {
            $query->where('dtr.daily_status', $request->status);
        }

        if ($request->filled('approval')) {
            if ($request->approval === 'approved') {
                $query->where('dtr.supervisor_approved', true);
            } elseif ($request->approval === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('dtr.supervisor_approved')
                        ->orWhere('dtr.supervisor_approved', false);
                });
            }
        }

        if ($request->filled('period')) {
            $today = Carbon::today();
            $period = $request->period;

            if ($period === 'today') {
                $query->whereDate('dtr.date', $today);
            } elseif ($period === 'this_week') {
                $query->whereBetween('dtr.date', [
                    $today->copy()->startOfWeek()->format('Y-m-d'),
                    $today->copy()->endOfWeek()->format('Y-m-d'),
                ]);
            } elseif ($period === 'this_month') {
                $query->whereYear('dtr.date', $today->year)
                    ->whereMonth('dtr.date', $today->month);
            } elseif ($period === 'unverified') {
                $query->where(function ($q) {
                    $q->whereNull('dtr.supervisor_approved')
                        ->orWhere('dtr.supervisor_approved', false);
                });
            }
        }

        if ($request->filled('date_from')) {
            $query->where('dtr.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('dtr.date', '<=', $request->date_to);
        }

        if ($request->filled('week')) {
            $weekStart = \Carbon\Carbon::parse($request->week)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            $query->whereBetween('dtr.date', [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')]);
        }

        // Apply sorting (same as admin)
        $sortBy = $request->get('sort', 'date');
        $sortOrder = in_array($request->get('order'), ['asc', 'desc']) ? $request->get('order') : 'desc';

        switch ($sortBy) {
            case 'name':
                $query->orderBy('pi.lname', $sortOrder)->orderBy('pi.fname', $sortOrder);
                break;
            case 'office':
                $query->orderBy('oi.assigned_office', $sortOrder);
                break;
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
        $officesQuery = DB::table('ojt_infomation')
            ->select('assigned_office')
            ->distinct()
            ->whereNotNull('assigned_office');
        
        if ($user->role->slug !== 'super_admin') {
            $officesQuery->where('company_institution', $user->name);
        }
        
        $offices = $officesQuery->orderBy('assigned_office')->pluck('assigned_office');

        $statuses = ['Present', 'Late', 'Absent', 'Excused'];
        $approvalOptions = [
            'approved' => 'Approved',
            'pending' => 'Pending Approval',
        ];
        $periodOptions = [
            'today' => 'Today',
            'this_week' => 'This Week',
            'this_month' => 'This Month',
            'unverified' => 'Needs Approval',
        ];

        // Calculate summary statistics
        $totalRecords = $attendanceRecords->total();
        
        $statsQuery = DB::table('daily_time_records as dtr')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->whereRaw($latestRecordConstraint);
        
        if ($user->role->slug !== 'super_admin') {
            $statsQuery->where('oi.company_institution', $user->name);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $statsQuery->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
                ->where(function($q) use ($search) {
                    $q->where('pi.fname', 'LIKE', "%{$search}%")
                      ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                      ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                      ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
                });
        }

        if ($request->filled('office')) {
            $statsQuery->where('oi.assigned_office', $request->office);
        }

        if ($request->filled('status')) {
            $statsQuery->where('dtr.daily_status', $request->status);
        }

        if ($request->filled('approval')) {
            if ($request->approval === 'approved') {
                $statsQuery->where('dtr.supervisor_approved', true);
            } elseif ($request->approval === 'pending') {
                $statsQuery->where(function ($q) {
                    $q->whereNull('dtr.supervisor_approved')
                        ->orWhere('dtr.supervisor_approved', false);
                });
            }
        }

        if ($request->filled('period')) {
            $today = Carbon::today();
            $period = $request->period;

            if ($period === 'today') {
                $statsQuery->whereDate('dtr.date', $today);
            } elseif ($period === 'this_week') {
                $statsQuery->whereBetween('dtr.date', [
                    $today->copy()->startOfWeek()->format('Y-m-d'),
                    $today->copy()->endOfWeek()->format('Y-m-d'),
                ]);
            } elseif ($period === 'this_month') {
                $statsQuery->whereYear('dtr.date', $today->year)
                    ->whereMonth('dtr.date', $today->month);
            } elseif ($period === 'unverified') {
                $statsQuery->where(function ($q) {
                    $q->whereNull('dtr.supervisor_approved')
                        ->orWhere('dtr.supervisor_approved', false);
                });
            }
        }

        if ($request->filled('date_from')) {
            $statsQuery->where('dtr.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $statsQuery->where('dtr.date', '<=', $request->date_to);
        }

        if ($request->filled('week')) {
            $weekStart = \Carbon\Carbon::parse($request->week)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            $statsQuery->whereBetween('dtr.date', [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')]);
        }
        
        $presentCount = (clone $statsQuery)->where('dtr.daily_status', 'Present')->count();
        $lateCount = (clone $statsQuery)->where('dtr.daily_status', 'Late')->count();
        $absentCount = (clone $statsQuery)->where('dtr.daily_status', 'Absent')->count();
        $excusedCount = (clone $statsQuery)->where('dtr.daily_status', 'Excused')->count();

        $attendanceStats = [
            'total_records' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        // Get all students for the "Add Attendance" modal
        $studentsQuery = DB::table('personal_information as pi')
            ->join('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id');
        
        if ($user->role->slug !== 'super_admin') {
            $studentsQuery->where('oi.company_institution', $user->name);
        }
        
        $allStudents = $studentsQuery
            ->select('pi.student_id', 'pi.fname', 'pi.lname', 'pi.student_id as student_number')
            ->orderBy('pi.lname')
            ->orderBy('pi.fname')
            ->get();

        return view('supervisor.attendance.index', compact('attendanceRecords', 'offices', 'statuses', 'attendanceStats', 'allStudents', 'approvalOptions', 'periodOptions'));
    }

    /**
     * Store Manual Attendance - Supervisor can manually add attendance for their OJT students
     */
    public function storeManualAttendance(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'student_id' => 'required|exists:personal_information,student_id',
            'attendance_date' => 'required|date',
            'daily_status' => 'required|in:Present,Late,Absent,Excused',
        ]);

        // Verify this student is under this supervisor (unless super admin)
        $studentQuery = DB::table('ojt_infomation')
            ->where('student_id', $request->student_id);
        
        if ($user->role->slug !== 'super_admin') {
            $studentQuery->where('company_institution', $user->name);
        }
        
        $student = $studentQuery->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'You can only add attendance for your assigned students.'], 403);
        }

        // Check if attendance already exists for this date
        $existing = DailyTimeRecord::where('student_id', $request->student_id)
            ->where('date', $request->attendance_date)
            ->first();

        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Attendance record already exists for this date.'], 400);
        }

        // Create attendance record
        $dtr = new DailyTimeRecord();
        $dtr->student_id = $request->student_id;
        $dtr->ojt_id = $student->ojt_id;
        $dtr->date = $request->attendance_date;
        $dtr->am_time_in = $request->am_time_in ? $request->attendance_date . ' ' . $request->am_time_in : null;
        $dtr->am_time_out = $request->am_time_out ? $request->attendance_date . ' ' . $request->am_time_out : null;
        $dtr->pm_time_in = $request->pm_time_in ? $request->attendance_date . ' ' . $request->pm_time_in : null;
        $dtr->pm_time_out = $request->pm_time_out ? $request->attendance_date . ' ' . $request->pm_time_out : null;
        $dtr->daily_status = $request->daily_status;
        $dtr->remarks = $request->remarks;
        $dtr->supervisor_approved = false;
        $dtr->approved_by = null;
        $dtr->approved_at = null;
        $dtr->save();

        return response()->json(['success' => true, 'message' => 'Attendance added successfully.']);
    }

    /**
     * Show DTR - Supervisor can view attendance details for their students
     */
    public function showDTR($dtrId)
    {
        $user = Auth::user();

        $dtr = DailyTimeRecord::findOrFail($dtrId);

        // Verify this student is under this supervisor (unless super admin)
        $studentQuery = DB::table('ojt_infomation')
            ->where('student_id', $dtr->student_id);
        
        if ($user->role->slug !== 'super_admin') {
            $studentQuery->where('company_institution', $user->name);
        }
        
        $student = $studentQuery->first();

        if (!$student) {
            abort(403, 'You can only view attendance for your assigned students.');
        }

        // Get student information
        $studentInfo = DB::table('personal_information as pi')
            ->join('school_information as si', 'pi.student_id', '=', 'si.student_id')
            ->where('pi.student_id', $dtr->student_id)
            ->select('pi.*', 'si.student_id', 'si.course', 'si.year_level')
            ->first();

        return view('supervisor.dtr_show', compact('dtr', 'studentInfo'));
    }

    /**
     * Edit DTR - Supervisor can edit attendance for their students
     */
    public function editDTR($dtrId)
    {
        $user = Auth::user();

        $dtr = DailyTimeRecord::findOrFail($dtrId);

        // Verify this student is under this supervisor (unless super admin)
        $studentQuery = DB::table('ojt_infomation')
            ->where('student_id', $dtr->student_id);
        
        if ($user->role->slug !== 'super_admin') {
            $studentQuery->where('company_institution', $user->name);
        }
        
        $student = $studentQuery->first();

        if (!$student) {
            abort(403, 'You can only edit attendance for your assigned students.');
        }

        // Get student information
        $studentInfo = DB::table('personal_information as pi')
            ->join('school_information as si', 'pi.student_id', '=', 'si.student_id')
            ->where('pi.student_id', $dtr->student_id)
            ->select('pi.*', 'si.student_id', 'si.course', 'si.year_level')
            ->first();

        $returnUrl = request('return');

        return view('supervisor.dtr_edit', compact('dtr', 'studentInfo', 'returnUrl'));
    }

    /**
     * Update DTR - Supervisor can update attendance for their students
     */
    public function updateDTR(Request $request, $dtrId)
    {
        $user = Auth::user();

        $dtr = DailyTimeRecord::findOrFail($dtrId);

        // Verify this student is under this supervisor (unless super admin)
        $studentQuery = DB::table('ojt_infomation')
            ->where('student_id', $dtr->student_id);
        
        if ($user->role->slug !== 'super_admin') {
            $studentQuery->where('company_institution', $user->name);
        }
        
        $student = $studentQuery->first();

        if (!$student) {
            return redirect()->back()->with('error', 'You can only edit attendance for your assigned students.');
        }

        $request->validate([
            'date' => 'required|date',
            'am_time_in' => 'nullable|date_format:H:i',
            'am_time_out' => 'nullable|date_format:H:i',
            'pm_time_in' => 'nullable|date_format:H:i',
            'pm_time_out' => 'nullable|date_format:H:i',
            'daily_status' => 'required|in:Present,Late,Absent,Excused',
        ]);

        $dtr->date = $request->date;
        $dtr->am_time_in = $request->am_time_in ? $request->date . ' ' . $request->am_time_in : null;
        $dtr->am_time_out = $request->am_time_out ? $request->date . ' ' . $request->am_time_out : null;
        $dtr->pm_time_in = $request->pm_time_in ? $request->date . ' ' . $request->pm_time_in : null;
        $dtr->pm_time_out = $request->pm_time_out ? $request->date . ' ' . $request->pm_time_out : null;
        $dtr->daily_status = $request->daily_status;
        $dtr->remarks = $request->remarks;
        $dtr->save();

        $returnUrl = $request->input('return_url');

        if ($returnUrl && \Illuminate\Support\Str::startsWith($returnUrl, url('/'))) {
            return redirect()->to($returnUrl)->with('success', 'Attendance updated successfully.');
        }

        return redirect()->route('supervisor.attendance')->with('success', 'Attendance updated successfully.');
    }

    /**
     * Delete DTR - Supervisor can delete attendance for their students
     */
    public function deleteDTR($dtrId)
    {
        $user = Auth::user();

        $dtr = DailyTimeRecord::findOrFail($dtrId);

        // Verify this student is under this supervisor (unless super admin)
        $studentQuery = DB::table('ojt_infomation')
            ->where('student_id', $dtr->student_id);
        
        if ($user->role->slug !== 'super_admin') {
            $studentQuery->where('company_institution', $user->name);
        }
        
        $student = $studentQuery->first();

        if (!$student) {
            return redirect()->back()->with('error', 'You can only delete attendance for your assigned students.');
        }

        $dtr->delete();

        $returnUrl = request('return_url');

        if ($returnUrl && \Illuminate\Support\Str::startsWith($returnUrl, url('/'))) {
            return redirect()->to($returnUrl)->with('success', 'Attendance deleted successfully.');
        }

        return redirect()->route('supervisor.attendance')->with('success', 'Attendance deleted successfully.');
    }

    public function deleteAllStudentAttendance($studentId)
    {
        $user = Auth::user();

        $studentQuery = PersonalInformation::where('student_id', $studentId);

        if ($user->role->slug !== 'super_admin') {
            $studentQuery->whereExists(function ($query) use ($user) {
                $query->select(DB::raw(1))
                    ->from('ojt_infomation as oi')
                    ->whereColumn('oi.student_id', 'personal_information.student_id')
                    ->where('oi.company_institution', $user->name);
            });
        }

        $student = $studentQuery->firstOrFail();

        DailyTimeRecord::where('student_id', $studentId)->delete();

        return redirect()->route('supervisor.attendance')->with(
            'success',
            "All attendance records for {$student->fname} {$student->lname} deleted successfully!"
        );
    }

    /**
     * Approve/Verify Attendance - Supervisor can approve attendance for their students
     */
    public function approveAttendance($dtrId)
    {
        $user = Auth::user();
        $supervisorName = $user->name;

        $dtr = DailyTimeRecord::findOrFail($dtrId);

        // Verify this student is under this supervisor (skip for super_admin)
        if ($user->role->slug !== 'super_admin') {
            $student = DB::table('ojt_infomation')
                ->where('student_id', $dtr->student_id)
                ->where('company_institution', $supervisorName)
                ->first();

            if (!$student) {
                return redirect()->back()->with('error', 'You can only approve attendance for your assigned students.');
            }
        }

        // Toggle approval status
        if ($dtr->supervisor_approved) {
            $dtr->update([
                'supervisor_approved' => false,
                'approved_at' => null,
                'approved_by' => null,
            ]);
            $message = 'Attendance approval revoked.';
        } else {
            $dtr->update([
                'supervisor_approved' => true,
                'approved_at' => now(),
                'approved_by' => $user->name,
            ]);
            $message = 'Attendance approved successfully.';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * OJT Feedback - View Only (Supervisor sees feedback for their students)
     */
    public function ojtFeedback(Request $request)
    {
        $supervisorId = auth()->id();
        
        // Get supervisor's office
        $supervisorOffice = DB::table('offices')->where('supervisor_id', $supervisorId)->first();
        
        $query = DB::table('ojt_feedback as of')
            ->join('personal_information as pi', 'of.student_id', '=', 'pi.student_id')
            ->leftJoin('offices as o', 'of.office_id', '=', 'o.id')
            ->leftJoin('users as u', 'of.reviewed_by', '=', 'u.id')
            ->select(
                'of.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'o.name as office_name',
                'u.name as reviewer_name'
            );

        // Filter to show only feedback from students in supervisor's office
        if ($supervisorOffice) {
            $query->where('of.office_id', $supervisorOffice->id);
        } else {
            // If supervisor has no office, show no feedback
            $query->whereRaw('1 = 0');
        }

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('of.feedback', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('of.status', $request->status);
        }

        if ($request->filled('rating')) {
            $query->where('of.rating', $request->rating);
        }

        if ($request->filled('type')) {
            $query->where('of.feedback_type', $request->type);
        }

        $feedbacks = $query->orderBy('of.created_at', 'desc')->paginate(20)->appends($request->query());

        // Statistics
        $stats = [
            'total' => DB::table('ojt_feedback')->where('office_id', $supervisorOffice->id ?? 0)->count(),
            'pending' => DB::table('ojt_feedback')->where('office_id', $supervisorOffice->id ?? 0)->where('status', 'pending')->count(),
            'reviewed' => DB::table('ojt_feedback')->where('office_id', $supervisorOffice->id ?? 0)->where('status', 'reviewed')->count(),
            'resolved' => DB::table('ojt_feedback')->where('office_id', $supervisorOffice->id ?? 0)->where('status', 'resolved')->count(),
            'avg_rating' => round(DB::table('ojt_feedback')->where('office_id', $supervisorOffice->id ?? 0)->whereNotNull('rating')->avg('rating'), 1)
        ];

        return view('supervisor.ojt_feedback', compact('feedbacks', 'stats'));
    }

    /**
     * View single feedback detail (View Only)
     */
    public function viewFeedback($id)
    {
        $supervisorId = auth()->id();
        $supervisorOffice = DB::table('offices')->where('supervisor_id', $supervisorId)->first();
        
        $feedback = DB::table('ojt_feedback as of')
            ->join('personal_information as pi', 'of.student_id', '=', 'pi.student_id')
            ->leftJoin('offices as o', 'of.office_id', '=', 'o.id')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->leftJoin('users as u', 'of.reviewed_by', '=', 'u.id')
            ->select(
                'of.*',
                'pi.fname',
                'pi.lname',
                'pi.email',
                'pi.student_id as student_number',
                'o.name as office_name',
                'o.address as office_address',
                'oi.company_institution',
                'oi.ojt_status',
                'u.name as reviewer_name'
            )
            ->where('of.id', $id)
            ->where('of.office_id', $supervisorOffice->id ?? 0)
            ->first();

        if (!$feedback) {
            abort(404, 'Feedback not found or access denied');
        }

        return view('supervisor.feedback_view', compact('feedback'));
    }

    /**
     * Display office information for supervisor (View Only)
     * Shows the office assigned to the supervisor and student statistics
     */
    public function manageOffice(Request $request)
    {
        $supervisorId = auth()->id();
        $supervisorName = auth()->user()->name;
        
        // Get offices assigned to this supervisor (both by ID and name)
        $query = Office::with('supervisor')
            ->withCount('students')
            ->where(function($q) use ($supervisorId, $supervisorName) {
                $q->where('supervisor_id', $supervisorId)
                  ->orWhere('supervisor_name', $supervisorName);
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supervisor_filter')) {
            if ($request->supervisor_filter === 'assigned') {
                $query->where(function ($q) {
                    $q->whereNotNull('supervisor_id')
                        ->orWhereNotNull('supervisor_name');
                });
            } elseif ($request->supervisor_filter === 'unassigned') {
                $query->whereNull('supervisor_id')
                    ->whereNull('supervisor_name');
            }
        }

        if ($request->filled('capacity_filter')) {
            $subquery = '(select count(*) from "ojt_infomation" where "offices"."name" = "ojt_infomation"."assigned_office" and "ojt_infomation"."deleted_at" is null)';
            if ($request->capacity_filter === 'available') {
                $query->whereRaw($subquery . ' < capacity');
            } elseif ($request->capacity_filter === 'full') {
                $query->whereRaw($subquery . ' >= capacity');
            }
        }
        
        $offices = $query->orderBy('name')->paginate(15)->withQueryString();
        
        // Add available_slots attribute to each office
        foreach ($offices as $office) {
            $office->available_slots = max(0, $office->capacity - $office->students_count);
        }
        
        return view('supervisor.office', compact('offices'));
    }

    /**
     * Show office details for supervisor (View Only)
     * Only shows offices that the supervisor is assigned to
     */
    public function showOffice(Office $office)
    {
        $supervisorId = auth()->id();
        $supervisorName = auth()->user()->name;
        
        // Check if this supervisor has access to this office
        if ($office->supervisor_id !== $supervisorId && $office->supervisor_name !== $supervisorName) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have access to view this office.'
                ], 403);
            }
            
            return redirect()->route('supervisor.office')
                ->with('error', 'You do not have access to view this office.');
        }
        
        $office->load('supervisor', 'students');
        
        if (request()->expectsJson()) {
            return response()->json([
                'office' => $office,
                'students_count' => $office->students->count(),
                'available_slots' => max(0, $office->capacity - $office->students->count())
            ]);
        }

        return view('supervisor.office_show', compact('office'));
    }
}
