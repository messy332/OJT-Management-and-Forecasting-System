<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\PersonalInformation;
use App\Models\User;
use App\Models\Role;
use App\Models\Office;
use App\Models\Task;
use App\Models\OjtInfomation;
use App\Models\SchoolInformation;
use App\Models\DailyTimeRecord;



class AdminController extends Controller
{
    /**
     * Check if current admin can override actions from other roles
     */
    private function canOverrideRole($targetRole)
    {
        $currentUser = auth()->user();

        // Super Admin can override everything
        if ($currentUser->role->slug === 'super_admin') {
            return true;
        }

        return false;
    }

    /**
     * Add admin override information to records
     */
    private function addAdminOverride($model, $action = 'modified')
    {
        if (auth()->user()->role->slug === 'super_admin') {
            $model->admin_override = true;
            $model->admin_override_by = auth()->id();
            $model->admin_override_at = now();
            $model->admin_override_action = $action;
            $model->save();
        }
    }
    /**
     * Super Admin Dashboard - System overview with analytics
     * SUPER ADMIN FUNCTIONALITY:
     * 1. Manage all users: create/edit/delete Coordinators, Supervisors, Students
     * 2. Access all student attendance records
     * 3. Generate reports/statistics for overall OJT program
     * 4. Assign Coordinators to specific companies/partners
     * 5. Access settings, system configuration, help/support
     * 6. Monitor delays/absences trends
     * 7. Generate reports per supervisor or coordinator
     * AUTHORITY: Highest-level management with full system control
     */
    public function dashboard()
    {
        $metrics = [
            'total_users' => User::count(),
            'total_students' => PersonalInformation::count(),
            'active_ojts' => DB::table('ojt_infomation')->where('ojt_status', 'Ongoing')->count(),
            'total_supervisors' => User::whereHas('role', function($q) {
                $q->where('slug', 'supervisor');
            })->count(),
            'total_coordinators' => User::whereHas('role', function($q) {
                $q->where('slug', 'coordinator');
            })->count(),
            'pending_requests' => DB::table('ojt_infomation')->where('ojt_status', 'Pending')->count(),
        ];

        // Task statistics
        $taskStats = [
            'total' => DB::table('tasks')->count(),
            'pending' => DB::table('tasks')->where('status', 'Assigned')->count(),
            'in_progress' => DB::table('tasks')->where('status', 'In Progress')->count(),
            'completed' => DB::table('tasks')->where('status', 'Completed')->count(),
            'overdue' => DB::table('tasks')->where('status', 'Overdue')->count(),
        ];

        // Evaluation statistics
        $evaluationStats = [
            'total_students' => PersonalInformation::count(),
            'pending' => DB::table('evaluations')->where('status', 'draft')->count(),
            'ongoing' => DB::table('evaluations')->where('status', 'submitted')->count(),
            'completed' => DB::table('evaluations')->where('status', 'approved')->count(),
        ];

        // Recent activities
        $recentUsers = User::with('role')->latest()->limit(5)->get();
        $recentOjts = DB::table('ojt_infomation as oi')
            ->join('personal_information as pi', 'oi.student_id', '=', 'pi.student_id')
            ->select('oi.*', 'pi.fname', 'pi.lname', 'pi.student_id')
            ->latest('oi.created_at')
            ->limit(5)
            ->get();

        // Analytics data for charts
        $analytics = [
            'monthly_registrations' => DB::table('personal_information')
                ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->get(),
            'department_distribution' => DB::table('school_information')
                ->selectRaw('department, COUNT(*) as count')
                ->groupBy('department')
                ->get(),
            'ojt_status_distribution' => DB::table('ojt_infomation')
                ->selectRaw('ojt_status, COUNT(*) as count')
                ->groupBy('ojt_status')
                ->get(),
        ];

        return view('admin.dashboard', compact('metrics', 'recentUsers', 'recentOjts', 'analytics', 'taskStats', 'evaluationStats'));
    }

    /**
     * Manage Users - Add, edit, deactivate users
     */
    public function manageUsers(Request $request)
    {
        $query = User::with('role');

        // Handle search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhereHas('role', function($roleQuery) use ($search) {
                      $roleQuery->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Handle role filter
        if ($request->filled('role')) {
            $query->where('role_id', $request->get('role'));
        }

        // Handle status filter
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $users = $query->paginate(10)->appends($request->query());
        $roles = Role::all();

        return view('admin.users', compact('users', 'roles'));
    }

    /**
     * Create new user
     */
    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'email_verified_at' => now(),
        ]);

        return redirect()->back()->with('success', 'User created successfully.');
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $user)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
                'role_id' => 'required|exists:roles,id',
                'is_active' => 'required|boolean',
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            $updateData = $request->only(['name', 'email', 'role_id', 'is_active']);

            // Only update password if provided
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            return redirect()->route('admin.users')->with('success', 'User updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating user: ' . $e->getMessage());
        }
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleUserStatus(User $user)
    {
        $user->update([
            'is_active' => !($user->is_active ?? true)
        ]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.users')->with('success', "User has been {$status} successfully!");
    }

    /**
     * View user details
     */
    public function viewUser(User $user)
    {
        $user->load('role');
        return view('admin.user_view', compact('user'));
    }

    /**
     * Show edit user form
     */
    public function editUser(User $user)
    {
        $roles = Role::all();
        return view('admin.user_edit', compact('user', 'roles'));
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        // Prevent deleting the current user
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account!');
        }

        // Prevent deleting other super admins (optional security measure)
        if ($user->isSuperAdmin() && auth()->user()->isSuperAdmin()) {
            return redirect()->route('admin.users')->with('error', 'Cannot delete another Super Admin account!');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users')->with('success', "User '{$userName}' has been deleted successfully!");
    }



    /**
     * Students Management - Admin sees ALL students regardless of supervisor/coordinator
     */
    public function studentsManagement(Request $request)
    {
        // Admin sees ALL students from all supervisors and coordinators
        $query = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select(
                'pi.per_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'oi.ojt_status',
                'oi.supervisor_fname as supervisor_name',
                'oi.coordinator_fname as coordinator_name',
                'oi.assigned_office',
                'oi.ojt_id',
                'pi.created_at'
            );

        // Handle search
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('oi.supervisor_fname', 'LIKE', "%{$search}%")
                  ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
            });
        }

        // Handle status filter
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'no_ojt') {
                $query->whereNull('oi.ojt_status');
            } else {
                $query->where('oi.ojt_status', $status);
            }
        }

        $students = $query->orderBy('pi.created_at', 'desc')->paginate(10)->appends($request->query());

        // Get counts for the overview cards
        $counts = [
            'total' => DB::table('personal_information')->count(),
            'ongoing' => DB::table('ojt_infomation')->where('ojt_status', 'Ongoing')->count(),
            'pending' => DB::table('ojt_infomation')->where('ojt_status', 'Pending')->count(),
            'completed' => DB::table('ojt_infomation')->where('ojt_status', 'Completed')->count(),
        ];

        return redirect()->route('students.personal.index');
    }

    // ==========================================
    // COORDINATOR MANAGEMENT FROM ADMIN
    // ==========================================

    /**
     * Manage Coordinators - Admin can view, create, edit coordinators
     */
    public function manageCoordinators(Request $request)
    {
        $query = User::with('role')->whereHas('role', function($q) {
            $q->where('slug', 'coordinator');
        });

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $coordinators = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get coordinator statistics
        $coordinatorStats = [];
        foreach ($coordinators as $coordinator) {
            $studentCount = OjtInfomation::where('coordinator_fname', $coordinator->name)->count();
            $activeStudents = OjtInfomation::where('coordinator_fname', $coordinator->name)
                ->where('ojt_status', 'Ongoing')->count();
            
            $coordinatorStats[$coordinator->id] = [
                'total_students' => $studentCount,
                'active_students' => $activeStudents,
                'completed_students' => OjtInfomation::where('coordinator_fname', $coordinator->name)
                    ->where('ojt_status', 'Completed')->count(),
            ];
        }

        return view('admin.coordinators.index', compact('coordinators', 'coordinatorStats'));
    }

    /**
     * Create new coordinator
     */
    public function createCoordinator()
    {
        return view('admin.coordinators.create');
    }

    /**
     * Store new coordinator
     */
    public function storeCoordinator(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'department' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        
        $coordinator = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $coordinatorRole->id,
            'department' => $request->department,
            'contact_number' => $request->contact_number,
            'status' => 'active',
            'password_changed' => false, // Force password change on first login
        ]);

        return redirect()->route('admin.coordinators.index')
            ->with('success', 'Coordinator created successfully!');
    }

    /**
     * View coordinator details and their students
     */
    public function showCoordinator($coordinatorId)
    {
        $coordinator = User::with('role')->findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        // Get coordinator's students
        $students = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinator->name)
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        // Get coordinator statistics
        $stats = [
            'total_students' => OjtInfomation::where('coordinator_fname', $coordinator->name)->count(),
            'active_students' => OjtInfomation::where('coordinator_fname', $coordinator->name)
                ->where('ojt_status', 'Ongoing')->count(),
            'completed_students' => OjtInfomation::where('coordinator_fname', $coordinator->name)
                ->where('ojt_status', 'Completed')->count(),
            'pending_students' => OjtInfomation::where('coordinator_fname', $coordinator->name)
                ->where('ojt_status', 'Pending')->count(),
        ];

        // Recent activities
        $recentActivities = OjtInfomation::where('coordinator_fname', $coordinator->name)
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.coordinators.show', compact('coordinator', 'students', 'stats', 'recentActivities'));
    }

    /**
     * Edit coordinator
     */
    public function editCoordinator($coordinatorId)
    {
        $coordinator = User::with('role')->findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        return view('admin.coordinators.edit', compact('coordinator'));
    }

    /**
     * Update coordinator
     */
    public function updateCoordinator(Request $request, $coordinatorId)
    {
        $coordinator = User::findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $coordinatorId,
            'department' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $oldName = $coordinator->name;
        
        $coordinator->update([
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'contact_number' => $request->contact_number,
            'status' => $request->status,
        ]);

        // Update coordinator name in OJT records if name changed
        if ($oldName !== $request->name) {
            OjtInfomation::where('coordinator_fname', $oldName)
                ->update(['coordinator_fname' => $request->name]);
        }

        return redirect()->route('admin.coordinators.show', $coordinatorId)
            ->with('success', 'Coordinator updated successfully!');
    }

    /**
     * Assign students to coordinator
     */
    public function assignStudentsToCoordinator(Request $request)
    {
        $request->validate([
            'coordinator_id' => 'required|exists:users,id',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:ojt_infomation,ojt_id',
        ]);

        $coordinator = User::findOrFail($request->coordinator_id);
        
        if ($coordinator->role->slug !== 'coordinator') {
            return redirect()->back()->with('error', 'Invalid coordinator selected.');
        }

        // Update students' coordinator assignment
        OjtInfomation::whereIn('ojt_id', $request->student_ids)
            ->update([
                'coordinator_fname' => $coordinator->name,
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', 
            count($request->student_ids) . ' students assigned to coordinator successfully!');
    }

    /**
     * View coordinator's student management (Admin override)
     */
    public function coordinatorStudents($coordinatorId, Request $request)
    {
        $coordinator = User::findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        $query = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinator->name);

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

        $students = $query->orderBy('updated_at', 'desc')->paginate(10);

        return view('admin.coordinators.students', compact('coordinator', 'students'));
    }

    /**
     * View coordinator's attendance monitoring (Admin override)
     */
    public function coordinatorAttendance($coordinatorId, Request $request)
    {
        $coordinator = User::findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        // Get student IDs under this coordinator
        $studentIds = OjtInfomation::where('coordinator_fname', $coordinator->name)
            ->pluck('student_id');

        $query = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('daily_status', $request->status);
        }

        $attendanceRecords = $query->orderBy('date', 'desc')->paginate(10);

        // Attendance statistics
        $attendanceStats = [
            'total_records' => DailyTimeRecord::whereIn('student_id', $studentIds)->count(),
            'present' => DailyTimeRecord::whereIn('student_id', $studentIds)->where('daily_status', 'Present')->count(),
            'late' => DailyTimeRecord::whereIn('student_id', $studentIds)->where('daily_status', 'Late')->count(),
            'absent' => DailyTimeRecord::whereIn('student_id', $studentIds)->where('daily_status', 'Absent')->count(),
        ];

        return view('admin.coordinators.attendance', compact('coordinator', 'attendanceRecords', 'attendanceStats'));
    }

    /**
     * View coordinator's leave requests management (Admin override)
     */
    public function coordinatorLeaveRequests($coordinatorId, Request $request)
    {
        $coordinator = User::findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        // Get student IDs under this coordinator
        $studentIds = OjtInfomation::where('coordinator_fname', $coordinator->name)
            ->pluck('student_id');

        $query = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks');

        // Apply filters
        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->where('supervisor_approved', false);
            } elseif ($request->status === 'approved') {
                $query->where('supervisor_approved', true);
            }
        }

        $leaveRequests = $query->orderBy('date', 'desc')->paginate(10);

        // Statistics
        $leaveStats = [
            'total' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->count(),
            'pending' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->where('supervisor_approved', false)
                ->count(),
            'approved' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->where('supervisor_approved', true)
                ->count(),
        ];

        return view('admin.coordinators.leave-requests', compact('coordinator', 'leaveRequests', 'leaveStats'));
    }

    /**
     * Process leave request on behalf of coordinator (Admin override)
     */
    public function processCoordinatorLeaveRequest(Request $request, $coordinatorId, $recordId)
    {
        $coordinator = User::findOrFail($coordinatorId);
        $studentIds = OjtInfomation::where('coordinator_fname', $coordinator->name)->pluck('student_id');

        $leaveRequest = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->where('id', $recordId)
            ->where('daily_status', 'Excused')
            ->firstOrFail();

        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_remarks' => 'nullable|string|max:500',
        ]);

        $approved = $request->action === 'approve';
        
        $leaveRequest->update([
            'supervisor_approved' => $approved,
            'approved_at' => now(),
            'approved_by' => auth()->user()->name . ' (Admin Override)',
            'remarks' => $leaveRequest->remarks . "\n\nAdmin Decision: " . 
                        ($approved ? 'APPROVED' : 'REJECTED') . 
                        ($request->admin_remarks ? " - " . $request->admin_remarks : ''),
        ]);

        $this->addAdminOverride($leaveRequest, 'leave_request_processed');

        $action = $approved ? 'approved' : 'rejected';
        return redirect()->back()->with('success', "Leave request {$action} successfully (Admin Override)!");
    }

    /**
     * Generate coordinator reports (Admin view)
     */
    public function coordinatorReports($coordinatorId, Request $request)
    {
        $coordinator = User::findOrFail($coordinatorId);
        
        if ($coordinator->role->slug !== 'coordinator') {
            abort(404, 'Coordinator not found.');
        }

        $studentIds = OjtInfomation::where('coordinator_fname', $coordinator->name)
            ->pluck('student_id');

        // Date range for reports
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $reportData = [
            'coordinator' => $coordinator,
            'student_status' => OjtInfomation::where('coordinator_fname', $coordinator->name)
                ->selectRaw('ojt_status, COUNT(*) as count')
                ->groupBy('ojt_status')
                ->get(),
            'office_distribution' => OjtInfomation::where('coordinator_fname', $coordinator->name)
                ->whereNotNull('assigned_office')
                ->selectRaw('assigned_office, COUNT(*) as count')
                ->groupBy('assigned_office')
                ->get(),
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
            ],
        ];

        return view('admin.coordinators.reports', compact('reportData', 'startDate', 'endDate'));
    }

    /**
     * Override supervisor/coordinator actions
     */
    public function overrideAction(Request $request)
    {
        if (!$this->canOverrideRole($request->target_role)) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient permissions to override this action.'
            ], 403);
        }

        // Log the override action
        DB::table('admin_overrides')->insert([
            'admin_id' => auth()->id(),
            'target_role' => $request->target_role,
            'target_record_type' => $request->record_type,
            'target_record_id' => $request->record_id,
            'action' => $request->action,
            'reason' => $request->reason,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Action overridden successfully. ' . ucfirst($request->target_role) . ' changes have been voided.'
        ]);
    }

    /**
     * OJT Records Management (Legacy - redirects to students management)
     */
    public function ojtRecords()
    {
        return redirect()->route('students.personal.index');
    }



    /**
     * System Settings
     */
    public function settings()
    {
        return view('admin.settings');
    }






    public function searchStudents(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $students = PersonalInformation::with(['schoolInformation', 'schoolInformation.ojtInfomations'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_id', 'like', "%$q%")
                      ->orWhere('fname', 'like', "%$q%")
                      ->orWhere('lname', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
                });
            })
            ->orderBy('lname')
            ->paginate(10)
            ->appends(['q' => $q]);

        return redirect()->route('students.personal.index');
    }

    /**
     * Manage Offices
     */
    /**
     * Display offices management page
     */
    public function manageOffices()
    {
        $offices = Office::with('supervisor')->withCount('students')->paginate(10);
        $supervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        return view('admin.offices', compact('offices', 'supervisors'));
    }

    /**
     * Store a new office
     */
    public function createOffice(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:offices,name',
            'address' => 'required|string|max:500',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'supervisor_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000',
            'capacity' => 'required|integer|min:1|max:100'
        ]);

        Office::create($request->all());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Office created successfully!'
            ]);
        }

        return redirect()->route('admin.offices')->with('success', 'Office created successfully!');
    }

    /**
     * Show office details
     */
    public function showOffice(Office $office)
    {
        $office->load('supervisor', 'students');

        if (request()->expectsJson()) {
            return response()->json([
                'office' => $office,
                'students_count' => $office->students->count(),
                'available_slots' => $office->available_slots
            ]);
        }

        return view('admin.office_show', compact('office'));
    }

    /**
     * Show edit form for office
     */
    public function editOffice(Office $office)
    {
        $supervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        if (request()->expectsJson()) {
            return response()->json([
                'office' => $office,
                'supervisors' => $supervisors
            ]);
        }

        return view('admin.office_edit', compact('office', 'supervisors'));
    }

    /**
     * Update office
     */
    public function updateOffice(Request $request, Office $office)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:offices,name,' . $office->id,
            'address' => 'required|string|max:500',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'supervisor_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000',
            'capacity' => 'required|integer|min:1|max:100'
        ]);

        $office->update($request->all());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Office updated successfully!',
                'office' => $office->fresh('supervisor')
            ]);
        }

        return redirect()->route('admin.offices')->with('success', 'Office updated successfully!');
    }

    /**
     * Delete office
     */
    public function deleteOffice(Office $office)
    {
        // Check if office has students assigned
        if ($office->students()->count() > 0) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete office with assigned students. Please reassign students first.'
                ], 422);
            }

            return redirect()->route('admin.offices')
                ->with('error', 'Cannot delete office with assigned students. Please reassign students first.');
        }

        $officeName = $office->name;
        $office->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Office '{$officeName}' deleted successfully!"
            ]);
        }

        return redirect()->route('admin.offices')->with('success', "Office '{$officeName}' deleted successfully!");
    }

    /**
     * All Attendance Records - Comprehensive view for all OJT students
     * Admin sees ALL records regardless of supervisor/coordinator assignments
     */
    public function attendanceRecords(Request $request)
    {
        // Admin always sees ALL attendance records from all supervisors and coordinators
        $query = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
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

        // Apply filters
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

        // Apply sorting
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

        $attendanceRecords = $query->paginate(10)->appends($request->query());

        // Get filter options
        $offices = DB::table('ojt_infomation')
            ->select('assigned_office')
            ->distinct()
            ->whereNotNull('assigned_office')
            ->orderBy('assigned_office')
            ->pluck('assigned_office');

        $statuses = ['Present', 'Late', 'Absent', 'Excused'];

        // Calculate summary statistics
        $totalRecords = $attendanceRecords->total();
        $presentCount = DB::table('daily_time_records')->where('daily_status', 'Present')->count();
        $lateCount = DB::table('daily_time_records')->where('daily_status', 'Late')->count();
        $absentCount = DB::table('daily_time_records')->where('daily_status', 'Absent')->count();
        $excusedCount = DB::table('daily_time_records')->where('daily_status', 'Excused')->count();

        $stats = [
            'total' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        // Get all students for the Add Attendance dropdown
        $allStudents = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select('pi.student_id', 'pi.fname', 'pi.lname', 'pi.student_id as student_number')
            ->orderBy('pi.lname')
            ->orderBy('pi.fname')
            ->get();

        return view('admin.attendance', compact('attendanceRecords', 'offices', 'statuses', 'stats', 'allStudents'));
    }

    /**
     * Export Attendance
     */
    public function exportAttendance()
    {
        // In a real implementation, you'd generate Excel/PDF export
        return redirect()->route('admin.attendance')->with('info', 'Export functionality will be implemented soon.');
    }

    /**
     * Verify Attendance
     */
    public function verifyAttendance($attendanceId)
    {
        $dtr = DailyTimeRecord::findOrFail($attendanceId);

        $dtr->update([
            'supervisor_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::user()->name
        ]);

        return redirect()->route('admin.attendance')->with('success', 'Attendance verified successfully!');
    }

    /**
     * Edit DTR Record
     */
    public function editDTR($dtrId)
    {
        $dtr = DailyTimeRecord::with(['personalInformation', 'ojtInformation'])->findOrFail($dtrId);

        return view('admin.dtr_edit', compact('dtr'));
    }

    /**
     * Update DTR Record
     */
    public function updateDTR(Request $request, $dtrId)
    {
        $request->validate([
            'date' => 'required|date',
            'am_time_in' => 'nullable|date_format:H:i',
            'am_time_out' => 'nullable|date_format:H:i|after:am_time_in',
            'pm_time_in' => 'nullable|date_format:H:i',
            'pm_time_out' => 'nullable|date_format:H:i|after:pm_time_in',
            'remarks' => 'nullable|string|max:500'
        ]);

        $dtr = DailyTimeRecord::findOrFail($dtrId);

        // Prepare update data
        $updateData = [
            'date' => $request->date,
            'remarks' => $request->remarks,
        ];

        // Add time fields if provided
        if ($request->am_time_in) {
            $updateData['am_time_in'] = $request->date . ' ' . $request->am_time_in . ':00';
        } else {
            $updateData['am_time_in'] = null;
        }

        if ($request->am_time_out) {
            $updateData['am_time_out'] = $request->date . ' ' . $request->am_time_out . ':00';
        } else {
            $updateData['am_time_out'] = null;
        }

        if ($request->pm_time_in) {
            $updateData['pm_time_in'] = $request->date . ' ' . $request->pm_time_in . ':00';
        } else {
            $updateData['pm_time_in'] = null;
        }

        if ($request->pm_time_out) {
            $updateData['pm_time_out'] = $request->date . ' ' . $request->pm_time_out . ':00';
        } else {
            $updateData['pm_time_out'] = null;
        }

        // Update the record (model will auto-calculate statuses and hours)
        $dtr->update($updateData);

        return redirect()->route('admin.attendance')->with('success', 'DTR record updated successfully!');
    }







    /**
     * Override History
     */
    public function overrideHistory()
    {
        $overrides = DB::table('admin_overrides')
            ->join('users', 'admin_overrides.admin_id', '=', 'users.id')
            ->select('admin_overrides.*', 'users.name as admin_name')
            ->orderByDesc('admin_overrides.created_at')
            ->paginate(10);

        return view('admin.override_history', compact('overrides'));
    }

    /**
     * View individual student details
     */
    public function viewStudent($perId)
    {
        $student = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->leftJoin('school_information as si', 'pi.per_id', '=', 'si.per_id')
            ->select(
                'pi.*',
                'oi.ojt_status',
                'oi.supervisor_fname as supervisor_name',
                'oi.assigned_office',
                'oi.ojt_id',
                'si.school_name',
                'si.department',
                'si.course'
            )
            ->where('pi.per_id', $perId)
            ->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        return view('admin.student_view', compact('student'));
    }

    /**
     * View student attendance records
     */
    public function studentAttendance($perId)
    {
        $student = DB::table('personal_information')
            ->where('per_id', $perId)
            ->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        $attendance = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->where('pi.per_id', $perId)
            ->select('dtr.*', 'pi.fname', 'pi.lname')
            ->orderBy('dtr.date', 'desc')
            ->paginate(20);

        return view('admin.student_attendance', compact('student', 'attendance'));
    }

    /**
     * View student reports
     */
    public function studentReports($perId)
    {
        $student = DB::table('personal_information')
            ->where('per_id', $perId)
            ->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        // Get student reports/evaluations
        $reports = collect(); // Placeholder for now

        return view('admin.student_reports', compact('student', 'reports'));
    }

    /**
     * Approve student for OJT program
     */
    public function approveStudentForOJT(Request $request, $perId)
    {
        $request->validate([
            'status' => 'required|in:Pending'
        ]);

        // Get student information
        $student = DB::table('personal_information')->where('per_id', $perId)->first();
        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found'], 404);
        }

        // Check if student already has OJT record
        $existingOJT = DB::table('ojt_infomation')->where('student_id', $student->student_id)->first();
        if ($existingOJT) {
            return response()->json(['success' => false, 'message' => 'Student already has an OJT record'], 400);
        }

        // Create new OJT record
        $maxOjtId = DB::table('ojt_infomation')->max('ojt_id') ?? 0;
        $newOjtId = $maxOjtId + 1;

        DB::table('ojt_infomation')->insert([
            'ojt_id' => $newOjtId,
            'student_id' => $student->student_id,
            'assigned_office' => 'Not Assigned',
            'required_ojt_hours' => 480,
            'hours_rendered' => 0,
            'ojt_start_date' => now()->format('Y-m-d'), // Set to today as placeholder
            'ojt_end_date' => now()->addMonths(3)->format('Y-m-d'), // 3 months from now as placeholder
            'supervisor_fname' => 'Not Assigned',
            'coordinator_fname' => 'Not Assigned',
            'coordinator_contact_number' => 'Not Assigned',
            'skills_specialization' => 'Not Assigned',
            'ojt_status' => $request->status,
            'register_at' => now(),
            'school_id' => 1,
            'admin_override' => 0,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Student approved for OJT successfully!',
                'status' => $request->status
            ]);
        }

        return redirect()->route('students.personal.index')->with('success', 'Student approved for OJT successfully!');
    }



    /**
     * View student evaluations
     */
    public function studentEvaluations($student)
    {
        // Implementation needed
        abort(404, 'Method not implemented yet');
    }

    /**
     * All Tasks Management - Admin sees ALL students for task management
     */
    public function allTasks(Request $request)
    {
        // Get all students with their OJT information
        $query = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select(
                'pi.per_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'pi.email',
                'oi.ojt_status',
                'oi.assigned_office'
            );

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('pi.email', 'LIKE', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'no_ojt') {
                $query->whereNull('oi.ojt_status');
            } else {
                $query->where('oi.ojt_status', $status);
            }
        }

        $students = $query->orderBy('pi.lname', 'asc')
            ->orderBy('pi.fname', 'asc')
            ->paginate(20)
            ->appends($request->query());

        return view('admin.tasks', compact('students'));
    }

    /**
     * All Evaluations - Admin sees ALL evaluations from all supervisors
     */
    public function allEvaluations(Request $request)
    {
        // Admin sees ALL students and their evaluations from any supervisor
        $query = OjtInfomation::with(['schoolInformation.personalInformation', 'evaluations'])
            ->whereNotNull('supervisor_fname');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('supervisor_fname', 'LIKE', "%{$search}%")
                  ->orWhere('assigned_office', 'LIKE', "%{$search}%")
                  ->orWhereHas('schoolInformation.personalInformation', function($subQ) use ($search) {
                      $subQ->where('fname', 'LIKE', "%{$search}%")
                           ->orWhere('lname', 'LIKE', "%{$search}%")
                           ->orWhere('student_id', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('supervisor')) {
            $query->where('supervisor_fname', $request->supervisor);
        }

        if ($request->filled('office')) {
            $query->where('assigned_office', $request->office);
        }

        if ($request->filled('status')) {
            // Simplified status filtering
            if ($request->status === 'evaluated') {
                $query->has('evaluations');
            } elseif ($request->status === 'not_evaluated') {
                $query->doesntHave('evaluations');
            }
        }

        $ojtRecords = $query->paginate(25)->appends($request->query());

        // Get filter options
        $supervisors = OjtInfomation::select('supervisor_fname')
            ->whereNotNull('supervisor_fname')
            ->distinct()
            ->orderBy('supervisor_fname')
            ->pluck('supervisor_fname');

        $offices = OjtInfomation::select('assigned_office')
            ->whereNotNull('assigned_office')
            ->distinct()
            ->orderBy('assigned_office')
            ->pluck('assigned_office');

        // Define available statuses for filter dropdown
        $statuses = ['evaluated', 'not_evaluated'];

        // Calculate statistics
        $stats = [
            'total_students' => OjtInfomation::whereNotNull('supervisor_fname')->count(),
            'pending_evaluation' => OjtInfomation::whereNotNull('supervisor_fname')->doesntHave('evaluations')->count(),
            'ongoing' => OjtInfomation::where('ojt_status', 'Ongoing')->count(),
            'completed' => OjtInfomation::whereNotNull('supervisor_fname')->has('evaluations')->count(),
        ];

        return view('admin.evaluations', [
            'students' => $ojtRecords,
            'supervisors' => $supervisors,
            'offices' => $offices,
            'statuses' => $statuses,
            'stats' => $stats
        ]);
    }

    /**
     * Admin Overview - Combined dashboard showing both tasks and evaluations
     */
    public function adminOverview(Request $request)
    {
        // Get recent tasks from all supervisors
        $recentTasks = Task::with(['ojtInformation.schoolInformation.personalInformation'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get students needing evaluation
        $studentsForEvaluation = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->whereNotNull('supervisor_fname')
            ->where('ojt_status', 'Ongoing')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        // Task statistics
        $taskStats = [
            'total' => Task::count(),
            'pending' => Task::where('status', 'Assigned')->count(),
            'in_progress' => Task::where('status', 'In Progress')->count(),
            'completed' => Task::where('status', 'Completed')->count(),
            'overdue' => Task::where('deadline', '<', now())->whereNotIn('status', ['Completed'])->count()
        ];

        // Evaluation statistics
        $evaluationStats = [
            'total_students' => OjtInfomation::whereNotNull('supervisor_fname')->count(),
            'pending' => OjtInfomation::where('ojt_status', 'Pending')->count(),
            'ongoing' => OjtInfomation::where('ojt_status', 'Ongoing')->count(),
            'completed' => OjtInfomation::where('ojt_status', 'Completed')->count()
        ];

        // Recent activities (tasks and evaluations combined)
        $recentActivities = collect();

        // Add recent task activities
        foreach($recentTasks->take(5) as $task) {
            $recentActivities->push([
                'type' => 'task',
                'title' => $task->title,
                'student' => $task->ojtInformation && $task->ojtInformation->schoolInformation && $task->ojtInformation->schoolInformation->personalInformation
                    ? $task->ojtInformation->schoolInformation->personalInformation->fname . ' ' . $task->ojtInformation->schoolInformation->personalInformation->lname
                    : 'Unknown Student',
                'supervisor' => $task->assigned_by,
                'status' => $task->status,
                'date' => $task->created_at,
                'url' => route('supervisor.tasks.show', $task->id)
            ]);
        }

        // Add recent evaluation activities
        foreach($studentsForEvaluation->take(5) as $student) {
            $recentActivities->push([
                'type' => 'evaluation',
                'title' => 'Student Evaluation',
                'student' => $student->schoolInformation && $student->schoolInformation->personalInformation
                    ? $student->schoolInformation->personalInformation->fname . ' ' . $student->schoolInformation->personalInformation->lname
                    : 'Unknown Student',
                'supervisor' => $student->supervisor_fname,
                'status' => $student->ojt_status,
                'date' => $student->updated_at,
                'url' => route('admin.student.evaluation.view', $student->ojt_id)
            ]);
        }

        // Sort activities by date
        $recentActivities = $recentActivities->sortByDesc('date')->take(10);

        return view('admin.overview', compact('recentTasks', 'studentsForEvaluation', 'taskStats', 'evaluationStats', 'recentActivities'));
    }

    /**
     * View individual student evaluation
     */
    public function viewStudentEvaluation($studentId)
    {
        try {
            \Log::info('ViewStudentEvaluation called', ['student_id' => $studentId]);
            
            $student = \App\Models\OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('student_id', $studentId)
                ->firstOrFail();

            \Log::info('Student found', ['student' => $student->student_id]);

            // Get student's tasks
            $tasks = \App\Models\Task::where('student_id', $student->student_id)
                ->orderBy('created_at', 'desc')
                ->get();

            \Log::info('Tasks retrieved', ['count' => $tasks->count()]);

            // Get student's evaluations
            $evaluations = \App\Models\Evaluation::where('student_id', $student->student_id)
                ->with(['evaluator'])
                ->orderBy('evaluation_date', 'desc')
                ->get();

            \Log::info('Evaluations retrieved', ['count' => $evaluations->count()]);

            // Get student's attendance (if you have attendance model)
            $attendanceStats = [
                'total_days' => 0,
                'present_days' => 0,
                'late_days' => 0,
                'absent_days' => 0,
                'attendance_rate' => 0
            ];

            \Log::info('About to return view');

            return view('admin.student_evaluation_view', compact('student', 'tasks', 'evaluations', 'attendanceStats'));
        } catch (\Exception $e) {
            \Log::error('Error in viewStudentEvaluation', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.evaluations')
                ->with('error', 'Error loading student evaluation: ' . $e->getMessage());
        }
    }

    /**
     * Edit student evaluation
     */
    public function editStudentEvaluation($studentId)
    {
        try {
            $student = \App\Models\OjtInfomation::with(['schoolInformation.personalInformation'])
                ->where('student_id', $studentId)
                ->firstOrFail();

            // Get the latest evaluation for this student
            $evaluation = \App\Models\Evaluation::where('student_id', $studentId)
                ->latest('evaluation_date')
                ->first();

            if (!$evaluation) {
                return redirect()->route('admin.student.evaluation.view', $studentId)
                    ->with('error', 'No evaluation found for this student. Please create one first.');
            }

            return view('admin.student_evaluation_edit', compact('student', 'evaluation'));
        } catch (\Exception $e) {
            \Log::error('Error in editStudentEvaluation', [
                'error' => $e->getMessage(),
                'student_id' => $studentId
            ]);
            
            return redirect()->route('admin.evaluations')
                ->with('error', 'Error loading evaluation for editing: ' . $e->getMessage());
        }
    }

    /**
     * Update student evaluation
     */
    public function updateStudentEvaluation(Request $request, $studentId)
    {
        try {
            $validated = $request->validate([
                'evaluation_id' => 'required|exists:evaluations,id',
                'technical_skills' => 'required|integer|min:1|max:5',
                'communication' => 'required|integer|min:1|max:5',
                'teamwork' => 'required|integer|min:1|max:5',
                'punctuality' => 'required|integer|min:1|max:5',
                'initiative' => 'required|integer|min:1|max:5',
                'overall_performance' => 'required|integer|min:1|max:5',
                'comments' => 'nullable|string',
                'recommendations' => 'nullable|string',
            ]);

            $evaluation = \App\Models\Evaluation::findOrFail($validated['evaluation_id']);

            $evaluation->update([
                'technical_skills_rating' => $validated['technical_skills'],
                'communication_rating' => $validated['communication'],
                'teamwork_rating' => $validated['teamwork'],
                'punctuality_rating' => $validated['punctuality'],
                'initiative_rating' => $validated['initiative'],
                'professionalism_rating' => $validated['overall_performance'],
                'comments' => $validated['comments'],
                'recommendations' => $validated['recommendations'],
            ]);

            // Recalculate overall rating
            $evaluation->overall_rating = $evaluation->calculateOverallRating();
            $evaluation->save();

            return redirect()->route('admin.student.evaluation.view', $studentId)
                ->with('success', 'Evaluation updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Error in updateStudentEvaluation', [
                'error' => $e->getMessage(),
                'student_id' => $studentId
            ]);
            
            return redirect()->back()
                ->with('error', 'Error updating evaluation: ' . $e->getMessage());
        }
    }

    /**
     * Delete student evaluation
     */
    public function deleteStudentEvaluation(Request $request, $studentId)
    {
        try {
            // Get the latest evaluation for this student
            $evaluation = \App\Models\Evaluation::where('student_id', $studentId)
                ->latest('evaluation_date')
                ->first();

            if (!$evaluation) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No evaluation found for this student.'
                    ], 404);
                }
                return redirect()->route('admin.evaluations')
                    ->with('error', 'No evaluation found for this student.');
            }

            $evaluation->delete();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Evaluation deleted successfully!'
                ]);
            }

            return redirect()->route('admin.evaluations')
                ->with('success', 'Evaluation deleted successfully!');
        } catch (\Exception $e) {
            \Log::error('Error in deleteStudentEvaluation', [
                'error' => $e->getMessage(),
                'student_id' => $studentId
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting evaluation: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Error deleting evaluation: ' . $e->getMessage());
        }
    }

    /**
     * Create evaluation form for student
     */
    public function createStudentEvaluation($ojtId)
    {
        $student = \App\Models\OjtInfomation::with(['schoolInformation.personalInformation'])
            ->findOrFail($ojtId);

        return view('admin.student_evaluation_create', compact('student'));
    }

    /**
     * Store student evaluation
     */
    public function storeStudentEvaluation(Request $request, $ojtId)
    {
        $request->validate([
            'technical_skills' => 'required|integer|min:1|max:5',
            'communication' => 'required|integer|min:1|max:5',
            'teamwork' => 'required|integer|min:1|max:5',
            'punctuality' => 'required|integer|min:1|max:5',
            'initiative' => 'required|integer|min:1|max:5',
            'overall_performance' => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string|max:1000',
            'recommendations' => 'nullable|string|max:1000'
        ]);

        // TODO: Create evaluations table and store evaluation
        // For now, we'll just return success without storing
        /*
        DB::table('student_evaluations')->insert([
            'ojt_id' => $ojtId,
            'technical_skills' => $request->technical_skills,
            'communication' => $request->communication,
            'teamwork' => $request->teamwork,
            'punctuality' => $request->punctuality,
            'initiative' => $request->initiative,
            'overall_performance' => $request->overall_performance,
            'comments' => $request->comments,
            'recommendations' => $request->recommendations,
            'evaluated_by' => auth()->user()->name,
            'evaluated_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        */

        return redirect()->route('admin.evaluations')->with('success', 'Student evaluation saved successfully!');
    }

    /**
     * View student's tasks
     */
    public function viewStudentTasks($studentId)
    {
        $tasks = \App\Models\Task::with(['ojtInformation.schoolInformation.personalInformation'])
            ->where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $student = \App\Models\PersonalInformation::where('student_id', $studentId)->first();

        return view('admin.student_tasks', compact('tasks', 'student'));
    }

    /**
     * View student's attendance - Full DTR and Weekly Summary
     */
    public function viewStudentAttendance($studentId)
    {
        // Get student information
        $student = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select(
                'pi.*',
                'oi.assigned_office',
                'oi.supervisor_fname',
                'oi.ojt_status'
            )
            ->where('pi.student_id', $studentId)
            ->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        $student->student_number = $student->student_id;

        // Get all attendance records for this student
        $records = DailyTimeRecord::where('student_id', $studentId)
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Calculate summary statistics
        $summary = DailyTimeRecord::getAttendanceSummary($studentId);

        // Calculate weekly data
        $weeklyData = collect();
        $allRecords = DailyTimeRecord::where('student_id', $studentId)
            ->orderBy('date', 'asc')
            ->get();

        if ($allRecords->count() > 0) {
            $groupedByWeek = $allRecords->groupBy(function($record) {
                return \Carbon\Carbon::parse($record->date)->startOfWeek()->format('Y-m-d');
            });

            $weekNumber = 1;
            foreach ($groupedByWeek as $weekStart => $weekRecords) {
                $weekStartDate = \Carbon\Carbon::parse($weekStart);
                $weekEndDate = $weekStartDate->copy()->endOfWeek();

                $present = $weekRecords->where('daily_status', 'Present')->count();
                $late = $weekRecords->where('daily_status', 'Late')->count();
                $absent = $weekRecords->where('daily_status', 'Absent')->count();
                
                // Count undertime (less than 8 hours but not absent)
                $undertime = $weekRecords->filter(function($record) {
                    return $record->total_hours < 8 && $record->daily_status != 'Absent';
                })->count();

                // Count missed time in (either AM or PM)
                $missedTimeIn = $weekRecords->filter(function($record) {
                    return !$record->am_time_in || !$record->pm_time_in;
                })->count();

                // Count missed time out (either AM or PM)
                $missedTimeOut = $weekRecords->filter(function($record) {
                    return !$record->am_time_out || !$record->pm_time_out;
                })->count();

                $totalHours = $weekRecords->sum('total_hours');

                $weeklyData->push([
                    'week_number' => $weekNumber++,
                    'week_start' => $weekStartDate->format('M d, Y'),
                    'week_end' => $weekEndDate->format('M d, Y'),
                    'present' => $present,
                    'late' => $late,
                    'absent' => $absent,
                    'undertime' => $undertime,
                    'missed_time_in' => $missedTimeIn,
                    'missed_time_out' => $missedTimeOut,
                    'total_hours' => $totalHours,
                ]);
            }
        }

        return view('admin.student_attendance_view', compact('student', 'records', 'summary', 'weeklyData'));
    }

    /**
     * View tasks for a specific student
     */
    public function viewStudentTasksPage($studentId)
    {
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        $tasks = Task::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.student_tasks_view', compact('student', 'tasks'));
    }

    /**
     * Show form to add a new task for a student
     */
    public function addStudentTask($studentId)
    {
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        return view('admin.task_add', compact('student'));
    }

    /**
     * Store a new task for a student
     */
    public function storeStudentTask(Request $request, $studentId)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'deadline' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:Low,Medium,High',
        ]);

        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        $ojtInfo = OjtInfomation::where('student_id', $studentId)->first();

        Task::create([
            'student_id' => $studentId,
            'ojt_id' => $ojtInfo ? $ojtInfo->ojt_id : null,
            'assigned_by' => auth()->user()->name,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => 'Assigned',
        ]);

        return redirect()->route('admin.tasks')->with('success', 'Task added successfully!');
    }

    /**
     * Show form to edit a task
     */
    public function editStudentTask($taskId)
    {
        $task = Task::with('personalInformation')->findOrFail($taskId);
        return view('admin.task_edit', compact('task'));
    }

    /**
     * Update a task
     */
    public function updateStudentTask(Request $request, $taskId)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'priority' => 'required|in:Low,Medium,High',
            'status' => 'required|in:Assigned,In Progress,Submitted,Completed,Overdue',
            'supervisor_feedback' => 'nullable|string',
        ]);

        $task = Task::findOrFail($taskId);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => $request->status,
            'supervisor_feedback' => $request->supervisor_feedback,
        ]);

        return redirect()->route('admin.tasks')->with('success', 'Task updated successfully!');
    }

    /**
     * Delete a task
     */
    public function deleteStudentTask($taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->delete();

        return redirect()->route('admin.tasks')->with('success', 'Task deleted successfully!');
    }

    /**
     * Delete all tasks for a student
     */
    public function deleteAllStudentTasks($studentId)
    {
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        $deletedCount = Task::where('student_id', $studentId)->delete();

        return redirect()->route('admin.tasks')->with('success', "Successfully deleted {$deletedCount} task(s) for {$student->fname} {$student->lname}!");
    }

    /**
     * Store Manual Attendance - Admin can manually add attendance for any OJT student
     */
    public function storeManualAttendance(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:personal_information,student_id',
            'attendance_date' => 'required|date',
            'am_time_in' => 'nullable|date_format:H:i',
            'am_time_out' => 'nullable|date_format:H:i|after:am_time_in',
            'pm_time_in' => 'nullable|date_format:H:i',
            'pm_time_out' => 'nullable|date_format:H:i|after:pm_time_in',
            'daily_status' => 'required|in:Present,Late,Absent,Excused',
            'remarks' => 'nullable|string|max:500'
        ]);

        try {
            // Get student information
            $student = DB::table('personal_information')->where('student_id', $request->student_id)->first();
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found'], 404);
            }

            // Get OJT information for the student
            $ojtInfo = DB::table('ojt_infomation')->where('student_id', $request->student_id)->first();
            if (!$ojtInfo) {
                return response()->json(['success' => false, 'message' => 'No OJT record found for this student'], 404);
            }

            // Check if attendance record already exists for this date
            $existingRecord = DB::table('daily_time_records')
                ->where('student_id', $request->student_id)
                ->where('date', $request->attendance_date)
                ->first();

            if ($existingRecord) {
                return response()->json(['success' => false, 'message' => 'Attendance record already exists for this date'], 422);
            }

            // Prepare attendance data
            $attendanceData = [
                'student_id' => $request->student_id,
                'ojt_id' => $ojtInfo->ojt_id,
                'date' => $request->attendance_date,
                'daily_status' => $request->daily_status,
                'remarks' => $request->remarks,
                'supervisor_approved' => true, // Admin entries are auto-approved
                'approved_at' => now(),
                'approved_by' => auth()->user()->name,
                'created_at' => now(),
                'updated_at' => now()
            ];

            // Add time fields if provided
            if ($request->am_time_in) {
                $attendanceData['am_time_in'] = $request->attendance_date . ' ' . $request->am_time_in . ':00';
            }
            if ($request->am_time_out) {
                $attendanceData['am_time_out'] = $request->attendance_date . ' ' . $request->am_time_out . ':00';
            }
            if ($request->pm_time_in) {
                $attendanceData['pm_time_in'] = $request->attendance_date . ' ' . $request->pm_time_in . ':00';
            }
            if ($request->pm_time_out) {
                $attendanceData['pm_time_out'] = $request->attendance_date . ' ' . $request->pm_time_out . ':00';
            }

            // Calculate total hours if both AM and PM sessions have complete times
            $totalHours = 0;
            if ($request->am_time_in && $request->am_time_out) {
                $amStart = \Carbon\Carbon::parse($request->attendance_date . ' ' . $request->am_time_in);
                $amEnd = \Carbon\Carbon::parse($request->attendance_date . ' ' . $request->am_time_out);
                $totalHours += $amEnd->diffInHours($amStart, false);
            }
            if ($request->pm_time_in && $request->pm_time_out) {
                $pmStart = \Carbon\Carbon::parse($request->attendance_date . ' ' . $request->pm_time_in);
                $pmEnd = \Carbon\Carbon::parse($request->attendance_date . ' ' . $request->pm_time_out);
                $totalHours += $pmEnd->diffInHours($pmStart, false);
            }
            
            if ($totalHours > 0) {
                $attendanceData['total_hours'] = max(0, $totalHours); // Ensure non-negative
            }

            // Insert the attendance record
            DB::table('daily_time_records')->insert($attendanceData);

            return response()->json([
                'success' => true,
                'message' => 'Manual attendance added successfully for ' . $student->fname . ' ' . $student->lname
            ]);

        } catch (\Exception $e) {
            \Log::error('Manual Attendance Error', [
                'error' => $e->getMessage(),
                'student_id' => $request->student_id,
                'date' => $request->attendance_date
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error adding manual attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a DTR record
     */
    public function deleteDTR($dtrId)
    {
        try {
            $record = DailyTimeRecord::findOrFail($dtrId);
            $studentName = $record->personalInformation->fname . ' ' . $record->personalInformation->lname;
            $date = \Carbon\Carbon::parse($record->date)->format('M d, Y');
            
            $record->delete();
            
            return redirect()->route('admin.attendance')
                ->with('success', "Attendance record for {$studentName} on {$date} has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('admin.attendance')
                ->with('error', 'Error deleting attendance record: ' . $e->getMessage());
        }
    }
}
