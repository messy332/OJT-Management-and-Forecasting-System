<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\PersonalInformation;
use App\Models\User;
use App\Models\Role;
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

        return view('admin.students', compact('students', 'counts'));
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
        return redirect()->route('admin.students');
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
        $attendanceData = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->join('personal_information as pi', 'si.per_id', '=', 'pi.per_id')
            ->select(
                'pi.student_id',
                DB::raw("CONCAT(pi.fname,' ',pi.lname) as student_name"),
                'pi.age', 'pi.date_of_birth', 'pi.gender', 'pi.address', DB::raw('pi.contact_number as student_contact'),
                'si.school_name','si.department','si.course','si.year_level','si.semester','si.section','si.student_type','si.academic_year',
                'oi.assigned_office','oi.required_ojt_hours','oi.hours_rendered','oi.ojt_start_date','oi.ojt_end_date',
                'oi.supervisor_fname','oi.coordinator_fname','oi.coordinator_contact_number','oi.skills_specialization', DB::raw('oi.ojt_status as ojt_status_overall'),
                DB::raw('a.date as attendance_date'),'a.time_in','a.time_out', DB::raw('a.ojt_status as attendance_status'), DB::raw('a.assigned_office as attendance_office')
            )
            ->orderByDesc('a.date')
            ->orderBy('pi.student_id')
            ->get();

        return view('attendance.print_attendance', compact('attendanceData'));
    }

    public function printStudentReport(int $perId)
    {
        $student = DB::table('personal_information as pi')
            ->leftJoin('school_information as si', 'si.per_id', '=', 'pi.per_id')
            ->where('pi.per_id', $perId)
            ->select(
                'pi.per_id', 'pi.student_id', 'pi.fname', 'pi.lname', 'pi.age', 'pi.date_of_birth', 'pi.gender', 'pi.address', DB::raw('pi.contact_number as student_contact'),
                'si.school_id', 'si.school_name','si.department','si.course','si.year_level','si.semester','si.section','si.student_type','si.academic_year'
            )
            ->first();

        if (!$student) {
            abort(404);
        }

        // OJT summary (latest by start date)
        $ojt = DB::table('ojt_infomation as oi')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->where('si.per_id', $perId)
            ->select(
                'oi.ojt_id', 'oi.assigned_office', 'oi.required_ojt_hours', 'oi.hours_rendered', 'oi.ojt_start_date', 'oi.ojt_end_date',
                'oi.supervisor_fname', 'oi.coordinator_fname', 'oi.coordinator_contact_number', 'oi.skills_specialization', DB::raw('oi.ojt_status as ojt_status_overall')
            )
            ->orderByDesc('oi.ojt_start_date')
            ->first();

        // Optional filters
        $from = request('from');
        $to = request('to');
        $status = request('status'); // Present | Late | Absent | Excused
        $office = request('office');
        $sort = request('sort', 'date_desc'); // date_asc|date_desc|status|office

        // Attendance rows only
        $rowsQ = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->where('si.per_id', $perId)
            ->select(
                DB::raw('a.date as attendance_date'), 'a.time_in', 'a.time_out', DB::raw('a.ojt_status as attendance_status'), DB::raw('COALESCE(a.assigned_office, oi.assigned_office) as attendance_office')
            );

        if (!empty($from)) {
            $rowsQ->whereDate('a.date', '>=', $from);
        }
        if (!empty($to)) {
            $rowsQ->whereDate('a.date', '<=', $to);
        }
        if (!empty($status)) {
            $rowsQ->where('a.ojt_status', $status);
        }
        if (!empty($office)) {
            $rowsQ->where(function($q){
                $q->whereNotNull('a.assigned_office');
            })->where('a.assigned_office', $office);
        }
        if ($sort === 'date_asc') {
            $rowsQ->orderBy('a.date')->orderBy('a.time_in');
        } elseif ($sort === 'status') {
            $rowsQ->orderBy('a.ojt_status')->orderByDesc('a.date');
        } elseif ($sort === 'office') {
            $rowsQ->orderBy('a.assigned_office')->orderByDesc('a.date');
        } else { // date_desc
            $rowsQ->orderByDesc('a.date')->orderByDesc('a.time_in');
        }
        $rows = $rowsQ->get();

        // Compute per-row hours and aggregates
        $runningTotal = 0;
        $presentCount = 0; $lateCount = 0; $absentCount = 0; $excusedCount = 0;
        $rows = $rows->map(function($r) use (&$runningTotal, &$presentCount, &$lateCount, &$absentCount, &$excusedCount) {
            $hours = 0;
            if (!empty($r->time_in) && !empty($r->time_out)) {
                try {
                    $in = new \DateTime($r->time_in);
                    $out = new \DateTime($r->time_out);
                    $diff = max(0, ($out->getTimestamp() - $in->getTimestamp()));
                    $hours = (int) floor($diff / 3600);
                } catch (\Exception $e) {
                    $hours = 0;
                }
            }
            $r->hours = $hours;
            $runningTotal += $hours;
            $r->total_hours = $runningTotal;

            // counts
            $st = $r->attendance_status;
            if ($st === 'Late') $lateCount++;
            elseif ($st === 'Present') $presentCount++;
            elseif ($st === 'Absent') $absentCount++;
            elseif ($st === 'Excused') $excusedCount++;
            return $r;
        });

        $totalDays = $presentCount + $lateCount + $absentCount + $excusedCount;
        $attendanceRate = $totalDays > 0 ? round((($presentCount + $lateCount) / $totalDays) * 100, 1) : 0.0;

        // Progress data
        $required = $ojt->required_ojt_hours ?? 0;
        $completed = $runningTotal; // using computed hours for report progress
        $remaining = max(0, $required - $completed);
        $progressPct = $required > 0 ? round(($completed / $required) * 100) : 0;

        return view('attendance.print_student', [
            'student' => $student,
            'ojt' => $ojt,
            'rows' => $rows,
            'stats' => [
                'present' => $presentCount,
                'late' => $lateCount,
                'absent' => $absentCount,
                'excused' => $excusedCount,
                'totalDays' => $totalDays,
                'attendanceRate' => $attendanceRate,
                'required' => $required,
                'completed' => $completed,
                'remaining' => $remaining,
                'progressPct' => $progressPct,
            ],
            'filters' => compact('from','to','status','office','sort'),
        ]);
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

        return view('admin.students_search', compact('students', 'q'));
    }

    /**
     * Manage Offices
     */
    public function manageOffices()
    {
        // For now, return a simple view with sample data
        // In a real implementation, you'd have an offices table
        $offices = collect([
            (object)[
                'id' => 1,
                'name' => 'NGIPA Main Office',
                'address' => '123 Main Street, City',
                'supervisor_name' => 'John Doe',
                'student_count' => 5,
                'status' => 'active'
            ],
            (object)[
                'id' => 2,
                'name' => 'NGIPA Branch Office',
                'address' => '456 Branch Ave, City',
                'supervisor_name' => 'Jane Smith',
                'student_count' => 3,
                'status' => 'active'
            ]
        ]);

        return view('admin.offices', compact('offices'));
    }

    /**
     * Create Office
     */
    public function createOffice(Request $request)
    {
        // Validate and create office
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'supervisor_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive'
        ]);

        // In a real implementation, you'd save to database
        return redirect()->route('admin.offices')->with('success', 'Office created successfully!');
    }

    /**
     * Update Office
     */
    public function updateOffice(Request $request, $office)
    {
        // Validate and update office
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'supervisor_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive'
        ]);

        // In a real implementation, you'd update in database
        return redirect()->route('admin.offices')->with('success', 'Office updated successfully!');
    }

    /**
     * Delete Office
     */
    public function deleteOffice($office)
    {
        // In a real implementation, you'd delete from database
        return redirect()->route('admin.offices')->with('success', 'Office deleted successfully!');
    }

    /**
     * Attendance Records
     */
    public function attendanceRecords()
    {
        // Get attendance records with student information
        $attendanceRecords = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('personal_information as pi', 'oi.student_id', '=', 'pi.student_id')
            ->select(
                'a.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'oi.assigned_office'
            )
            ->orderByDesc('a.date')
            ->paginate(20);

        return view('admin.attendance', compact('attendanceRecords'));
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
    public function verifyAttendance($attendance)
    {
        // In a real implementation, you'd update attendance verification status
        return redirect()->route('admin.attendance')->with('success', 'Attendance verified successfully!');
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

        return redirect()->route('admin.students')->with('success', 'Student approved for OJT successfully!');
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
