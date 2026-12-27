<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\PersonalInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;

class UnifiedSystemController extends Controller
{
    /**
     * Unified Dashboard - Same layout for Admin, Coordinator, Supervisor
     * Data visibility based on role hierarchy
     */
    public function dashboard()
    {
        $user = Auth::user();
        $role = $user->role->slug;

        // Get data based on role hierarchy
        $data = $this->getUnifiedData($user, $role);

        return view('unified.dashboard', compact('data', 'role', 'user'));
    }

    /**
     * Get unified data based on user role and hierarchy
     */
    private function getUnifiedData($user, $role)
    {
        switch ($role) {
            case 'super_admin':
                return $this->getSuperAdminData();
            case 'coordinator':
                return $this->getCoordinatorData($user->name);
            case 'supervisor':
                return $this->getSupervisorData($user->name);
            case 'student':
                return $this->getStudentData($user->email);
            default:
                return [];
        }
    }

    /**
     * Super Admin sees ALL data from all roles
     */
    private function getSuperAdminData()
    {
        return [
            'role_access' => 'all',
            'can_modify' => true,
            'students' => $this->getAllStudents(),
            'coordinators' => $this->getAllCoordinators(),
            'supervisors' => $this->getAllSupervisors(),
            'attendance' => $this->getAllAttendance(),
            'tasks' => $this->getAllTasks(),
            'leave_requests' => $this->getAllLeaveRequests(),
            'metrics' => $this->getSystemMetrics(),
        ];
    }

    /**
     * Coordinator sees their assigned students + supervisor modifications
     */
    private function getCoordinatorData($coordinatorName)
    {
        $studentIds = OjtInfomation::where('coordinator_fname', $coordinatorName)->pluck('student_id');

        return [
            'role_access' => 'coordinator',
            'can_modify' => true,
            'students' => $this->getCoordinatorStudents($coordinatorName),
            'attendance' => $this->getAttendanceByStudents($studentIds),
            'tasks' => $this->getTasksByStudents($studentIds), // View supervisor modifications
            'leave_requests' => $this->getLeaveRequestsByStudents($studentIds),
            'metrics' => $this->getCoordinatorMetrics($coordinatorName),
            'supervisor_updates' => $this->getSupervisorUpdates($studentIds), // See supervisor changes
        ];
    }

    /**
     * Supervisor sees their assigned students
     */
    private function getSupervisorData($supervisorName)
    {
        $studentIds = OjtInfomation::where('company_institution', $supervisorName)->pluck('student_id');

        return [
            'role_access' => 'supervisor',
            'can_modify' => true,
            'students' => $this->getSupervisorStudents($supervisorName),
            'attendance' => $this->getAttendanceByStudents($studentIds),
            'tasks' => $this->getTasksByStudents($studentIds),
            'leave_requests' => $this->getLeaveRequestsByStudents($studentIds),
            'metrics' => $this->getSupervisorMetrics($supervisorName),
        ];
    }

    /**
     * Student sees only their own data (READ-ONLY)
     */
    private function getStudentData($studentEmail)
    {
        $student = PersonalInformation::where('email', $studentEmail)->first();
        if (!$student) return [];

        return [
            'role_access' => 'student',
            'can_modify' => false, // READ-ONLY
            'personal_info' => $student,
            'school_info' => $student->schoolInformation,
            'ojt_info' => OjtInfomation::where('student_id', $student->student_id)->first(),
            'attendance' => DailyTimeRecord::where('student_id', $student->student_id)->get(),
            'tasks' => Task::where('student_id', $student->student_id)->get(),
            'metrics' => $this->getStudentMetrics($student->student_id),
        ];
    }

    // ==========================================
    // UNIFIED STUDENT MANAGEMENT
    // ==========================================

    /**
     * Unified Student Management - Same interface, different permissions
     */
    public function students(Request $request)
    {
        $user = Auth::user();
        $role = $user->role->slug;

        // Get students based on role
        $students = $this->getStudentsByRole($user, $role, $request);
        
        // Get available actions based on role
        $actions = $this->getAvailableActions($role);

        return view('unified.students.index', compact('students', 'actions', 'role'));
    }

    /**
     * Get students based on user role
     */
    private function getStudentsByRole($user, $role, $request)
    {
        $query = OjtInfomation::with(['schoolInformation.personalInformation']);

        switch ($role) {
            case 'super_admin':
                // Super Admin sees ALL students
                break;
            case 'coordinator':
                // Coordinator sees their assigned students
                $query->where('coordinator_fname', $user->name);
                break;
            case 'supervisor':
                // Supervisor sees their assigned students
                $query->where('company_institution', $user->name);
                break;
            case 'student':
                // Student sees only themselves
                $personalInfo = PersonalInformation::where('email', $user->email)->first();
                if ($personalInfo) {
                    $query->where('student_id', $personalInfo->student_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
                break;
            default:
                $query->whereRaw('1 = 0');
        }

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('schoolInformation.personalInformation', function($q) use ($search) {
                $q->where('fname', 'LIKE', "%{$search}%")
                  ->orWhere('lname', 'LIKE', "%{$search}%")
                  ->orWhere('student_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('ojt_status', $request->status);
        }

        return $query->orderBy('updated_at', 'desc')->paginate(15);
    }

    /**
     * Get available actions based on role
     */
    private function getAvailableActions($role)
    {
        $actions = [
            'super_admin' => ['create', 'read', 'update', 'delete', 'assign', 'override'],
            'coordinator' => ['create', 'read', 'update', 'assign'],
            'supervisor' => ['read', 'update_tasks', 'update_attendance'],
            'student' => ['read'],
        ];

        return $actions[$role] ?? ['read'];
    }

    // ==========================================
    // UNIFIED ATTENDANCE SYSTEM
    // ==========================================

    /**
     * Unified Attendance Management
     */
    public function attendance(Request $request)
    {
        $user = Auth::user();
        $role = $user->role->slug;

        $attendanceData = $this->getAttendanceByRole($user, $role, $request);
        $actions = $this->getAvailableActions($role);

        return view('unified.attendance.index', compact('attendanceData', 'actions', 'role'));
    }

    /**
     * Get attendance data based on role
     */
    private function getAttendanceByRole($user, $role, $request)
    {
        $query = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation']);

        switch ($role) {
            case 'super_admin':
                // Super Admin sees ALL attendance
                break;
            case 'coordinator':
                // Coordinator sees attendance of their students
                $studentIds = OjtInfomation::where('coordinator_fname', $user->name)->pluck('student_id');
                $query->whereIn('student_id', $studentIds);
                break;
            case 'supervisor':
                // Supervisor sees attendance of their students
                $studentIds = OjtInfomation::where('company_institution', $user->name)->pluck('student_id');
                $query->whereIn('student_id', $studentIds);
                break;
            case 'student':
                // Student sees only their attendance
                $personalInfo = PersonalInformation::where('email', $user->email)->first();
                if ($personalInfo) {
                    $query->where('student_id', $personalInfo->student_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
                break;
            default:
                $query->whereRaw('1 = 0');
        }

        // Apply filters
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        return $query->orderBy('date', 'desc')->paginate(25);
    }

    // ==========================================
    // UNIFIED TASK MANAGEMENT
    // ==========================================

    /**
     * Unified Task Management
     */
    public function tasks(Request $request)
    {
        $user = Auth::user();
        $role = $user->role->slug;

        $tasks = $this->getTasksByRole($user, $role, $request);
        $actions = $this->getAvailableActions($role);

        return view('unified.tasks.index', compact('tasks', 'actions', 'role'));
    }

    /**
     * Get tasks based on role
     */
    private function getTasksByRole($user, $role, $request)
    {
        $query = Task::with(['ojtInformation.schoolInformation.personalInformation']);

        switch ($role) {
            case 'super_admin':
                // Super Admin sees ALL tasks
                break;
            case 'coordinator':
                // Coordinator sees tasks of their students (VIEW ONLY)
                $studentIds = OjtInfomation::where('coordinator_fname', $user->name)->pluck('student_id');
                $query->whereIn('student_id', $studentIds);
                break;
            case 'supervisor':
                // Supervisor sees and can modify tasks of their students
                $studentIds = OjtInfomation::where('company_institution', $user->name)->pluck('student_id');
                $query->whereIn('student_id', $studentIds);
                break;
            case 'student':
                // Student sees only their tasks (READ-ONLY)
                $personalInfo = PersonalInformation::where('email', $user->email)->first();
                if ($personalInfo) {
                    $query->where('student_id', $personalInfo->student_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
                break;
            default:
                $query->whereRaw('1 = 0');
        }

        return $query->orderBy('created_at', 'desc')->paginate(20);
    }

    // ==========================================
    // UNIFIED LEAVE REQUEST MANAGEMENT
    // ==========================================

    /**
     * Unified Leave Request Management
     */
    public function leaveRequests(Request $request)
    {
        $user = Auth::user();
        $role = $user->role->slug;

        $leaveRequests = $this->getLeaveRequestsByRole($user, $role, $request);
        $actions = $this->getAvailableActions($role);

        return view('unified.leave-requests.index', compact('leaveRequests', 'actions', 'role'));
    }

    /**
     * Get leave requests visible to the current role.
     */
    private function getLeaveRequestsByRole($user, $role, $request)
    {
        $query = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks');

        switch ($role) {
            case 'super_admin':
                break;
            case 'coordinator':
                $studentIds = OjtInfomation::where('coordinator_fname', $user->name)->pluck('student_id');
                $query->whereIn('student_id', $studentIds);
                break;
            case 'supervisor':
                $studentIds = OjtInfomation::where('company_institution', $user->name)->pluck('student_id');
                $query->whereIn('student_id', $studentIds);
                break;
            case 'student':
                $personalInfo = PersonalInformation::where('email', $user->email)->first();
                if ($personalInfo) {
                    $query->where('student_id', $personalInfo->student_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
                break;
            default:
                $query->whereRaw('1 = 0');
        }

        if ($request->filled('status')) {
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

        return $query->orderBy('date', 'desc')->paginate(20);
    }

    /**
     * Process leave request with role-based permissions
     */
    public function processLeaveRequest(Request $request, $recordId)
    {
        $user = Auth::user();
        $role = $user->role->slug;

        // Check permissions
        if (!in_array($role, ['super_admin', 'coordinator'])) {
            abort(403, 'Unauthorized to process leave requests.');
        }

        $leaveRequest = DailyTimeRecord::whereKey($recordId)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks')
            ->firstOrFail();

        // Verify user has access to this record
        if ($role === 'coordinator') {
            $studentIds = OjtInfomation::where('coordinator_fname', $user->name)->pluck('student_id');
            if (!$studentIds->contains($leaveRequest->student_id)) {
                abort(403, 'Unauthorized access to this leave request.');
            }
        }

        $request->validate([
            'action' => 'required|in:approve,reject',
            'remarks' => 'nullable|string|max:500',
        ]);

        $approved = $request->action === 'approve';
        
        $leaveRequest->update([
            'supervisor_approved' => $approved,
            'approved_at' => now(),
            'approved_by' => $user->name . " ({$role})",
            'remarks' => $leaveRequest->remarks . "\n\n" . ucfirst($role) . " Decision: " . 
                        ($approved ? 'APPROVED' : 'REJECTED') . 
                        ($request->remarks ? " - " . $request->remarks : ''),
        ]);

        // Log admin override if super admin
        if ($role === 'super_admin') {
            $this->addAdminOverride($leaveRequest, 'leave_request_processed');
        }

        $action = $approved ? 'approved' : 'rejected';
        return redirect()->back()->with('success', "Leave request {$action} successfully!");
    }

    // ==========================================
    // DATA SYNCHRONIZATION METHODS
    // ==========================================

    /**
     * Sync data when admin makes changes
     */
    public function syncAdminChanges($model, $changes)
    {
        // Automatically update related records when admin makes changes
        // This ensures coordinator and supervisor see admin modifications
        
        if ($model instanceof OjtInfomation) {
            // Update coordinator and supervisor assignments
            $this->notifyRoleChanges($model);
        }
    }

    /**
     * Sync data when supervisor makes changes
     */
    public function syncSupervisorChanges($model, $changes)
    {
        // Ensure coordinator sees supervisor modifications
        if ($model instanceof Task || $model instanceof DailyTimeRecord) {
            $this->notifyRoleChanges($model);
        }
    }

    /**
     * Notify roles about changes
     */
    private function notifyRoleChanges($model)
    {
        $user = Auth::user();
        abort_unless($user, 401);
        abort_unless($user->role, 403, 'User role is required to record changes.');

        $model->updated_by = $user->id;
        $model->updated_by_role = $user->role->slug;
        $model->save();
    }

    // ==========================================
    // HELPER METHODS FOR DATA RETRIEVAL
    // ==========================================

    private function getAllStudents()
    {
        return OjtInfomation::with(['schoolInformation.personalInformation'])->get();
    }

    private function getAllCoordinators()
    {
        return User::whereHas('role', function($q) {
            $q->where('slug', 'coordinator');
        })->get();
    }

    private function getAllSupervisors()
    {
        return User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();
    }

    private function getAllAttendance()
    {
        return DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])->get();
    }

    private function getAllTasks()
    {
        return Task::with(['ojtInformation.schoolInformation.personalInformation'])->get();
    }

    private function getAllLeaveRequests()
    {
        return DailyTimeRecord::where('daily_status', 'Excused')
            ->whereNotNull('remarks')
            ->with(['ojtInformation.schoolInformation.personalInformation'])
            ->get();
    }

    private function getCoordinatorStudents($coordinatorName)
    {
        return OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->with(['schoolInformation.personalInformation'])
            ->get();
    }

    private function getSupervisorStudents($supervisorName)
    {
        return OjtInfomation::where('company_institution', $supervisorName)
            ->with(['schoolInformation.personalInformation'])
            ->get();
    }

    private function getAttendanceByStudents($studentIds)
    {
        return DailyTimeRecord::whereIn('student_id', $studentIds)
            ->with(['ojtInformation.schoolInformation.personalInformation'])
            ->get();
    }

    private function getTasksByStudents($studentIds)
    {
        return Task::whereIn('student_id', $studentIds)
            ->with(['ojtInformation.schoolInformation.personalInformation'])
            ->get();
    }

    private function getLeaveRequestsByStudents($studentIds)
    {
        return DailyTimeRecord::whereIn('student_id', $studentIds)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks')
            ->with(['ojtInformation.schoolInformation.personalInformation'])
            ->get();
    }

    private function getSupervisorUpdates($studentIds)
    {
        // Get recent updates made by supervisors that coordinators should see
        return collect([
            'tasks' => Task::whereIn('student_id', $studentIds)
                ->where('updated_at', '>=', now()->subDays(7))
                ->get(),
            'attendance' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('updated_at', '>=', now()->subDays(7))
                ->get(),
        ]);
    }

    private function getSystemMetrics()
    {
        return [
            'total_students' => PersonalInformation::count(),
            'total_coordinators' => User::whereHas('role', function($q) {
                $q->where('slug', 'coordinator');
            })->count(),
            'total_supervisors' => User::whereHas('role', function($q) {
                $q->where('slug', 'supervisor');
            })->count(),
            'active_ojts' => OjtInfomation::where('ojt_status', 'Ongoing')->count(),
        ];
    }

    private function getCoordinatorMetrics($coordinatorName)
    {
        return [
            'total_students' => OjtInfomation::where('coordinator_fname', $coordinatorName)->count(),
            'active_students' => OjtInfomation::where('coordinator_fname', $coordinatorName)
                ->where('ojt_status', 'Ongoing')->count(),
        ];
    }

    private function getSupervisorMetrics($supervisorName)
    {
        return [
            'total_students' => OjtInfomation::where('company_institution', $supervisorName)->count(),
            'active_students' => OjtInfomation::where('company_institution', $supervisorName)
                ->where('ojt_status', 'Ongoing')->count(),
        ];
    }

    private function getStudentMetrics($studentId)
    {
        return [
            'total_attendance' => DailyTimeRecord::where('student_id', $studentId)->count(),
            'present_days' => DailyTimeRecord::where('student_id', $studentId)
                ->where('daily_status', 'Present')->count(),
            'total_tasks' => Task::where('student_id', $studentId)->count(),
            'completed_tasks' => Task::where('student_id', $studentId)
                ->where('status', 'Completed')->count(),
        ];
    }

    /**
     * Add admin override tracking
     */
    private function addAdminOverride($model, $action = 'modified')
    {
        $user = Auth::user();

        if ($user && $user->role && $user->role->slug === 'super_admin') {
            $model->admin_override = true;
            $model->admin_override_by = $user->id;
            $model->admin_override_at = now();
            $model->admin_override_action = $action;
            $model->save();
        }
    }
}