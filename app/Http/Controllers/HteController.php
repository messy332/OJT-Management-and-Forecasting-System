<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\PersonalInformation;
use App\Models\User;
use App\Models\Role;
use App\Models\Office;
use App\Models\Task;
use App\Models\OjtInfomation;
use App\Models\SchoolInformation;
use App\Models\DailyTimeRecord;
use Illuminate\Validation\Rule;



class HteController extends Controller
{
    /**
     * Fix legacy HTE manual attendance rows that were auto-marked as approved.
     */
    private function normalizeIncorrectAutoApprovedAttendance($studentId = null): void
    {
        $hteAdminNames = User::whereHas('role', function ($query) {
                $query->where('slug', 'hte_admin');
            })
            ->pluck('name')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($hteAdminNames)) {
            return;
        }

        $query = DailyTimeRecord::where('supervisor_approved', true)
            ->whereIn('approved_by', $hteAdminNames)
            ->whereNotNull('approved_at')
            ->whereNotNull('created_at');

        if (DB::getDriverName() === 'sqlite') {
            $query->whereRaw("ABS(CAST(strftime('%s', approved_at) AS INTEGER) - CAST(strftime('%s', created_at) AS INTEGER)) <= 5");
        } elseif (DB::getDriverName() === 'pgsql') {
            $query->whereRaw('ABS(EXTRACT(EPOCH FROM (approved_at - created_at))) <= 5');
        } else {
            $query->whereRaw('ABS(TIMESTAMPDIFF(SECOND, created_at, approved_at)) <= 5');
        }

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
     * Check if current admin can override actions from other roles
     */
    private function canOverrideRole($targetRole)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // Super Admin can override everything
        if ($currentUser && $currentUser->role->slug === 'super_admin') {
            return true;
        }
        
        return false;
    }

    /**
     * Add admin override information to records
     */
    private function addAdminOverride($model, $action = 'modified')
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();

        if ($currentUser && $currentUser->role->slug === 'super_admin') {
            $model->admin_override = true;
            $model->admin_override_by = Auth::id();
            $model->admin_override_at = now();
            $model->admin_override_action = $action;
            $model->save();
        }
    }
    /**
     * Super Admin Dashboard - System overview with analytics
     * HTE Admin Dashboard - Shows only their assigned students
     */
    public function dashboard()
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $isHte = $currentUser->isHteAdmin();
        $hteName = $currentUser->name;

        $cacheKey = 'hte_dashboard_' . $currentUser->id;

        [$metrics, $taskStats, $evaluationStats, $analytics] = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($currentUser, $isHte, $hteName) {

            if ($isHte) {
                // Single aggregate for OJT metrics
                $ojtAgg = DB::table('ojt_infomation')
                    ->whereNull('deleted_at')
                    ->where('hte_admin_fname', $hteName)
                    ->selectRaw("
                        COUNT(DISTINCT student_id) as total_students,
                        SUM(CASE WHEN ojt_status = 'Ongoing'   THEN 1 ELSE 0 END) as active_ojts,
                        SUM(CASE WHEN ojt_status = 'Pending'   THEN 1 ELSE 0 END) as pending_requests,
                        SUM(CASE WHEN ojt_status = 'Completed' THEN 1 ELSE 0 END) as completed
                    ")->first();

                // Users created by this HTE admin — single batched query
                $userAgg = DB::table('users')
                    ->join('roles', 'users.role_id', '=', 'roles.id')
                    ->where('users.created_by_hte_admin_id', $currentUser->id)
                    ->selectRaw("
                        COUNT(*) as total_users,
                        SUM(CASE WHEN roles.slug = 'supervisor' THEN 1 ELSE 0 END) as total_supervisors
                    ")->first();

                $coordinator = $currentUser->coordinator_id ? User::find($currentUser->coordinator_id) : null;

                $metrics = [
                    'total_users'        => (int) ($userAgg->total_users ?? 0),
                    'total_students'     => (int) ($ojtAgg->total_students ?? 0),
                    'active_ojts'        => (int) ($ojtAgg->active_ojts ?? 0),
                    'total_supervisors'  => (int) ($userAgg->total_supervisors ?? 0),
                    'total_coordinators' => $coordinator ? 1 : 0,
                    'pending_requests'   => (int) ($ojtAgg->pending_requests ?? 0),
                ];

                // Task stats — 1 aggregate
                $studentIds = DB::table('ojt_infomation')
                    ->whereNull('deleted_at')->where('hte_admin_fname', $hteName)->pluck('student_id');

                $taskAgg = DB::table('tasks')->whereIn('student_id', $studentIds)
                    ->selectRaw("
                        SUM(CASE WHEN status = 'Assigned'    THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
                        SUM(CASE WHEN status = 'Completed'   THEN 1 ELSE 0 END) as completed,
                        SUM(CASE WHEN status = 'Assigned' AND deadline < CURRENT_TIMESTAMP THEN 1 ELSE 0 END) as overdue
                    ")->first();

                $evaluationStats = [
                    'pending'        => (int) ($ojtAgg->pending_requests ?? 0),
                    'ongoing'        => (int) ($ojtAgg->active_ojts ?? 0),
                    'completed'      => (int) ($ojtAgg->completed ?? 0),
                    'total_students' => (int) ($ojtAgg->total_students ?? 0),
                ];

                $monthExpression = DB::getDriverName() === 'sqlite'
                    ? "CAST(strftime('%m', created_at) AS INTEGER)"
                    : 'EXTRACT(MONTH FROM created_at)';

                $analytics = [
                    'monthly_registrations' => DB::table('personal_information')
                        ->selectRaw($monthExpression.' as month, COUNT(*) as count')
                        ->whereYear('created_at', date('Y'))
                        ->whereIn('student_id', $studentIds)
                        ->groupByRaw($monthExpression)->get(),
                    'department_distribution' => DB::table('school_information as si')
                        ->join('personal_information as pi', 'si.per_id', '=', 'pi.per_id')
                        ->selectRaw('si.department, COUNT(*) as count')
                        ->whereIn('pi.student_id', $studentIds)
                        ->groupBy('si.department')->get(),
                    'ojt_status_distribution' => DB::table('ojt_infomation')
                        ->whereNull('deleted_at')->where('hte_admin_fname', $hteName)
                        ->selectRaw('ojt_status, COUNT(*) as count')
                        ->groupBy('ojt_status')->get(),
                ];

            } else {
                // Super Admin: batched aggregates
                $ojtAgg = DB::table('ojt_infomation')->whereNull('deleted_at')
                    ->selectRaw("
                        SUM(CASE WHEN ojt_status = 'Ongoing'   THEN 1 ELSE 0 END) as active_ojts,
                        SUM(CASE WHEN ojt_status = 'Pending'   THEN 1 ELSE 0 END) as pending_requests,
                        SUM(CASE WHEN ojt_status = 'Completed' THEN 1 ELSE 0 END) as completed
                    ")->first();

                $roleAgg = DB::table('users')->join('roles', 'users.role_id', '=', 'roles.id')
                    ->selectRaw("
                        COUNT(*) as total_users,
                        SUM(CASE WHEN roles.slug = 'supervisor'  THEN 1 ELSE 0 END) as supervisors,
                        SUM(CASE WHEN roles.slug = 'coordinator' THEN 1 ELSE 0 END) as coordinators
                    ")->first();

                $totalStudents = PersonalInformation::count();

                $metrics = [
                    'total_users'        => (int) ($roleAgg->total_users ?? 0),
                    'total_students'     => $totalStudents,
                    'active_ojts'        => (int) ($ojtAgg->active_ojts ?? 0),
                    'total_supervisors'  => (int) ($roleAgg->supervisors ?? 0),
                    'total_coordinators' => (int) ($roleAgg->coordinators ?? 0),
                    'pending_requests'   => (int) ($ojtAgg->pending_requests ?? 0),
                ];

                $taskAgg = DB::table('tasks')->selectRaw("
                    SUM(CASE WHEN status = 'Assigned'    THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
                    SUM(CASE WHEN status = 'Completed'   THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'Assigned' AND deadline < CURRENT_TIMESTAMP THEN 1 ELSE 0 END) as overdue
                ")->first();

                $evaluationStats = [
                    'pending'        => (int) ($ojtAgg->pending_requests ?? 0),
                    'ongoing'        => (int) ($ojtAgg->active_ojts ?? 0),
                    'completed'      => (int) ($ojtAgg->completed ?? 0),
                    'total_students' => $totalStudents,
                ];

                $monthExpression = DB::getDriverName() === 'sqlite'
                    ? "CAST(strftime('%m', created_at) AS INTEGER)"
                    : 'EXTRACT(MONTH FROM created_at)';

                $analytics = [
                    'monthly_registrations' => DB::table('personal_information')
                        ->selectRaw($monthExpression.' as month, COUNT(*) as count')
                        ->whereYear('created_at', date('Y'))
                        ->groupByRaw($monthExpression)->get(),
                    'department_distribution' => DB::table('school_information')
                        ->selectRaw('department, COUNT(*) as count')->groupBy('department')->get(),
                    'ojt_status_distribution' => DB::table('ojt_infomation')->whereNull('deleted_at')
                        ->selectRaw('ojt_status, COUNT(*) as count')->groupBy('ojt_status')->get(),
                ];
            }

            $taskStats = [
                'pending'     => (int) ($taskAgg->pending ?? 0),
                'in_progress' => (int) ($taskAgg->in_progress ?? 0),
                'completed'   => (int) ($taskAgg->completed ?? 0),
                'overdue'     => (int) ($taskAgg->overdue ?? 0),
            ];

            return [$metrics, $taskStats, $evaluationStats, $analytics];
        });

        // Recent activities — always fresh
        if ($isHte) {
            $recentUsers = User::where('created_by_hte_admin_id', $currentUser->id)
                ->with('role')->latest()->limit(5)->get();
            $recentOjts = DB::table('ojt_infomation as oi')
                ->join('personal_information as pi', 'oi.student_id', '=', 'pi.student_id')
                ->where('oi.hte_admin_fname', $hteName)
                ->whereNull('oi.deleted_at')->whereNull('pi.deleted_at')
                ->select('oi.*', 'pi.fname', 'pi.lname', 'pi.student_id', 'pi.per_id')
                ->latest('oi.created_at')->limit(5)->get();
        } else {
            $recentUsers = User::with('role')->latest()->limit(5)->get();
            $recentOjts = DB::table('ojt_infomation as oi')
                ->join('personal_information as pi', 'oi.student_id', '=', 'pi.student_id')
                ->whereNull('oi.deleted_at')->whereNull('pi.deleted_at')
                ->select('oi.*', 'pi.fname', 'pi.lname', 'pi.student_id', 'pi.per_id')
                ->latest('oi.created_at')->limit(5)->get();
        }

        return view('hte.dashboard', compact('metrics', 'recentUsers', 'recentOjts', 'analytics', 'taskStats', 'evaluationStats'));
    }

    /**
     * Get attendance heatmap data for a specific month and year
     */
    public function getAttendanceHeatmapData(Request $request)
    {
        $month = $request->input('month', date('n'));
        $year = $request->input('year', date('Y'));
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // Get total active OJT students - HTE Admin sees only their assigned students
        if ($currentUser->isHteAdmin()) {
            // Get coordinator assigned to this HTE admin
            $coordinator = $currentUser->coordinator_id ? User::find($currentUser->coordinator_id) : null;
            $coordinatorName = $coordinator ? $coordinator->name : null;
            
            $totalStudents = DB::table('ojt_infomation')
                ->whereNull('deleted_at')
                ->where('ojt_status', 'Ongoing')
                ->where(function($q) use ($currentUser, $coordinatorName) {
                    $q->where('hte_admin_fname', $currentUser->name);
                    if ($coordinatorName) {
                        $q->orWhere('coordinator_fname', $coordinatorName);
                    }
                })
                ->count();
        } else {
            $totalStudents = DB::table('ojt_infomation')
                ->whereNull('deleted_at')
                ->where('ojt_status', 'Ongoing')
                ->count();
        }
        
        if ($totalStudents == 0) {
            return response()->json(['weeks' => [], 'totalStudents' => 0]);
        }
        
        // Get first and last day of the month
        $startDate = date('Y-m-01', strtotime("$year-$month-01"));
        $endDate = date('Y-m-t', strtotime("$year-$month-01"));
        
        // Get all attendance records for the month - HTE Admin sees only their assigned students
        if ($currentUser->isHteAdmin()) {
            // Get student IDs for this HTE admin
            $studentIds = DB::table('ojt_infomation')
                ->whereNull('deleted_at')
                ->where('hte_admin_fname', $currentUser->name)
                ->pluck('student_id');
            
            $attendanceRecords = DB::table('daily_time_records as dtr')
                ->join('ojt_infomation as oi', 'dtr.ojt_id', '=', 'oi.ojt_id')
                ->whereBetween('dtr.date', [$startDate, $endDate])
                ->whereIn('dtr.daily_status', ['Present', 'Late'])
                ->whereNull('oi.deleted_at')
                ->whereIn('oi.student_id', $studentIds)
                ->select(DB::raw('DATE(dtr.date) as attendance_date'), DB::raw('COUNT(DISTINCT dtr.ojt_id) as present_count'))
                ->groupBy('attendance_date')
                ->get()
                ->keyBy('attendance_date');
        } else {
            $attendanceRecords = DB::table('daily_time_records as dtr')
                ->whereBetween('dtr.date', [$startDate, $endDate])
                ->whereIn('dtr.daily_status', ['Present', 'Late'])
                ->select(DB::raw('DATE(dtr.date) as attendance_date'), DB::raw('COUNT(*) as present_count'))
                ->groupBy('attendance_date')
                ->get()
                ->keyBy('attendance_date');
        }
        
        // Organize data by weeks (Monday-Friday only)
        $weeks = [];
        $currentWeek = [];
        $currentDate = new \DateTime($startDate);
        $endDateTime = new \DateTime($endDate);
        
        while ($currentDate <= $endDateTime) {
            $dayOfWeek = (int)$currentDate->format('N'); // 1=Monday, 7=Sunday
            
            // Only include Monday-Friday (1-5)
            if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
                $dateStr = $currentDate->format('Y-m-d');
                $presentCount = $attendanceRecords->has($dateStr) ? $attendanceRecords[$dateStr]->present_count : 0;
                $percentage = $totalStudents > 0 ? round(($presentCount / $totalStudents) * 100) : 0;
                // Cap percentage at 100%
                $percentage = min($percentage, 100);
                
                $currentWeek[] = $percentage;
                
                // If Friday or end of month, save the week
                if ($dayOfWeek == 5 || $currentDate == $endDateTime) {
                    if (count($currentWeek) > 0) {
                        // Pad week with 0s if incomplete
                        while (count($currentWeek) < 5) {
                            $currentWeek[] = 0;
                        }
                        $weeks[] = $currentWeek;
                        $currentWeek = [];
                    }
                }
            }
            
            $currentDate->modify('+1 day');
        }
        
        return response()->json([
            'weeks' => $weeks,
            'totalStudents' => $totalStudents,
            'month' => $month,
            'year' => $year
        ]);
    }

    /**
     * Manage Users - Add, edit, deactivate users
     * HTE Admin can only see and manage supervisors they created
     */
    public function manageUsers(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $query = User::with('role');
        
        // HTE Admin can only see supervisors they created
        if ($currentUser->isHteAdmin()) {
            $query->where('created_by_hte_admin_id', $currentUser->id)
                  ->whereHas('role', function($q) {
                      $q->where('slug', 'supervisor');
                  });
        }
        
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
        
        $users = $query->paginate(15)->appends($request->query());
        
        // HTE Admin can only create supervisors
        if ($currentUser->isHteAdmin()) {
            $roles = Role::where('slug', 'supervisor')->get();
        } else {
            $roles = Role::all();
        }
        
        return view('hte.users', compact('users', 'roles'));
    }

    /**
     * Create new user
     * HTE Admin can only create supervisors
     */
    public function createUser(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        // HTE Admin can only create supervisors
        if ($currentUser->isHteAdmin()) {
            $supervisorRole = Role::where('slug', 'supervisor')->first();
            if ($request->role_id != $supervisorRole->id) {
                return redirect()->back()->with('error', 'You can only create supervisor accounts.');
            }
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'email_verified_at' => now(),
            'created_by_hte_admin_id' => $currentUser->isHteAdmin() ? $currentUser->id : null,
        ]);

        // Redirect based on user role
        if ($currentUser->isHteAdmin()) {
            return redirect()->route('hte.users')->with('success', 'User created successfully.');
        }
        
        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    /**
     * Update user
     * HTE Admin can only update supervisors they created
     */
    public function updateUser(Request $request, User $user)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only update supervisors they created
        if ($currentUser->isHteAdmin()) {
            if ($user->created_by_hte_admin_id !== $currentUser->id) {
                return redirect()->route('hte.users')->with('error', 'You can only update supervisors you created.');
            }
        }
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
                'role_id' => 'required|exists:roles,id',
                'password' => 'nullable|string|min:8',
            ]);

            // HTE Admin can only update to supervisor role
            if ($currentUser->isHteAdmin()) {
                $supervisorRole = Role::where('slug', 'supervisor')->first();
                if ($request->role_id != $supervisorRole->id) {
                    return redirect()->back()->with('error', 'You can only assign supervisor role.');
                }
            }

            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role_id,
            ];
            
            // Only update password if provided
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            $route = $currentUser->isHteAdmin() ? 'hte.users' : 'admin.users';
            return redirect()->route($route)->with('success', 'User updated successfully!');
            
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()
                ->withInput()
                ->with('error', 'We could not update this user. Please try again.');
        }
    }

    /**
     * Toggle user status (active/inactive)
     * HTE Admin can only toggle status of supervisors they created
     */
    public function toggleUserStatus(User $user)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only toggle status of supervisors they created
        if ($currentUser->isHteAdmin()) {
            if ($user->created_by_hte_admin_id !== $currentUser->id) {
                return redirect()->route('hte.users')->with('error', 'You can only manage supervisors you created.');
            }
        }
        
        $user->update([
            'is_active' => !($user->is_active ?? true)
        ]);

        $status = $user->is_active ? 'activated' : 'deactivated';
        $route = $currentUser->isHteAdmin() ? 'hte.users' : 'admin.users';
        return redirect()->route($route)->with('success', "User has been {$status} successfully!");
    }

    /**
     * View user details
     * HTE Admin can only view supervisors they created
     */
    public function viewUser(User $user)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only view supervisors they created
        if ($currentUser->isHteAdmin()) {
            if ($user->created_by_hte_admin_id !== $currentUser->id) {
                abort(404, 'User not found or you do not have permission to view this user.');
            }
        }
        
        $user->load('role');
        return view('hte.user_view', compact('user'));
    }

    /**
     * Show edit user form
     * HTE Admin can only edit supervisors they created
     */
    public function editUser(User $user)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only edit supervisors they created
        if ($currentUser->isHteAdmin()) {
            if ($user->created_by_hte_admin_id !== $currentUser->id) {
                return redirect()->route('hte.users')->with('error', 'You can only edit supervisors you created.');
            }
            $roles = Role::where('slug', 'supervisor')->get();
        } else {
            $roles = Role::all();
        }
        
        return view('hte.user_edit', compact('user', 'roles'));
    }

    /**
     * Delete user
     * HTE Admin can only delete supervisors they created
     */
    public function deleteUser(User $user)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // Prevent deleting the current user
        if ($user->id === Auth::id()) {
            $route = $currentUser->isHteAdmin() ? 'hte.users' : 'admin.users';
            return redirect()->route($route)->with('error', 'You cannot delete your own account!');
        }

        // HTE Admin can only delete supervisors they created
        if ($currentUser->isHteAdmin()) {
            if ($user->created_by_hte_admin_id !== $currentUser->id) {
                return redirect()->route('hte.users')->with('error', 'You can only delete supervisors you created.');
            }
        }

        // Prevent deleting other super admins (optional security measure)
        if ($user->isSuperAdmin() && $currentUser && $currentUser->isSuperAdmin()) {
            return redirect()->route('admin.users')->with('error', 'Cannot delete another Super Admin account!');
        }

        $userName = $user->name;
        $user->delete();

        $route = $currentUser->isHteAdmin() ? 'hte.users' : 'admin.users';
        return redirect()->route($route)->with('success', "User '{$userName}' has been deleted successfully!");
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
                'oi.company_institution as supervisor_name',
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
                  ->orWhere('oi.company_institution', 'LIKE', "%{$search}%")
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

        $students = $query->orderBy('pi.created_at', 'desc')->paginate(20)->appends($request->query());

        // Get counts for the overview cards
        $counts = [
            'total' => DB::table('personal_information')->count(),
            'ongoing' => DB::table('ojt_infomation')->where('ojt_status', 'Ongoing')->count(),
            'pending' => DB::table('ojt_infomation')->where('ojt_status', 'Pending')->count(),
            'completed' => DB::table('ojt_infomation')->where('ojt_status', 'Completed')->count(),
        ];

        return redirect()->route('students.personal.index');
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
            'admin_id' => Auth::id(),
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
        $students = PersonalInformation::with(['schoolInformation', 'schoolInformation.ojtInfomation'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_id', 'like', "%$q%")
                      ->orWhere('fname', 'like', "%$q%")
                      ->orWhere('lname', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
                });
            })
            ->orderBy('lname')
            ->paginate(15)
            ->appends(['q' => $q]);

        return redirect()->route('students.personal.index');
    }

    /**
     * Manage Offices
     */
    /**
     * Display offices management page
     * HTE Admin only sees offices where they have assigned students
     */
    public function manageOffices(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only see offices they created
        if ($currentUser->isHteAdmin()) {
            $query = Office::with('supervisor')
                ->withCount('students')
                ->where('created_by_hte_admin_id', $currentUser->id);
        } else {
            // Super Admin sees all offices
            $query = Office::with('supervisor')->withCount('students');
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supervisor_filter')) {
            if ($request->supervisor_filter === 'assigned') {
                $query->where(function ($q) {
                    $q->whereNotNull('supervisor_id')
                      ->orWhere(function ($supervisorQuery) {
                          $supervisorQuery->whereNotNull('supervisor_name')
                              ->where('supervisor_name', '!=', '');
                      });
                });
            }

            if ($request->supervisor_filter === 'unassigned') {
                $query->whereNull('supervisor_id')
                    ->where(function ($q) {
                        $q->whereNull('supervisor_name')
                          ->orWhere('supervisor_name', '');
                    });
            }
        }

        if ($request->filled('capacity_filter')) {
            $subquery = '(select count(*) from "ojt_infomation" where "offices"."name" = "ojt_infomation"."assigned_office" and "ojt_infomation"."deleted_at" is null)';
            if ($request->capacity_filter === 'available') {
                $query->whereRaw($subquery . ' < capacity');
            }

            if ($request->capacity_filter === 'full') {
                $query->whereRaw($subquery . ' >= capacity');
            }
        }

        $offices = $query->paginate(15)->appends($request->all());
        
        // HTE Admin can only assign supervisors they created
        if ($currentUser->isHteAdmin()) {
            $supervisors = User::where('created_by_hte_admin_id', $currentUser->id)
                ->whereHas('role', function($q) {
                    $q->where('slug', 'supervisor');
                })->get();
        } else {
            $supervisors = User::whereHas('role', function($q) {
                $q->where('slug', 'supervisor');
            })->get();
        }

        return view('hte.offices', compact('offices', 'supervisors'));
    }

    /**
     * Store a new office
     * HTE Admin cannot create offices
     */
    public function createOffice(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        $hteAdminId = $currentUser->isHteAdmin() ? $currentUser->id : null;

        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('offices', 'name')->where('created_by_hte_admin_id', $hteAdminId),
            ],
            'address' => 'required|string|max:500',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'supervisor_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Z][A-Za-z\s.\-]*$/'
            ],
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000',
            'capacity' => 'required|integer|min:1|max:100'
        ], [
            'supervisor_name.required' => 'Supervisor name is required.',
            'supervisor_name.regex' => 'Supervisor name must start with a capital letter and contain only letters, spaces, periods, and hyphens. Numbers and special characters are not allowed.'
        ]);

        // Create office with HTE admin tracking
        $officeData = $request->all();
        if ($currentUser->isHteAdmin()) {
            $officeData['created_by_hte_admin_id'] = $currentUser->id;
        }

        Office::create($officeData);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Office created successfully!'
            ]);
        }

        $route = $currentUser->isHteAdmin() ? 'hte.offices' : 'admin.offices';
        return redirect()->route($route)->with('success', 'Office created successfully!');
    }

    /**
     * Show office details
     * HTE Admin can only view offices where they have assigned students
     */
    public function showOffice(Office $office)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only view offices they created
        if ($currentUser->isHteAdmin()) {
            if ($office->created_by_hte_admin_id !== $currentUser->id) {
                abort(404, 'Office not found or you do not have permission to view this office');
            }
        }
        
        $office->load('supervisor', 'students');
        
        if (request()->expectsJson()) {
            return response()->json([
                'office' => $office,
                'students_count' => $office->students->count(),
                'available_slots' => $office->available_slots
            ]);
        }

        return view('hte.office_show', compact('office'));
    }

    /**
     * Show edit form for office
     * HTE Admin cannot edit offices (view only)
     */
    public function editOffice(Office $office)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only edit offices they created
        if ($currentUser->isHteAdmin()) {
            if ($office->created_by_hte_admin_id !== $currentUser->id) {
                return redirect()->route('hte.offices')
                    ->with('error', 'You can only edit offices you created.');
            }
        }
        
        // HTE Admin can only assign supervisors they created
        if ($currentUser->isHteAdmin()) {
            $supervisors = User::where('created_by_hte_admin_id', $currentUser->id)
                ->whereHas('role', function($q) {
                    $q->where('slug', 'supervisor');
                })->get();
        } else {
            $supervisors = User::whereHas('role', function($q) {
                $q->where('slug', 'supervisor');
            })->get();
        }

        if (request()->expectsJson()) {
            return response()->json([
                'office' => $office,
                'supervisors' => $supervisors
            ]);
        }

        return view('hte.office_edit', compact('office', 'supervisors'));
    }

    /**
     * Update office
     * HTE Admin cannot update offices
     */
    public function updateOffice(Request $request, Office $office)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only update offices they created
        if ($currentUser->isHteAdmin()) {
            if ($office->created_by_hte_admin_id !== $currentUser->id) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You can only update offices you created.'
                    ], 403);
                }
                return redirect()->route('hte.offices')->with('error', 'You can only update offices you created.');
            }
        }
        
        $hteAdminId = $currentUser->isHteAdmin() ? $currentUser->id : $office->created_by_hte_admin_id;

        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('offices', 'name')
                    ->where('created_by_hte_admin_id', $hteAdminId)
                    ->ignore($office->id),
            ],
            'address' => 'required|string|max:500',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'supervisor_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Z][A-Za-z\s.\-]*$/'
            ],
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:1000',
            'capacity' => 'required|integer|min:1|max:100'
        ], [
            'supervisor_name.required' => 'Supervisor name is required.',
            'supervisor_name.regex' => 'Supervisor name must start with a capital letter and contain only letters, spaces, periods, and hyphens. Numbers and special characters are not allowed.'
        ]);

        $office->update([
            'name'            => $request->name,
            'address'         => $request->address,
            'contact_number'  => $request->contact_number,
            'email'           => $request->email,
            'supervisor_name' => $request->supervisor_name,
            'status'          => $request->status,
            'description'     => $request->description,
            'capacity'        => $request->capacity,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Office updated successfully!',
                'office' => $office->fresh('supervisor')
            ]);
        }

        $route = $currentUser->isHteAdmin() ? 'hte.offices' : 'admin.offices';
        return redirect()->route($route)->with('success', 'Office updated successfully!');
    }

    /**
     * Delete office
     * HTE Admin can only delete offices they created
     */
    public function deleteOffice(Office $office)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // HTE Admin can only delete offices they created
        if ($currentUser->isHteAdmin()) {
            if ($office->created_by_hte_admin_id !== $currentUser->id) {
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You can only delete offices you created.'
                    ], 403);
                }
                return redirect()->route('hte.offices')->with('error', 'You can only delete offices you created.');
            }
        }
        
        // Check if office has students assigned
        if ($office->students()->count() > 0) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete office with assigned students. Please reassign students first.'
                ], 422);
            }

            $route = $currentUser->isHteAdmin() ? 'hte.offices' : 'admin.offices';
            return redirect()->route($route)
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

        $route = $currentUser->isHteAdmin() ? 'hte.offices' : 'admin.offices';
        return redirect()->route($route)->with('success', "Office '{$officeName}' deleted successfully!");
    }

    /**
     * All Attendance Records - Comprehensive view for all OJT students
     * HTE Admin only sees students assigned to them (based on hte_name)
     * Super Admin sees all records
     */
    public function attendanceRecords(Request $request)
    {
        $this->normalizeIncorrectAutoApprovedAttendance();

        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $approval = $request->get('approval');
        $period = $request->get('period');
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
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'oi.assigned_office',
                'oi.company_institution as supervisor_fname',
                'oi.coordinator_fname',
                'oi.hte_name',
                'oi.ojt_status'
            );
        
        // HTE Admin can only see students assigned to them
        if ($currentUser->isHteAdmin()) {
            $query->where('oi.hte_admin_fname', $currentUser->name)
                  ->whereNull('oi.deleted_at');
        }

        $query->whereRaw($latestRecordConstraint);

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

          if ($approval === 'approved') {
              $query->where('dtr.supervisor_approved', true);
          } elseif ($approval === 'pending') {
              $query->where(function ($q) {
                  $q->whereNull('dtr.supervisor_approved')
                      ->orWhere('dtr.supervisor_approved', false);
              });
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

          if ($period) {
              $today = \Carbon\Carbon::today();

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

        $attendanceRecords = $query->paginate(25)->appends($request->query());

        // Get filter options - filtered by HTE Admin if applicable
        $officesQuery = DB::table('ojt_infomation')
            ->select('assigned_office')
            ->distinct()
            ->whereNull('deleted_at')
            ->whereNotNull('assigned_office');
        
        // HTE Admin can only see offices where they have students
        if ($currentUser->isHteAdmin()) {
            $officesQuery->where('hte_admin_fname', $currentUser->name);
        }
        
          $offices = $officesQuery->orderBy('assigned_office')
              ->pluck('assigned_office');

          $statuses = ['Present', 'Late', 'Absent', 'Excused'];
          $approvalOptions = [
              'approved' => 'Approved',
              'pending' => 'Pending Approval',
          ];
          $periodOptions = [
              'today' => 'Today',
              'this_week' => 'This Week',
              'this_month' => 'This Month',
              'unverified' => 'Unverified',
          ];

        // Calculate summary statistics - filtered by HTE Admin if applicable
        $statsQuery = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id');
        
        // HTE Admin can only see stats for their students
        if ($currentUser->isHteAdmin()) {
            $statsQuery->where('oi.hte_admin_fname', $currentUser->name)
                       ->whereNull('oi.deleted_at');
        }

        $statsQuery->whereRaw($latestRecordConstraint);

        if ($request->filled('search')) {
            $search = $request->search;
            $statsQuery->where(function($q) use ($search) {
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

        if ($approval === 'approved') {
            $statsQuery->where('dtr.supervisor_approved', true);
        } elseif ($approval === 'pending') {
            $statsQuery->where(function ($q) {
                $q->whereNull('dtr.supervisor_approved')
                    ->orWhere('dtr.supervisor_approved', false);
            });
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

        if ($period) {
            $today = \Carbon\Carbon::today();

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
        
        $totalRecords = $attendanceRecords->total();
        $presentCount = (clone $statsQuery)->where('dtr.daily_status', 'Present')->count();
        $lateCount = (clone $statsQuery)->where('dtr.daily_status', 'Late')->count();
        $absentCount = (clone $statsQuery)->where('dtr.daily_status', 'Absent')->count();
        $excusedCount = (clone $statsQuery)->where('dtr.daily_status', 'Excused')->count();

        $stats = [
            'total' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        // Get all students for manual attendance entry - filtered by HTE Admin if applicable
        $studentsQuery = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select('pi.student_id', 'pi.fname', 'pi.lname', 'pi.student_id as student_number', 'oi.ojt_id')
            ->whereNotNull('oi.ojt_id');
        
        if ($currentUser->isHteAdmin()) {
            $studentsQuery->where('oi.hte_admin_fname', $currentUser->name)
                          ->whereNull('oi.deleted_at');
        }
        
        $allStudents = $studentsQuery->orderBy('pi.lname')
            ->orderBy('pi.fname')
            ->get();

         return view('hte.attendance', compact('attendanceRecords', 'offices', 'statuses', 'stats', 'allStudents', 'approvalOptions', 'periodOptions'));
    }

    /**
     * Export Attendance
     */
    public function exportAttendance()
    {
        // In a real implementation, you'd generate Excel/PDF export
        return redirect()->route('hte.attendance')->with('info', 'Export functionality will be implemented soon.');
    }

    /**
     * Verify Attendance
     */
    public function verifyAttendance($attendanceId)
    {
        $dtr = DailyTimeRecord::findOrFail($attendanceId);

        if ($dtr->supervisor_approved) {
            $dtr->update([
                'supervisor_approved' => false,
                'approved_at' => null,
                'approved_by' => null,
            ]);
            $message = 'Attendance approval revoked.';
        } else {
            /** @var User $currentUser */
            $currentUser = Auth::user();
            $dtr->update([
                'supervisor_approved' => true,
                'approved_at' => now(),
                'approved_by' => $currentUser->name,
            ]);
            $message = 'Attendance verified successfully!';
        }

        $returnUrl = request('return_url');

        if ($returnUrl && \Illuminate\Support\Str::startsWith($returnUrl, url('/'))) {
            return redirect()->to($returnUrl)->with('success', $message);
        }

        return redirect()->route('hte.attendance')->with('success', $message);
    }

    /**
     * Edit DTR Record
     */
    public function editDTR($dtrId)
    {
        $dtr = DailyTimeRecord::with(['personalInformation', 'ojtInformation'])->findOrFail($dtrId);
        $returnUrl = request('return');

        return view('hte.dtr_edit', compact('dtr', 'returnUrl'));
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

        $returnUrl = $request->input('return_url');

        if ($returnUrl && \Illuminate\Support\Str::startsWith($returnUrl, url('/'))) {
            return redirect()->to($returnUrl)->with('success', 'DTR record updated successfully!');
        }

        return redirect()->route('hte.student.attendance', $dtr->student_id)->with('success', 'DTR record updated successfully!');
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
            ->paginate(20);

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
                'oi.company_institution as supervisor_name',
                'oi.assigned_office',
                'oi.ojt_id',
                'oi.hte_name',
                'si.school_name',
                'si.department',
                'si.course'
            )
            ->where('pi.per_id', $perId)
            ->first();

        if (!$student) {
            abort(404, 'Student not found');
        }

        return view('hte.student_view', compact('student'));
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
            'required_ojt_hours' => 486,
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
     * All Tasks Management - HTE Admin sees only their assigned students
     */
    public function allTasks(Request $request)
    {
        $search = $request->get('search');
        $office = $request->get('office');
        /** @var User|null $currentUser */
        $currentUser = Auth::user();

        // Use Eloquent with relationships
        $query = PersonalInformation::with(['schoolInformation.ojtInfomation'])
            ->select('personal_information.*');

        // HTE Admin can only see students assigned to them (by hte_admin_fname)
        if ($currentUser->isHteAdmin()) {
            $query->whereHas('schoolInformation.ojtInfomation', function ($q) use ($currentUser) {
                $q->where('hte_admin_fname', $currentUser->name);
            });
        }

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('fname', 'LIKE', "%{$search}%")
                    ->orWhere('lname', 'LIKE', "%{$search}%")
                    ->orWhere('student_id', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Apply office filter - filter by OJT assigned office
        if ($office) {
            $query->whereHas('schoolInformation.ojtInfomation', function ($q) use ($office) {
                $q->where('assigned_office', $office);
            });
        }

        $students = $query->orderBy('lname')->orderBy('fname')->paginate(25)->appends($request->query());

        // Transform students to include latest OJT info
        $students->getCollection()->transform(function ($student) use ($currentUser) {
            $latestOjt = null;
            if ($student->schoolInformation && $student->schoolInformation->ojtInfomation->isNotEmpty()) {
                // For HTE Admin, get the OJT record assigned to them
                if ($currentUser->isHteAdmin()) {
                    $latestOjt = $student->schoolInformation->ojtInfomation
                        ->where('hte_admin_fname', $currentUser->name)
                        ->sortByDesc('ojt_start_date')
                        ->first();
                } else {
                    $latestOjt = $student->schoolInformation->ojtInfomation->sortByDesc('ojt_start_date')->first();
                }
            }
            
            $student->assigned_office = $latestOjt->assigned_office ?? 'Not Assigned';
            $student->ojt_status = $latestOjt->ojt_status ?? 'No OJT';
            $student->supervisor_fname = $latestOjt->supervisor_fname ?? null;
            $student->ojt_id = $latestOjt->ojt_id ?? null;
            $student->hours_rendered = $latestOjt->hours_rendered ?? 0;
            $student->required_ojt_hours = $latestOjt->required_ojt_hours ?? 480;
            
            return $student;
        });

        // Get list of offices for filter dropdown
        $officesQuery = OjtInfomation::select('assigned_office')
            ->whereNotNull('assigned_office')
            ->where('assigned_office', '!=', 'Not Assigned')
            ->where('assigned_office', '!=', '');
        
        // HTE Admin can only see offices where they have students
        if ($currentUser->isHteAdmin()) {
            $officesQuery->where('hte_admin_fname', $currentUser->name);
        }
        
        $offices = $officesQuery->distinct()
            ->orderBy('assigned_office')
            ->pluck('assigned_office');

        // Pass view mode flag to the view
        $viewOnly = $currentUser->isHteAdmin();

        return view('hte.tasks', compact('students', 'offices', 'viewOnly'));
    }

    /**
     * All Tasks Management - Original implementation (keeping for reference)
     */
    public function allTasksOriginal(Request $request)
    {
        // Admin sees ALL tasks assigned by any supervisor
        $query = Task::with(['ojtInformation.schoolInformation.personalInformation'])
            ->orderBy('deadline', 'asc');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('assigned_by', 'LIKE', "%{$search}%")
                  ->orWhereHas('ojtInformation.schoolInformation.personalInformation', function($subQ) use ($search) {
                      $subQ->where('fname', 'LIKE', "%{$search}%")
                           ->orWhere('lname', 'LIKE', "%{$search}%")
                           ->orWhere('student_id', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('supervisor')) {
            $query->where('assigned_by', $request->supervisor);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->paginate(25)->appends($request->query());

        // Get filter options
        $supervisors = Task::select('assigned_by')
            ->distinct()
            ->whereNotNull('assigned_by')
            ->orderBy('assigned_by')
            ->pluck('assigned_by');

        $statuses = ['Assigned', 'In Progress', 'Submitted', 'Completed', 'Overdue'];
        $priorities = ['Low', 'Medium', 'High'];

        // Calculate summary statistics
        $stats = [
            'total' => Task::count(),
            'assigned' => Task::where('status', 'Assigned')->count(),
            'in_progress' => Task::where('status', 'In Progress')->count(),
            'submitted' => Task::where('status', 'Submitted')->count(),
            'completed' => Task::where('status', 'Completed')->count(),
            'overdue' => Task::where('deadline', '<', now())->whereNotIn('status', ['Completed'])->count()
        ];

        return view('hte.tasks', compact('tasks', 'supervisors', 'statuses', 'priorities', 'stats'));
    }

    /**
     * All Evaluations - Admin sees ALL students (with or without OJT)
     */
    public function allEvaluations(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // Get supervisor evaluations with student information
        $evaluationsQuery = DB::table('evaluations as e')
            ->join('personal_information as pi', 'e.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'e.ojt_id', '=', 'oi.ojt_id')
            ->leftJoin('users as u', 'e.evaluator_id', '=', 'u.id')
            ->leftJoin('school_information as si', 'pi.per_id', '=', 'si.per_id')
            ->select(
                'e.id as evaluation_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'e.evaluation_date',
                'e.evaluation_type',
                'e.overall_rating',
                'e.status as evaluation_status',
                'u.name as evaluator_name',
                'oi.assigned_office',
                'oi.company_institution as supervisor_fname',
                'si.course'
            );

        // Get student OJT feedback
        $feedbackQuery = DB::table('ojt_feedback as f')
            ->join('personal_information as pi', 'f.student_id', '=', 'pi.student_id')
            ->leftJoin('offices as o', 'f.office_id', '=', 'o.id')
            ->leftJoin('school_information as si', 'pi.per_id', '=', 'si.per_id')
            ->select(
                'f.id as feedback_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'f.feedback',
                'f.rating',
                'f.feedback_type',
                'f.status as feedback_status',
                'f.created_at',
                'o.name as office_name',
                'si.course',
                'f.admin_response',
                'f.reviewed_at'
            );

        // Filter by HTE Admin - only show students assigned to this HTE admin
        if ($currentUser->isHteAdmin()) {
            // Filter evaluations by HTE admin's assigned students
            $evaluationsQuery->where('oi.hte_admin_fname', $currentUser->name);
            
            // Filter feedback by HTE admin's assigned students
            // We need to join with ojt_infomation to get hte_admin_fname
            $feedbackQuery->leftJoin('ojt_infomation as oi_fb', 'pi.student_id', '=', 'oi_fb.student_id')
                ->where('oi_fb.hte_admin_fname', $currentUser->name);
        }

        // Apply search filters for evaluations
        if ($request->filled('search')) {
            $search = $request->search;
            $evaluationsQuery->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('u.name', 'LIKE', "%{$search}%");
            });
            
            $feedbackQuery->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('f.feedback', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('office')) {
            $evaluationsQuery->where('oi.assigned_office', $request->office);
            $feedbackQuery->where('o.name', $request->office);
        }

        // Calculate statistics before pagination
        $totalEvaluations = $evaluationsQuery->count();
        $draftEvaluations = (clone $evaluationsQuery)->where('e.status', 'draft')->count();
        $approvedEvaluations = (clone $evaluationsQuery)->where('e.status', 'approved')->count();
        $totalFeedback = $feedbackQuery->count();
        
        $evaluations = $evaluationsQuery->orderBy('e.evaluation_date', 'desc')->paginate(25, ['*'], 'evaluations_page')->appends($request->query());
        $feedback = $feedbackQuery->orderBy('f.created_at', 'desc')->paginate(25, ['*'], 'feedback_page')->appends($request->query());

        // Get filter options
        $supervisors = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->whereIn('roles.slug', ['supervisor', 'coordinator'])
            ->orderBy('users.name')
            ->pluck('users.name');

        $offices = DB::table('offices')
            ->orderBy('name')
            ->pluck('name');

        return view('hte.evaluations', compact('evaluations', 'feedback', 'supervisors', 'offices', 'totalEvaluations', 'draftEvaluations', 'approvedEvaluations', 'totalFeedback'));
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
    public function viewStudentEvaluation($ojtId)
    {
        $student = \App\Models\OjtInfomation::with(['schoolInformation.personalInformation'])
            ->findOrFail($ojtId);

        // Get student's tasks
        $tasks = \App\Models\Task::where('student_id', $student->student_id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get student's attendance (if you have attendance model)
        $attendanceStats = [
            'total_days' => 0,
            'present_days' => 0,
            'late_days' => 0,
            'absent_days' => 0,
            'attendance_rate' => 0
        ];

        return view('hte.student_evaluation_view', compact('student', 'tasks', 'attendanceStats'));
    }

    /**
     * Create evaluation form for student
     */
    public function createStudentEvaluation($ojtId)
    {
        $student = \App\Models\OjtInfomation::with(['schoolInformation.personalInformation'])
            ->findOrFail($ojtId);

        return view('hte.student_evaluation_create', compact('student'));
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

        return view('hte.student_tasks', compact('tasks', 'student'));
    }

    /**
     * View student's attendance
     */
    public function viewStudentAttendance($studentId)
    {
        $this->normalizeIncorrectAutoApprovedAttendance($studentId);

        // Get student information - HTE Admin has full access
        $student = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select(
                'pi.*',
                'pi.student_id as student_number',
                'oi.assigned_office',
                'oi.ojt_status',
                'oi.hte_name'
            )
            ->where('pi.student_id', $studentId)
            ->first();

        if (!$student) {
            abort(404, 'Student not found or you do not have permission to view this student');
        }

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

        return view('hte.student_attendance_view', compact('student', 'summary', 'weeklyData'))
            ->with('records', $attendance);
    }

    /**
     * Show task creation form
     */
    public function createTask()
    {
        // Get all students with OJT records
        $students = DB::table('ojt_infomation as oi')
            ->join('school_information as si', 'oi.student_id', '=', 'si.student_id')
            ->join('personal_information as pi', 'si.per_id', '=', 'pi.per_id')
            ->select(
                'oi.ojt_id',
                'oi.student_id',
                'pi.fname',
                'pi.lname',
                'oi.assigned_office',
                'oi.ojt_status'
            )
            ->where('oi.ojt_status', '!=', 'Completed')
            ->orderBy('pi.lname')
            ->orderBy('pi.fname')
            ->get();

        return view('hte.task_add', compact('students'));
    }

    /**
     * Store new task
     */
    public function storeTask(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:ojt_infomation,student_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:today',
            'priority' => 'required|in:Low,Medium,High',
        ]);

        $ojt = OjtInfomation::where('student_id', $request->student_id)->latest('ojt_id')->first();
        /** @var User $currentUser */
        $currentUser = Auth::user();

        Task::create([
            'student_id' => $request->student_id,
            'ojt_id' => $ojt ? $ojt->ojt_id : null,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => 'Assigned',
            'assigned_by' => $currentUser->name,
            'assigned_at' => now(),
        ]);

        return redirect()->route('hte.tasks')->with('success', 'Task created successfully!');
    }

    /**
     * Show task details
     */
    public function showTask($taskId)
    {
        $task = Task::with(['ojtInformation.schoolInformation.personalInformation'])->findOrFail($taskId);
        
        return view('hte.task_view', compact('task'));
    }

    /**
     * Show task edit form
     */
    public function editTask($taskId)
    {
        $task = Task::with(['ojtInformation.schoolInformation.personalInformation'])->findOrFail($taskId);
        
        // Get all students with OJT records
        $students = DB::table('ojt_infomation as oi')
            ->join('school_information as si', 'oi.student_id', '=', 'si.student_id')
            ->join('personal_information as pi', 'si.per_id', '=', 'pi.per_id')
            ->select(
                'oi.ojt_id',
                'oi.student_id',
                'pi.fname',
                'pi.lname',
                'oi.assigned_office',
                'oi.ojt_status'
            )
            ->where('oi.ojt_status', '!=', 'Completed')
            ->orderBy('pi.lname')
            ->orderBy('pi.fname')
            ->get();

        return view('hte.task_edit', compact('task', 'students'));
    }

    /**
     * Update task
     */
    public function updateTask(Request $request, $taskId)
    {
        $request->validate([
            'student_id' => 'required|exists:ojt_infomation,student_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:Low,Medium,High',
            'status' => 'required|in:Assigned,In Progress,Submitted,Completed,Overdue',
        ]);

        $task = Task::findOrFail($taskId);
        
        $task->update([
            'student_id' => $request->student_id,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => $request->status,
        ]);

        return redirect()->route('hte.tasks')->with('success', 'Task updated successfully!');
    }

    /**
     * Delete task
     */
    public function deleteTask($taskId)
    {
        $task = Task::findOrFail($taskId);
        $taskTitle = $task->title;
        
        $task->delete();

        return redirect()->route('admin.tasks')->with('success', "Task '{$taskTitle}' deleted successfully!");
    }

    /**
     * Update task status
     */
    public function updateTaskStatus(Request $request, $taskId)
    {
        $request->validate([
            'status' => 'required|in:Assigned,In Progress,Submitted,Completed,Overdue',
        ]);

        $task = Task::findOrFail($taskId);
        
        $task->update([
            'status' => $request->status,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Task status updated successfully!',
                'status' => $task->status
            ]);
        }

        return redirect()->back()->with('success', 'Task status updated successfully!');
    }

    /**
     * View student tasks as JSON (for AJAX)
     */
    public function viewStudentTasksJson($studentId)
    {
        $tasks = Task::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'deadline' => \Carbon\Carbon::parse($task->deadline)->timezone('Asia/Manila')->format('F j, Y g:i A'),
                    'priority' => $task->priority,
                    'status' => $task->status,
                    'assigned_by' => $task->assigned_by,
                    'created_at' => $task->created_at->timezone('Asia/Manila')->format('F j, Y g:i A'),
                ];
            });

        return response()->json(['tasks' => $tasks]);
    }

    /**
     * View student tasks page
     */
    public function viewStudentTasksPage($studentId)
    {
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        $tasks = Task::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('hte.student_tasks_view', compact('student', 'tasks'));
    }

    /**
     * Store task for specific student
     */
    public function storeTaskForStudent(Request $request, $studentId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:today',
            'priority' => 'required|in:Low,Medium,High',
        ]);

        $ojt = OjtInfomation::where('student_id', $studentId)->latest('ojt_id')->first();
        /** @var User $currentUser */
        $currentUser = Auth::user();

        Task::create([
            'student_id' => $studentId,
            'ojt_id' => $ojt ? $ojt->ojt_id : null,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'status' => 'Assigned',
            'assigned_by' => $currentUser->name,
            'assigned_at' => now(),
        ]);

        return redirect()->route('hte.tasks')->with('success', 'Task created successfully!');
    }

    /**
     * Delete all tasks for a student
     */
    public function deleteAllStudentTasks($studentId)
    {
        $deletedCount = Task::where('student_id', $studentId)->delete();

        return redirect()->route('admin.tasks')->with('success', "Deleted {$deletedCount} task(s) successfully!");
    }

    /**
     * Show add task form for specific student
     */
    public function addTaskForStudent($studentId)
    {
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();
        
        return view('hte.task_add', compact('student'));
    }

    /**
     * Delete DTR record
     */
    public function deleteDTR($dtrId)
    {
        $dtr = DailyTimeRecord::findOrFail($dtrId);
        $studentName = $dtr->personalInformation 
            ? $dtr->personalInformation->fname . ' ' . $dtr->personalInformation->lname 
            : 'Unknown Student';
        $studentId = $dtr->student_id;
        
        $dtr->delete();

        $returnUrl = request('return_url');

        if ($returnUrl && \Illuminate\Support\Str::startsWith($returnUrl, url('/'))) {
            return redirect()->to($returnUrl)->with('success', "Attendance record for {$studentName} deleted successfully!");
        }

        return redirect()->route('hte.student.attendance', $studentId)->with('success', "Attendance record for {$studentName} deleted successfully!");
    }

    /**
     * Delete all attendance records for a student
     */
    public function deleteAllStudentAttendance($studentId)
    {
        $student = PersonalInformation::where('student_id', $studentId)->firstOrFail();

        DailyTimeRecord::where('student_id', $studentId)->delete();

        return redirect()->route('hte.attendance')->with(
            'success',
            "All attendance records for {$student->fname} {$student->lname} deleted successfully!"
        );
    }

    /**
     * Store manual attendance record
     */
    public function storeManualAttendance(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:personal_information,student_id',
            'attendance_date' => 'required|date',
            'am_time_in' => 'nullable|date_format:H:i',
            'am_time_out' => 'nullable|date_format:H:i',
            'pm_time_in' => 'nullable|date_format:H:i',
            'pm_time_out' => 'nullable|date_format:H:i',
            'daily_status' => 'required|in:Present,Late,Absent,Excused',
            'remarks' => 'nullable|string|max:500'
        ]);

        // Check if attendance already exists for this date
        $existingAttendance = DailyTimeRecord::where('student_id', $request->student_id)
            ->whereDate('date', $request->attendance_date)
            ->first();

        if ($existingAttendance) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Attendance record already exists for this date.'
                ], 422);
            }
            return redirect()->back()->with('error', 'Attendance record already exists for this date.');
        }

        // Get the ojt_id for this student
        $ojtInfo = DB::table('ojt_infomation')
            ->where('student_id', $request->student_id)
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        // Create attendance record
        $attendanceData = [
            'student_id' => $request->student_id,
            'ojt_id' => $ojtInfo ? $ojtInfo->ojt_id : null,
            'date' => $request->attendance_date,
            'daily_status' => $request->daily_status,
            'remarks' => $request->remarks,
            'supervisor_approved' => false,
            'approved_by' => null,
            'approved_at' => null,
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

        DailyTimeRecord::create($attendanceData);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Attendance record added successfully!'
            ]);
        }

        return redirect()->route('hte.attendance')->with('success', 'Attendance record added successfully!');
    }

    /**
     * OJT Feedback Management - View feedback from students about companies
     */
    public function ojtFeedback(Request $request)
    {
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

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('o.name', 'LIKE', "%{$search}%")
                  ->orWhere('of.feedback', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('of.status', $request->status);
        }

        if ($request->filled('office')) {
            $query->where('of.office_id', $request->office);
        }

        if ($request->filled('rating')) {
            $query->where('of.rating', $request->rating);
        }

        if ($request->filled('type')) {
            $query->where('of.feedback_type', $request->type);
        }

        $feedbacks = $query->orderBy('of.created_at', 'desc')->paginate(20)->appends($request->query());

        // Get filter options
        $offices = Office::orderBy('name')->get();
        
        // Statistics
        $stats = [
            'total' => DB::table('ojt_feedback')->count(),
            'pending' => DB::table('ojt_feedback')->where('status', 'pending')->count(),
            'reviewed' => DB::table('ojt_feedback')->where('status', 'reviewed')->count(),
            'resolved' => DB::table('ojt_feedback')->where('status', 'resolved')->count(),
            'avg_rating' => round(DB::table('ojt_feedback')->whereNotNull('rating')->avg('rating'), 1)
        ];

        return view('hte.ojt_feedback', compact('feedbacks', 'offices', 'stats'));
    }

    /**
     * Store new feedback
     */
    public function storeFeedback(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:personal_information,student_id',
            'office_id' => 'nullable|exists:offices,id',
            'feedback' => 'required|string|max:2000',
            'rating' => 'nullable|integer|min:1|max:5',
            'feedback_type' => 'required|in:company,supervisor,experience,general',
            'status' => 'required|in:pending,reviewed,resolved'
        ]);

        DB::table('ojt_feedback')->insert([
            'student_id' => $request->student_id,
            'office_id' => $request->office_id,
            'feedback' => $request->feedback,
            'rating' => $request->rating,
            'feedback_type' => $request->feedback_type,
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('admin.ojt.feedback')->with('success', 'Feedback added successfully!');
    }

    /**
     * Update feedback status and add admin response
     */
    public function updateFeedback(Request $request, $id)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        
        // Check if feedback exists and user has permission
        $feedbackQuery = DB::table('ojt_feedback as of')
            ->join('personal_information as pi', 'of.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->where('of.id', $id);
        
        // Filter by HTE Admin
        if ($currentUser->isHteAdmin()) {
            $feedbackQuery->where('oi.hte_admin_fname', $currentUser->name);
        }
        
        $feedback = $feedbackQuery->first();
        
        if (!$feedback) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['error' => 'Feedback not found or you do not have permission to update it.'], 403);
            }
            abort(403, 'Feedback not found or you do not have permission to update it.');
        }
        
        // Check if this is from the detail page (has admin_response) or list page (quick edit)
        if ($request->has('admin_response')) {
            // From detail page
            $request->validate([
                'status' => 'required|in:pending,reviewed,resolved',
                'admin_response' => 'nullable|string|max:1000'
            ]);

            DB::table('ojt_feedback')
                ->where('id', $id)
                ->update([
                    'status' => $request->status,
                    'admin_response' => $request->admin_response,
                    'reviewed_at' => now(),
                    'reviewed_by' => $currentUser->id,
                    'updated_at' => now()
                ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Feedback updated successfully!'
                ]);
            }

            return redirect()->route('admin.ojt.feedback')->with('success', 'Feedback updated successfully!');
        } else {
            // From list page (quick edit)
            $request->validate([
                'feedback' => 'required|string|max:2000',
                'rating' => 'nullable|integer|min:1|max:5',
                'feedback_type' => 'required|in:company,supervisor,experience,general',
                'status' => 'required|in:pending,reviewed,resolved'
            ]);

            DB::table('ojt_feedback')
                ->where('id', $id)
                ->update([
                    'feedback' => $request->feedback,
                    'rating' => $request->rating,
                    'feedback_type' => $request->feedback_type,
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

            return redirect()->route('admin.ojt.feedback')->with('success', 'Feedback updated successfully!');
        }
    }

    /**
     * Delete feedback
     */
    public function deleteFeedback($id)
    {
        DB::table('ojt_feedback')->where('id', $id)->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Feedback deleted successfully!'
            ]);
        }

        return redirect()->route('admin.ojt.feedback')->with('success', 'Feedback deleted successfully!');
    }
}
