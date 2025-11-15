<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;
use App\Models\Office;
use Carbon\Carbon;

class CoordinatorController extends Controller
{
    /**
     * Coordinator Dashboard - Overview of all OJT placements and student performance
     * COORDINATOR FUNCTIONALITY:
     * 1. Student Management (CRUD) - Full control
     * 2. Task Management (VIEW ONLY) - See supervisor assignments
     * 3. Attendance Monitoring (VIEW ONLY) - See supervisor records
     * 4. Leave/Absence Requests (APPROVE/REJECT) - Authority to process
     * 5. Reports/Summary - Generate documentation
     */
    public function dashboard()
    {
        $user = Auth::user();
        $coordinatorName = $user->name;

        // Get coordinator's students
        $studentsQuery = $this->getCoordinatorStudentsQuery($coordinatorName);
        
        $metrics = [
            'total_students' => $studentsQuery->count(),
            'active_students' => $studentsQuery->where('ojt_status', 'Ongoing')->count(),
            'pending_students' => $studentsQuery->where('ojt_status', 'Pending')->count(),
            'completed_students' => $studentsQuery->where('ojt_status', 'Completed')->count(),
            'active_supervisors' => $studentsQuery->whereNotNull('supervisor_fname')
                ->distinct('supervisor_fname')->count(),
            'partner_companies' => $studentsQuery->whereNotNull('assigned_office')
                ->distinct('assigned_office')->count(),
        ];

        // Recent activities
        $recentStudents = $studentsQuery->with(['schoolInformation.personalInformation'])
            ->orderBy('updated_at', 'desc')->limit(5)->get();

        // Pending leave requests (we'll create this table later)
        $pendingLeaveRequests = 0; // Placeholder

        // Recent attendance summary
        $attendanceSummary = $this->getAttendanceSummary($coordinatorName);

        return view('coordinator.dashboard', compact(
            'metrics', 
            'recentStudents', 
            'pendingLeaveRequests',
            'attendanceSummary'
        ));
    }

    /**
     * Get coordinator's students query
     */
    private function getCoordinatorStudentsQuery($coordinatorName)
    {
        return OjtInfomation::where('coordinator_fname', $coordinatorName);
    }

    /**
     * Get attendance summary for coordinator's students
     */
    private function getAttendanceSummary($coordinatorName)
    {
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');
        
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        
        return [
            'today_present' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->whereDate('date', $today)
                ->where('daily_status', 'Present')
                ->count(),
            'today_total' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->whereDate('date', $today)
                ->count(),
            'week_attendance_rate' => $this->calculateWeeklyAttendanceRate($studentIds, $thisWeek),
        ];
    }

    /**
     * Calculate weekly attendance rate
     */
    private function calculateWeeklyAttendanceRate($studentIds, $weekStart)
    {
        $weekEnd = $weekStart->copy()->endOfWeek();
        
        $totalRecords = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->count();
            
        $presentRecords = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->whereIn('daily_status', ['Present', 'Late'])
            ->count();
            
        return $totalRecords > 0 ? round(($presentRecords / $totalRecords) * 100, 1) : 0;
    }

    // ==========================================
    // 1. STUDENT MANAGEMENT (CRUD)
    // ==========================================

    /**
     * Display all students managed by this coordinator
     * Uses SAME interface as admin but with data restrictions
     * Only shows students added by coordinator or supervisors under their coordination
     */
    public function students(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        
        // Redirect to Personal Information view (same as admin interface)
        return $this->personalIndex($request);
    }

    /**
     * Personal Information Index - Same as Admin but restricted data
     * Only shows students under this coordinator's management
     */
    public function personalIndex(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $q = trim((string) request('q', ''));
        
        // Get students under this coordinator (added by coordinator or supervisors under coordination)
        $people = PersonalInformation::with(['schoolInformation.ojtInfomations'])
            ->whereHas('schoolInformation.ojtInfomations', function($query) use ($coordinatorName) {
                $query->where('coordinator_fname', $coordinatorName);
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_id', 'like', "%$q%")
                      ->orWhere('fname', 'like', "%$q%")
                      ->orWhere('lname', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->appends(['q' => $q]);

        // Calculate statistics for coordinator's students only
        $totalStudents = PersonalInformation::whereHas('schoolInformation.ojtInfomations', function($query) use ($coordinatorName) {
            $query->where('coordinator_fname', $coordinatorName);
        })->count();

        // Calculate statistics to match admin view expectations
        $completeProfiles = 0;
        $pendingOJT = 0;
        $ongoingOJT = 0;
        $completedOJT = 0;

        // Get all coordinator's students with OJT info
        $allStudents = PersonalInformation::with(['schoolInformation.ojtInfomations'])
            ->whereHas('schoolInformation.ojtInfomations', function($query) use ($coordinatorName) {
                $query->where('coordinator_fname', $coordinatorName);
            })->get();

        foreach ($allStudents as $student) {
            // Check if profile is complete
            if ($student->fname && $student->lname && $student->email && $student->phone && $student->address) {
                $completeProfiles++;
            }

            // Count OJT statuses
            foreach ($student->schoolInformation->ojtInfomations as $ojt) {
                if ($ojt->coordinator_fname === $coordinatorName) {
                    switch ($ojt->ojt_status) {
                        case 'Pending':
                            $pendingOJT++;
                            break;
                        case 'Ongoing':
                            $ongoingOJT++;
                            break;
                        case 'Completed':
                            $completedOJT++;
                            break;
                    }
                }
            }
        }

        $statistics = [
            'total' => $allStudents->count(),
            'completeProfiles' => $completeProfiles,
            'pendingOJT' => $pendingOJT,
            'ongoingOJT' => $ongoingOJT,
            'completedOJT' => $completedOJT
        ];

        // Use the same admin view but with coordinator data
        return view('students.personal', compact('people', 'statistics'));
    }

    /**
     * School Information Index - Same as Admin but restricted data
     */
    public function schoolIndex(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $q = trim((string) request('q', ''));
        
        $schools = SchoolInformation::with(['personalInformation', 'ojtInfomations'])
            ->whereHas('ojtInfomations', function($query) use ($coordinatorName) {
                $query->where('coordinator_fname', $coordinatorName);
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('school_name', 'like', "%$q%")
                      ->orWhere('course', 'like', "%$q%")
                      ->orWhere('department', 'like', "%$q%")
                      ->orWhereHas('personalInformation', function ($p) use ($q) {
                          $p->where('student_id', 'like', "%$q%")
                            ->orWhere('fname', 'like', "%$q%")
                            ->orWhere('lname', 'like', "%$q%");
                      });
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->appends(['q' => $q]);

        $totalStudents = SchoolInformation::whereHas('ojtInfomations', function($query) use ($coordinatorName) {
            $query->where('coordinator_fname', $coordinatorName);
        })->count();

        // Use the same admin view but with coordinator data
        return view('students.school', compact('schools', 'totalStudents'));
    }

    /**
     * OJT Information Index - Same as Admin but restricted data
     */
    public function ojtIndex(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $q = trim((string) request('q', ''));
        
        $ojts = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
            ->where('coordinator_fname', $coordinatorName) // Only coordinator's students
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('assigned_office', 'like', "%$q%")
                      ->orWhere('ojt_status', 'like', "%$q%")
                      ->orWhere('skills_specialization', 'like', "%$q%")
                      ->orWhereHas('schoolInformation.personalInformation', function ($p) use ($q) {
                          $p->where('student_id', 'like', "%$q%")
                            ->orWhere('fname', 'like', "%$q%")
                            ->orWhere('lname', 'like', "%$q%")
                            ->orWhere('email', 'like', "%$q%");
                      });
                });
            })
            ->orderByDesc('ojt_start_date')
            ->paginate(15)
            ->appends(['q' => $q]);

        $totalStudents = OjtInfomation::where('coordinator_fname', $coordinatorName)->count();

        // Use the same admin view but with coordinator data
        return view('students.ojt', compact('ojts', 'totalStudents'));
    }

    /**
     * Show form to create new student
     */
    public function createStudent()
    {
        $offices = Office::where('status', 'active')->get();
        $supervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        return view('coordinator.students.create', compact('offices', 'supervisors'));
    }

    /**
     * Store new student
     */
    public function storeStudent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Personal Information
            'student_id' => 'required|string|unique:personal_information,student_id',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:personal_information,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female',
            
            // School Information
            'school_name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'year_level' => 'required|string|max:50',
            
            // OJT Information
            'assigned_office' => 'nullable|string|max:255',
            'supervisor_fname' => 'nullable|string|max:255',
            'required_ojt_hours' => 'required|integer|min:1',
            'skills_specialization' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Create Personal Information
            $personal = PersonalInformation::create([
                'student_id' => $request->student_id,
                'fname' => $request->fname,
                'lname' => $request->lname,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'birthdate' => $request->birthdate,
                'gender' => $request->gender,
            ]);

            // Create School Information
            $school = SchoolInformation::create([
                'per_id' => $personal->per_id,
                'school_name' => $request->school_name,
                'course' => $request->course,
                'department' => $request->department,
                'year_level' => $request->year_level,
            ]);

            // Create OJT Information
            $maxOjtId = OjtInfomation::max('ojt_id') ?? 0;
            OjtInfomation::create([
                'ojt_id' => $maxOjtId + 1,
                'student_id' => $request->student_id,
                'assigned_office' => $request->assigned_office ?? 'Not Assigned',
                'supervisor_fname' => $request->supervisor_fname ?? 'Not Assigned',
                'coordinator_fname' => Auth::user()->name,
                'required_ojt_hours' => $request->required_ojt_hours,
                'hours_rendered' => 0,
                'ojt_start_date' => now()->format('Y-m-d'),
                'ojt_end_date' => now()->addMonths(3)->format('Y-m-d'),
                'skills_specialization' => $request->skills_specialization ?? 'General',
                'ojt_status' => 'Pending',
                'school_id' => 1,
            ]);

            DB::commit();
            return redirect()->route('coordinator.students')
                ->with('success', 'Student created successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Error creating student: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show student details
     */
    public function showStudent($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();

        // Get student's tasks (view only)
        $tasks = Task::where('student_id', $student->student_id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get recent attendance
        $attendance = DailyTimeRecord::where('student_id', $student->student_id)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // Calculate attendance stats
        $attendanceStats = DailyTimeRecord::getAttendanceSummary($student->student_id);

        return view('coordinator.students.show', compact('student', 'tasks', 'attendance', 'attendanceStats'));
    }

    /**
     * Show form to edit student
     */
    public function editStudent($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();

        $offices = Office::where('status', 'active')->get();
        $supervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        return view('coordinator.students.edit', compact('student', 'offices', 'supervisors'));
    }

    /**
     * Update student information
     */
    public function updateStudent(Request $request, $ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            // Personal Information
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:personal_information,email,' . $student->schoolInformation->personalInformation->per_id . ',per_id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            
            // School Information
            'course' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'year_level' => 'required|string|max:50',
            
            // OJT Information
            'assigned_office' => 'nullable|string|max:255',
            'supervisor_fname' => 'nullable|string|max:255',
            'required_ojt_hours' => 'required|integer|min:1',
            'ojt_status' => 'required|in:Pending,Ongoing,Completed',
            'skills_specialization' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Update Personal Information
            $student->schoolInformation->personalInformation->update([
                'fname' => $request->fname,
                'lname' => $request->lname,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            // Update School Information
            $student->schoolInformation->update([
                'course' => $request->course,
                'department' => $request->department,
                'year_level' => $request->year_level,
            ]);

            // Update OJT Information
            $student->update([
                'assigned_office' => $request->assigned_office ?? 'Not Assigned',
                'supervisor_fname' => $request->supervisor_fname ?? 'Not Assigned',
                'required_ojt_hours' => $request->required_ojt_hours,
                'ojt_status' => $request->ojt_status,
                'skills_specialization' => $request->skills_specialization ?? 'General',
            ]);

            DB::commit();
            return redirect()->route('coordinator.students.show', $ojtId)
                ->with('success', 'Student updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Error updating student: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete student (soft delete by changing status)
     */
    public function deleteStudent($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $student = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();

        // Instead of hard delete, we'll mark as inactive
        $student->update([
            'ojt_status' => 'Inactive',
        ]);

        return redirect()->route('coordinator.students')
            ->with('success', 'Student record deactivated successfully!');
    }

    // ==========================================
    // 2. TASK MANAGEMENT (VIEW ONLY)
    // ==========================================

    /**
     * View all tasks assigned to coordinator's students
     * Uses SAME admin layout but with data restrictions (VIEW ONLY)
     */
    public function tasks(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        
        // Get all students with their latest OJT information (coordinator's students only)
        // Use a subquery to get the latest OJT record for each student
        $latestOjtSubquery = DB::table('ojt_infomation as oi2')
            ->select('oi2.student_id', DB::raw('MAX(oi2.ojt_start_date) as max_date'))
            ->where('oi2.coordinator_fname', $coordinatorName)
            ->groupBy('oi2.student_id');

        $query = DB::table('personal_information as pi')
            ->joinSub($latestOjtSubquery, 'latest_ojt', function($join) {
                $join->on('pi.student_id', '=', 'latest_ojt.student_id');
            })
            ->join('ojt_infomation as oi', function($join) use ($coordinatorName) {
                $join->on('pi.student_id', '=', 'oi.student_id')
                     ->on('oi.ojt_start_date', '=', 'latest_ojt.max_date')
                     ->where('oi.coordinator_fname', '=', $coordinatorName);
            })
            ->select(
                'pi.per_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'pi.email',
                'oi.ojt_status',
                'oi.assigned_office',
                'oi.supervisor_fname'
            )
            ->whereNotNull('oi.ojt_status');

        // Apply filters (same as admin)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('pi.email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $query->where('oi.ojt_status', $status);
        }

        if ($request->filled('office')) {
            $query->where('oi.assigned_office', $request->office);
        }

        $students = $query->orderBy('pi.lname')->orderBy('pi.fname')->paginate(25)->appends($request->query());

        // Get filter options (coordinator's data only)
        $offices = DB::table('ojt_infomation')
            ->where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->distinct()
            ->pluck('assigned_office');

        $statuses = ['Pending', 'Ongoing', 'Completed'];

        // Use the same admin tasks view but with coordinator data
        return view('admin.tasks', compact('students', 'offices', 'statuses'));
    }

    /**
     * View tasks for a specific student (VIEW ONLY for coordinator)
     * Uses same admin layout but coordinator cannot add/edit/delete tasks
     */
    public function viewStudentTasks($studentId)
    {
        $coordinatorName = Auth::user()->name;
        
        // Verify student belongs to this coordinator
        $student = PersonalInformation::where('student_id', $studentId)
            ->whereHas('schoolInformation.ojtInfomations', function($q) use ($coordinatorName) {
                $q->where('coordinator_fname', $coordinatorName);
            })
            ->firstOrFail();

        // Get tasks for this student
        $tasks = Task::with(['ojtInformation.schoolInformation.personalInformation'])
            ->where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Use the same admin view but with coordinator restrictions
        return view('admin.student_tasks_view', compact('student', 'tasks'));
    }

    // ==========================================
    // EVALUATIONS MANAGEMENT (VIEW ONLY)
    // ==========================================

    /**
     * View all evaluations for coordinator's students
     * Uses SAME admin layout but with data restrictions (VIEW ONLY)
     */
    public function evaluations(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        
        // Get students under this coordinator (same as admin but filtered)
        $query = PersonalInformation::with(['schoolInformation.ojtInfomations'])
            ->whereHas('schoolInformation.ojtInfomations', function($q) use ($coordinatorName) {
                $q->where('coordinator_fname', $coordinatorName);
            });

        // Apply filters (same as admin)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                  ->orWhere('fname', 'like', "%{$search}%")
                  ->orWhere('lname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('schoolInformation.ojtInfomations', function($q) use ($request) {
                $q->where('ojt_status', $request->status);
            });
        }

        if ($request->filled('supervisor')) {
            $query->whereHas('schoolInformation.ojtInfomations', function($q) use ($request) {
                $q->where('supervisor_fname', $request->supervisor);
            });
        }

        if ($request->filled('office')) {
            $query->whereHas('schoolInformation.ojtInfomations', function($q) use ($request) {
                $q->where('assigned_office', $request->office);
            });
        }

        if ($request->filled('evaluation_status')) {
            // Filter based on evaluation completion status
            // This would depend on your evaluation table structure
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get filter options (coordinator's data only)
        $supervisors = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->whereNotNull('supervisor_fname')
            ->where('supervisor_fname', '!=', 'Not Assigned')
            ->distinct('supervisor_fname')
            ->pluck('supervisor_fname');

        $offices = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->distinct('assigned_office')
            ->pluck('assigned_office');

        $statuses = ['Pending', 'Ongoing', 'Completed'];

        // Use the same admin evaluations view but with coordinator data
        return view('admin.evaluations', compact('students', 'supervisors', 'offices', 'statuses'));
    }

    /**
     * View individual student evaluation (VIEW ONLY for coordinator)
     * Uses same admin layout but coordinator cannot create/edit/delete evaluations
     */
    public function viewStudentEvaluation($studentId)
    {
        $coordinatorName = Auth::user()->name;
        
        // Verify student belongs to this coordinator
        $student = PersonalInformation::where('student_id', $studentId)
            ->whereHas('schoolInformation.ojtInfomations', function($q) use ($coordinatorName) {
                $q->where('coordinator_fname', $coordinatorName);
            })
            ->firstOrFail();

        // Use the same admin view but with coordinator restrictions
        return view('admin.student_evaluation_view', compact('student'));
    }

    // ==========================================
    // 3. ATTENDANCE MONITORING (VIEW ONLY)
    // ==========================================

    /**
     * View attendance records for all coordinator's students
     */
    public function attendanceRecords(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        // Use the EXACT same query structure as admin, but filter by coordinator
        $query = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName) // ONLY DIFFERENCE: Filter by coordinator
            ->select(
                'dtr.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'oi.assigned_office',
                'oi.supervisor_fname',
                'oi.coordinator_fname',
                'oi.ojt_status'
            );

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
        $sortOrder = $request->get('order', 'desc');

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

        // Get filter options (only for coordinator's students)
        $offices = DB::table('ojt_infomation')
            ->select('assigned_office')
            ->distinct()
            ->where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->orderBy('assigned_office')
            ->pluck('assigned_office');

        $statuses = ['Present', 'Late', 'Absent', 'Excused'];

        // Calculate summary statistics (only for coordinator's students)
        $totalRecords = $attendanceRecords->total();
        $presentCount = DB::table('daily_time_records as dtr')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->where('dtr.daily_status', 'Present')
            ->count();
        $lateCount = DB::table('daily_time_records as dtr')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->where('dtr.daily_status', 'Late')
            ->count();
        $absentCount = DB::table('daily_time_records as dtr')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->where('dtr.daily_status', 'Absent')
            ->count();
        $excusedCount = DB::table('daily_time_records as dtr')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->where('dtr.daily_status', 'Excused')
            ->count();

        $attendanceStats = [
            'total_records' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        return view('coordinator.attendance.index', compact('attendanceRecords', 'offices', 'statuses', 'attendanceStats'));
    }

    /**
     * View individual student's attendance details
     */
    public function studentAttendance($studentId)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');
        
        if (!$studentIds->contains($studentId)) {
            abort(403, 'Unauthorized access to student records.');
        }

        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('student_id', $studentId)
            ->firstOrFail();

        $attendanceRecords = DailyTimeRecord::where('student_id', $studentId)
            ->orderBy('date', 'desc')
            ->paginate(30);

        $attendanceStats = DailyTimeRecord::getAttendanceSummary($studentId);

        return view('coordinator.attendance.student', compact('student', 'attendanceRecords', 'attendanceStats'));
    }

    // ==========================================
    // 4. LEAVE / ABSENCE REQUESTS
    // ==========================================

    /**
     * View all leave/absence requests from coordinator's students
     */
    public function leaveRequests(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        // For now, we'll create a simple leave request system using DailyTimeRecord remarks
        // In a full implementation, you'd create a separate leave_requests table
        
        $query = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks');

        // Apply filters
        if ($request->filled('status')) {
            // We'll use supervisor_approved field to track approval status
            if ($request->status === 'pending') {
                $query->where('supervisor_approved', false);
            } elseif ($request->status === 'approved') {
                $query->where('supervisor_approved', true);
            }
        }

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $leaveRequests = $query->orderBy('date', 'desc')->paginate(20);

        // Statistics
        $leaveStats = [
            'total' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->count(),
            'pending' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->where('supervisor_approved', false)
                ->count(),
            'approved' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->where('supervisor_approved', true)
                ->count(),
        ];

        return view('coordinator.leave.index', compact('leaveRequests', 'leaveStats'));
    }

    /**
     * Approve or reject leave request
     */
    public function processLeaveRequest(Request $request, $recordId)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        $leaveRequest = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->where('id', $recordId)
            ->where('daily_status', 'Excused')
            ->firstOrFail();

        $request->validate([
            'action' => 'required|in:approve,reject',
            'coordinator_remarks' => 'nullable|string|max:500',
        ]);

        $approved = $request->action === 'approve';
        
        $leaveRequest->update([
            'supervisor_approved' => $approved,
            'approved_at' => now(),
            'approved_by' => $coordinatorName,
            'remarks' => $leaveRequest->remarks . "\n\nCoordinator Decision: " . 
                        ($approved ? 'APPROVED' : 'REJECTED') . 
                        ($request->coordinator_remarks ? " - " . $request->coordinator_remarks : ''),
        ]);

        $action = $approved ? 'approved' : 'rejected';
        return redirect()->back()->with('success', "Leave request {$action} successfully!");
    }

    // ==========================================
    // 5. REPORTS / SUMMARY
    // ==========================================

    /**
     * Generate comprehensive reports
     */
    public function reports(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        // Date range for reports
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $reportData = [
            // Student Status Distribution
            'student_status' => $this->getCoordinatorStudentsQuery($coordinatorName)
                ->selectRaw('ojt_status, COUNT(*) as count')
                ->groupBy('ojt_status')
                ->get(),

            // Office Distribution
            'office_distribution' => $this->getCoordinatorStudentsQuery($coordinatorName)
                ->whereNotNull('assigned_office')
                ->selectRaw('assigned_office, COUNT(*) as count')
                ->groupBy('assigned_office')
                ->get(),

            // Attendance Summary
            'attendance_summary' => [
                'total_records' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->count(),
                'present' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Present')
                    ->count(),
                'late' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Late')
                    ->count(),
                'absent' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Absent')
                    ->count(),
                'excused' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->count(),
            ],

            // Task Performance
            'task_performance' => [
                'total_tasks' => Task::whereIn('student_id', $studentIds)->count(),
                'completed_tasks' => Task::whereIn('student_id', $studentIds)
                    ->where('status', 'Completed')
                    ->count(),
                'overdue_tasks' => Task::whereIn('student_id', $studentIds)
                    ->where('deadline', '<', now())
                    ->whereNotIn('status', ['Completed'])
                    ->count(),
            ],

            // Leave Requests Summary
            'leave_summary' => [
                'total_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->whereNotNull('remarks')
                    ->count(),
                'approved_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->where('supervisor_approved', true)
                    ->count(),
                'pending_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->where('supervisor_approved', false)
                    ->count(),
            ],

            // Top Performing Students
            'top_students' => $this->getTopPerformingStudents($studentIds, $startDate, $endDate),

            // Students Needing Attention
            'attention_students' => $this->getStudentsNeedingAttention($studentIds),
        ];

        return view('coordinator.reports.index', compact('reportData', 'startDate', 'endDate'));
    }

    /**
     * Get top performing students based on attendance and task completion
     */
    private function getTopPerformingStudents($studentIds, $startDate, $endDate)
    {
        return OjtInfomation::with(['schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->get()
            ->map(function($student) use ($startDate, $endDate) {
                $attendanceStats = DailyTimeRecord::getAttendanceSummary($student->student_id, $startDate, $endDate);
                $taskStats = [
                    'total' => Task::where('student_id', $student->student_id)->count(),
                    'completed' => Task::where('student_id', $student->student_id)
                        ->where('status', 'Completed')
                        ->count(),
                ];
                
                $student->performance_score = ($attendanceStats['attendance_rate'] * 0.6) + 
                    (($taskStats['total'] > 0 ? ($taskStats['completed'] / $taskStats['total']) * 100 : 0) * 0.4);
                
                return $student;
            })
            ->sortByDesc('performance_score')
            ->take(10);
    }

    /**
     * Get students that need attention (low attendance, overdue tasks, etc.)
     */
    private function getStudentsNeedingAttention($studentIds)
    {
        return OjtInfomation::with(['schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->get()
            ->filter(function($student) {
                $attendanceStats = DailyTimeRecord::getAttendanceSummary($student->student_id);
                $overdueTasks = Task::where('student_id', $student->student_id)
                    ->where('deadline', '<', now())
                    ->whereNotIn('status', ['Completed'])
                    ->count();
                
                return $attendanceStats['attendance_rate'] < 80 || $overdueTasks > 0;
            })
            ->take(10);
    }

    /**
     * Export reports to Excel/PDF
     */
    public function exportReports(Request $request)
    {
        // Implementation for export functionality
        // This would typically use packages like Laravel Excel or DomPDF
        return redirect()->back()->with('info', 'Export functionality will be implemented soon.');
    }



    // ==========================================
    // ADDITIONAL COORDINATOR FUNCTIONS
    // ==========================================

    /**
     * Manage OJT Assignments - Assign students to supervisors/companies
     */
    public function assignments(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $query = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinatorName);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('ojt_status', $request->status);
        }

        if ($request->filled('office')) {
            $query->where('assigned_office', $request->office);
        }

        $assignments = $query->orderBy('updated_at', 'desc')->paginate(15);

        $availableSupervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        $availableOffices = Office::where('status', 'active')->get();

        return view('coordinator.assignments.index', compact('assignments', 'availableSupervisors', 'availableOffices'));
    }

    /**
     * Assign student to supervisor and office
     */
    public function assignStudent(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $request->validate([
            'ojt_id' => 'required|exists:ojt_infomation,ojt_id',
            'supervisor_name' => 'required|string',
            'assigned_office' => 'required|string',
            'ojt_start_date' => 'nullable|date',
            'ojt_end_date' => 'nullable|date|after:ojt_start_date',
        ]);

        // Verify the student belongs to this coordinator
        $student = OjtInfomation::where('ojt_id', $request->ojt_id)
            ->where('coordinator_fname', $coordinatorName)
            ->firstOrFail();

        $student->update([
            'supervisor_fname' => $request->supervisor_name,
            'assigned_office' => $request->assigned_office,
            'ojt_start_date' => $request->ojt_start_date ?? $student->ojt_start_date,
            'ojt_end_date' => $request->ojt_end_date ?? $student->ojt_end_date,
            'ojt_status' => 'Ongoing',
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Student assignment updated successfully.');
    }

    /**
     * Bulk assign multiple students
     */
    public function bulkAssign(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:ojt_infomation,ojt_id',
            'supervisor_name' => 'required|string',
            'assigned_office' => 'required|string',
        ]);

        // Verify all students belong to this coordinator
        $students = OjtInfomation::whereIn('ojt_id', $request->student_ids)
            ->where('coordinator_fname', $coordinatorName)
            ->get();

        if ($students->count() !== count($request->student_ids)) {
            return redirect()->back()->with('error', 'Some students do not belong to your coordination.');
        }

        // Update all selected students
        OjtInfomation::whereIn('ojt_id', $request->student_ids)
            ->where('coordinator_fname', $coordinatorName)
            ->update([
                'supervisor_fname' => $request->supervisor_name,
                'assigned_office' => $request->assigned_office,
                'ojt_status' => 'Ongoing',
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', count($request->student_ids) . ' students assigned successfully.');
    }

    /**
     * Company/Office Management
     */
    public function companies()
    {
        $coordinatorName = Auth::user()->name;

        $companies = $this->getCoordinatorStudentsQuery($coordinatorName)
            ->whereNotNull('assigned_office')
            ->selectRaw('assigned_office, COUNT(*) as student_count, 
                        SUM(CASE WHEN ojt_status = "Ongoing" THEN 1 ELSE 0 END) as active_students,
                        SUM(CASE WHEN ojt_status = "Completed" THEN 1 ELSE 0 END) as completed_students')
            ->groupBy('assigned_office')
            ->get();

        return view('coordinator.companies.index', compact('companies'));
    }

    /**
     * Get coordinator dashboard data for API/AJAX calls
     */
    public function getDashboardData()
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        return response()->json([
            'metrics' => [
                'total_students' => $studentIds->count(),
                'active_students' => $this->getCoordinatorStudentsQuery($coordinatorName)->where('ojt_status', 'Ongoing')->count(),
                'today_attendance' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereDate('date', today())
                    ->where('daily_status', 'Present')
                    ->count(),
                'pending_leave_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->where('daily_status', 'Excused')
                    ->where('supervisor_approved', false)
                    ->count(),
            ],
            'recent_activities' => $this->getRecentActivities($coordinatorName),
        ]);
    }

    /**
     * Get recent activities for dashboard
     */
    private function getRecentActivities($coordinatorName)
    {
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        $activities = collect();

        // Recent task submissions
        $recentTasks = Task::whereIn('student_id', $studentIds)
            ->where('status', 'Submitted')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentTasks as $task) {
            $activities->push([
                'type' => 'task_submitted',
                'message' => "Task '{$task->title}' submitted",
                'student_id' => $task->student_id,
                'date' => $task->updated_at,
            ]);
        }

        // Recent leave requests
        $recentLeave = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentLeave as $leave) {
            $activities->push([
                'type' => 'leave_request',
                'message' => "Leave request submitted",
                'student_id' => $leave->student_id,
                'date' => $leave->created_at,
            ]);
        }

        return $activities->sortByDesc('date')->take(10)->values();
    }
}