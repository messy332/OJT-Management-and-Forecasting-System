<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Redirect to role-specific dashboards
        if ($user->role && $user->role->slug === 'super_admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role && $user->role->slug === 'hte_admin') {
            return redirect()->route('hte.dashboard');
        } elseif ($user->role && $user->role->slug === 'supervisor') {
            return redirect()->route('supervisor.dashboard');
        } elseif ($user->role && $user->role->slug === 'coordinator') {
            return redirect()->route('coordinator.dashboard');
        } elseif ($user->role && $user->role->slug === 'ojt_student') {
            return redirect()->route('ojt.dashboard');
        }

        // Fallback for other roles - show generic dashboard
        if ($user->role && $user->role->slug === 'super_admin') {
            // Super Admin sees all data
            $totalStudents = (int) DB::table('personal_information')->count('per_id');
            $ojtCompleted = (int) DB::table('ojt_infomation')->where('ojt_status', 'Completed')->count();
            $ojtOngoing = (int) DB::table('ojt_infomation')->where('ojt_status', 'Ongoing')->count();
            $ojtPending = (int) DB::table('ojt_infomation')->where('ojt_status', 'Pending')->count();

            $totalSupervisors = (int) DB::table('ojt_infomation')->whereNotNull('supervisor_fname')->where('supervisor_fname', '!=', '')->distinct('supervisor_fname')->count('supervisor_fname');
            $totalCoordinators = (int) DB::table('ojt_infomation')->whereNotNull('coordinator_fname')->where('coordinator_fname', '!=', '')->distinct('coordinator_fname')->count('coordinator_fname');
            $totalPartnerOffices = (int) DB::table('ojt_infomation')->whereNotNull('assigned_office')->where('assigned_office', '!=', '')->distinct('assigned_office')->count('assigned_office');

            $hoursAgg = DB::table('ojt_infomation')
                ->selectRaw('COALESCE(SUM(required_ojt_hours),0) as total_required, COALESCE(SUM(hours_rendered),0) as total_rendered')
                ->first();
            $totalRequiredHours = (int) ($hoursAgg->total_required ?? 0);
            $totalHoursRendered = (int) ($hoursAgg->total_rendered ?? 0);
            $incompleteOjts = (int) DB::table('ojt_infomation')->whereColumn('hours_rendered', '<', 'required_ojt_hours')->count();

            $avgCompletion = DB::table('ojt_infomation')
                ->selectRaw('AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1, hours_rendered / required_ojt_hours) END) as avg_rate')
                ->value('avg_rate');
            $avgCompletionPct = $avgCompletion !== null ? round($avgCompletion * 100, 1) : 0.0;

        } elseif ($user->role && $user->role->slug === 'supervisor') {
            // Supervisor sees only their assigned students
            $supervisorName = $user->name;

            $assignedStudents = DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->pluck('student_id');

            $totalStudents = $assignedStudents->count();

            $ojtCompleted = (int) DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->where('ojt_status', 'Completed')
                ->count();

            $ojtOngoing = (int) DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->where('ojt_status', 'Ongoing')
                ->count();

            $ojtPending = (int) DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->where('ojt_status', 'Pending')
                ->count();

            // Supervisor-specific metrics
            $totalSupervisors = 1; // Just themselves
            $totalCoordinators = 0; // Not applicable
            $totalPartnerOffices = (int) DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->whereNotNull('assigned_office')
                ->distinct('assigned_office')
                ->count('assigned_office');

            $hoursAgg = DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->selectRaw('COALESCE(SUM(required_ojt_hours),0) as total_required, COALESCE(SUM(hours_rendered),0) as total_rendered')
                ->first();
            $totalRequiredHours = (int) ($hoursAgg->total_required ?? 0);
            $totalHoursRendered = (int) ($hoursAgg->total_rendered ?? 0);

            $incompleteOjts = (int) DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->whereColumn('hours_rendered', '<', 'required_ojt_hours')
                ->count();

            $avgCompletion = DB::table('ojt_infomation')
                ->where('supervisor_fname', $supervisorName)
                ->selectRaw('AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1, hours_rendered / required_ojt_hours) END) as avg_rate')
                ->value('avg_rate');
            $avgCompletionPct = $avgCompletion !== null ? round($avgCompletion * 100, 1) : 0.0;

        } elseif ($user->role && $user->role->slug === 'coordinator') {
            // Coordinator sees their assigned students
            $coordinatorName = $user->name;

            $assignedStudents = DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->pluck('student_id');

            $totalStudents = $assignedStudents->count();

            $ojtCompleted = (int) DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->where('ojt_status', 'Completed')
                ->count();

            $ojtOngoing = (int) DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->where('ojt_status', 'Ongoing')
                ->count();

            $ojtPending = (int) DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->where('ojt_status', 'Pending')
                ->count();

            // Coordinator-specific metrics
            $totalSupervisors = (int) DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->whereNotNull('supervisor_fname')
                ->distinct('supervisor_fname')
                ->count('supervisor_fname');

            $totalCoordinators = 1; // Just themselves
            $totalPartnerOffices = (int) DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->whereNotNull('assigned_office')
                ->distinct('assigned_office')
                ->count('assigned_office');

            $hoursAgg = DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->selectRaw('COALESCE(SUM(required_ojt_hours),0) as total_required, COALESCE(SUM(hours_rendered),0) as total_rendered')
                ->first();
            $totalRequiredHours = (int) ($hoursAgg->total_required ?? 0);
            $totalHoursRendered = (int) ($hoursAgg->total_rendered ?? 0);

            $incompleteOjts = (int) DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->whereColumn('hours_rendered', '<', 'required_ojt_hours')
                ->count();

            $avgCompletion = DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->selectRaw('AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1, hours_rendered / required_ojt_hours) END) as avg_rate')
                ->value('avg_rate');
            $avgCompletionPct = $avgCompletion !== null ? round($avgCompletion * 100, 1) : 0.0;

        } else {
            // OJT Student sees only their own data
            // Find student record by matching user email with personal_information
            $studentRecord = DB::table('personal_information')
                ->where('email', $user->email)
                ->first();
            
            if ($studentRecord) {
                $studentId = $studentRecord->student_id;
                
                $totalStudents = 1; // Just themselves
                $ojtCompleted = (int) DB::table('ojt_infomation')
                    ->where('student_id', $studentId)
                    ->where('ojt_status', 'Completed')
                    ->count();

                $ojtOngoing = (int) DB::table('ojt_infomation')
                    ->where('student_id', $studentId)
                    ->where('ojt_status', 'Ongoing')
                    ->count();

                $ojtPending = (int) DB::table('ojt_infomation')
                    ->where('student_id', $studentId)
                    ->where('ojt_status', 'Pending')
                    ->count();

                // Student-specific metrics
                $totalSupervisors = 0;
                $totalCoordinators = 0;
                $totalPartnerOffices = 0;

                $hoursAgg = DB::table('ojt_infomation')
                    ->where('student_id', $studentId)
                    ->selectRaw('COALESCE(SUM(required_ojt_hours),0) as total_required, COALESCE(SUM(hours_rendered),0) as total_rendered')
                    ->first();
                $totalRequiredHours = (int) ($hoursAgg->total_required ?? 0);
                $totalHoursRendered = (int) ($hoursAgg->total_rendered ?? 0);

                $incompleteOjts = (int) DB::table('ojt_infomation')
                    ->where('student_id', $studentId)
                    ->whereColumn('hours_rendered', '<', 'required_ojt_hours')
                    ->count();

                $avgCompletion = DB::table('ojt_infomation')
                    ->where('student_id', $studentId)
                    ->selectRaw('AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1, hours_rendered / required_ojt_hours) END) as avg_rate')
                    ->value('avg_rate');
                $avgCompletionPct = $avgCompletion !== null ? round($avgCompletion * 100, 1) : 0.0;
            } else {
                // No student record found
                $totalStudents = 0;
                $ojtCompleted = 0;
                $ojtOngoing = 0;
                $ojtPending = 0;
                $totalSupervisors = 0;
                $totalCoordinators = 0;
                $totalPartnerOffices = 0;
                $totalRequiredHours = 0;
                $totalHoursRendered = 0;
                $incompleteOjts = 0;
                $avgCompletionPct = 0.0;
            }
        }

        // Chart datasets
        // Status distribution
        $statusDist = [
            'Completed' => $ojtCompleted,
            'Ongoing' => $ojtOngoing,
            'Pending' => $ojtPending,
        ];

        // Students per Department (top 10)
        $deptCounts = DB::table('school_information as si')
            ->select('si.department', DB::raw('COUNT(si.per_id) as cnt'))
            ->whereNotNull('si.department')
            ->where('si.department', '!=', '')
            ->groupBy('si.department')
            ->orderByDesc('cnt')
            ->limit(10)
            ->get();
        $departments = $deptCounts->pluck('department');
        $deptValues = $deptCounts->pluck('cnt');

        // Monthly completions (based on ojt_end_date month)
        $monthly = DB::table('ojt_infomation')
            ->selectRaw("DATE_FORMAT(ojt_end_date, '%Y-%m') as ym, COUNT(*) as c")
            ->whereNotNull('ojt_end_date')
            ->groupBy('ym')
            ->orderBy('ym')
            ->limit(12)
            ->get();
        $monthlyLabels = $monthly->pluck('ym');
        $monthlyValues = $monthly->pluck('c');

        return view('dashboard', [
            'metrics' => [
                'total_students' => $totalStudents,
                'ojt_completed' => $ojtCompleted,
                'ojt_ongoing' => $ojtOngoing,
                'ojt_pending' => $ojtPending,
                'total_supervisors' => $totalSupervisors,
                'total_coordinators' => $totalCoordinators,
                'total_partner_offices' => $totalPartnerOffices,
                'total_required_hours' => $totalRequiredHours,
                'total_hours_rendered' => $totalHoursRendered,
                'incomplete_ojts' => $incompleteOjts,
                'avg_completion_pct' => $avgCompletionPct,
            ],
            'charts' => [
                'status' => $statusDist,
                'departments' => [
                    'labels' => $departments,
                    'values' => $deptValues,
                ],
                'monthly' => [
                    'labels' => $monthlyLabels,
                    'values' => $monthlyValues,
                ],
            ],
        ]);
    }
}
