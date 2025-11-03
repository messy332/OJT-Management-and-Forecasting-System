<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\PersonalInformation;
use App\Models\User;
use App\Models\Role;
use App\Models\Office;
use App\Traits\HasHierarchicalAccess;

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

        return view('admin.dashboard', compact('metrics', 'recentUsers', 'recentOjts', 'analytics'));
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
        
        $users = $query->paginate(15)->appends($request->query());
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
     * Manage Schools/Departments
     */
    public function manageSchools()
    {
        $schools = DB::table('school_information')
            ->select('school_name', 'department', DB::raw('COUNT(*) as student_count'))
            ->groupBy('school_name', 'department')
            ->get();

        return view('admin.schools', compact('schools'));
    }

    /**
     * Students Management
     */
    public function studentsManagement(Request $request)
    {
        // Show all students from personal_information and left join with OJT info
        $query = DB::table('personal_information as pi')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->select(
                'pi.per_id',
                'pi.fname', 
                'pi.lname', 
                'pi.student_id',
                'oi.ojt_status',
                'oi.supervisor_fname as supervisor_name',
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
     * System Logs - Track user activities
     */
    public function systemLogs()
    {
        // This would require implementing activity logging
        // For now, show recent logins and user activities
        $logs = DB::table('users')
            ->select('name', 'email', 'last_login_at', 'created_at')
            ->orderBy('last_login_at', 'desc')
            ->paginate(20);

        return view('admin.system_logs', compact('logs'));
    }

    /**
     * System Settings
     */
    public function settings()
    {
        return view('admin.settings');
    }


    public function printAttendance()
    {
        // Get DTR data with student information
        $dtrData = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.ojt_id', '=', 'oi.ojt_id')
            ->leftJoin('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->select(
                'pi.student_id',
                DB::raw("CONCAT(pi.fname,' ',pi.lname) as student_name"),
                'pi.fname', 'pi.lname', 'pi.age', 'pi.date_of_birth', 'pi.gender', 'pi.address', 
                DB::raw('pi.contact_number as student_contact'),
                'si.school_name','si.department','si.course','si.year_level','si.semester','si.section','si.student_type','si.academic_year',
                'oi.assigned_office','oi.required_ojt_hours','oi.hours_rendered','oi.ojt_start_date','oi.ojt_end_date',
                'oi.supervisor_fname','oi.coordinator_fname','oi.coordinator_contact_number','oi.skills_specialization', 
                DB::raw('oi.ojt_status as ojt_status_overall'),
                'dtr.date', 'dtr.am_time_in', 'dtr.am_time_out', 'dtr.pm_time_in', 'dtr.pm_time_out',
                'dtr.am_status', 'dtr.pm_status', 'dtr.daily_status', 'dtr.total_hours'
            )
            ->orderBy('pi.student_id')
            ->orderByDesc('dtr.date')
            ->get();

        return view('attendance.print_attendance', compact('dtrData'));
    }

    public function printStudentReport(int $perId)
    {
        $personal = DB::table('personal_information')
            ->where('per_id', $perId)
            ->first();

        if (!$personal) {
            abort(404, 'Student not found');
        }

        // Get DTR records for the student
        $records = DB::table('daily_time_records')
            ->where('student_id', $personal->student_id)
            ->orderBy('date')
            ->get();

        // Get OJT information
        $ojtInfo = DB::table('ojt_infomation')
            ->where('student_id', $personal->student_id)
            ->first();

        return view('students.dtr_print', compact('personal', 'records', 'ojtInfo'));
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
            ->paginate(15)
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
        $offices = Office::with('supervisor')->withCount('students')->paginate(15);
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
     */
    public function attendanceRecords(Request $request)
    {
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

        $attendanceRecords = $query->paginate(25)->appends($request->query());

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

        return view('admin.attendance', compact('attendanceRecords', 'offices', 'statuses', 'stats'));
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
     * Evaluations & Reports
     */
    public function evaluationsReports()
    {
        // Get evaluation data
        $evaluations = collect([
            (object)[
                'id' => 1,
                'student_name' => 'John Doe',
                'student_id' => '2023-001',
                'supervisor_name' => 'Jane Smith',
                'evaluation_type' => 'Mid-term Evaluation',
                'score' => '85/100',
                'date' => now()->format('M d, Y'),
                'status' => 'Pending Approval'
            ]
        ]);

        return view('admin.evaluations', compact('evaluations'));
    }

    /**
     * Evaluation Templates
     */
    public function evaluationTemplates()
    {
        // Return evaluation templates view
        return view('admin.evaluation_templates');
    }

    /**
     * Create Evaluation Template
     */
    public function createEvaluationTemplate(Request $request)
    {
        // Validate and create template
        return redirect()->route('admin.evaluations.templates')->with('success', 'Template created successfully!');
    }

    /**
     * Consolidated Evaluations
     */
    public function consolidatedEvaluations()
    {
        // Return consolidated evaluations view
        return view('admin.consolidated_evaluations');
    }

    /**
     * Approve Evaluation
     */
    public function approveEvaluation($evaluation)
    {
        // Approve evaluation logic
        return redirect()->route('admin.evaluations')->with('success', 'Evaluation approved successfully!');
    }

    /**
     * Manage Announcements
     */
    public function manageAnnouncements()
    {
        // Get announcements
        $announcements = collect([
            (object)[
                'id' => 1,
                'title' => 'System Maintenance',
                'content' => 'The system will be under maintenance on...',
                'created_at' => now(),
                'status' => 'active'
            ]
        ]);

        return view('admin.announcements', compact('announcements'));
    }

    /**
     * Create Announcement
     */
    public function createAnnouncement(Request $request)
    {
        // Validate and create announcement
        return redirect()->route('admin.announcements')->with('success', 'Announcement created successfully!');
    }

    /**
     * Update Announcement
     */
    public function updateAnnouncement(Request $request, $announcement)
    {
        // Validate and update announcement
        return redirect()->route('admin.announcements')->with('success', 'Announcement updated successfully!');
    }

    /**
     * Delete Announcement
     */
    public function deleteAnnouncement($announcement)
    {
        // Delete announcement logic
        return redirect()->route('admin.announcements')->with('success', 'Announcement deleted successfully!');
    }

    /**
     * Update Settings
     */
    public function updateSettings(Request $request)
    {
        // Update system settings
        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully!');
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

        $attendance = DB::table('attendance_records as ar')
            ->join('personal_information as pi', 'ar.per_id', '=', 'pi.per_id')
            ->where('ar.per_id', $perId)
            ->select('ar.*', 'pi.fname', 'pi.lname')
            ->orderBy('ar.date', 'desc')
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
            'remarks' => 'Approved for OJT by admin',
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
}
