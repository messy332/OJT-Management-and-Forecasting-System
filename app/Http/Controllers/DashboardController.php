<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Global counts (no filters)
        $totalStudents = (int) DB::table('personal_information')->count('per_id');

        $ojtCompleted = (int) DB::table('ojt_infomation')->where('ojt_status', 'Completed')->count();
        $ojtOngoing   = (int) DB::table('ojt_infomation')->where('ojt_status', 'Ongoing')->count();
        $ojtPending   = (int) DB::table('ojt_infomation')->where('ojt_status', 'Pending')->count();

        // Supervisors / Coordinators (distinct non-null names)
        $totalSupervisors = (int) DB::table('ojt_infomation')->whereNotNull('supervisor_fname')->where('supervisor_fname', '!=', '')->distinct('supervisor_fname')->count('supervisor_fname');
        $totalCoordinators = (int) DB::table('ojt_infomation')->whereNotNull('coordinator_fname')->where('coordinator_fname', '!=', '')->distinct('coordinator_fname')->count('coordinator_fname');

        // Partner offices (distinct assigned_office)
        $totalPartnerOffices = (int) DB::table('ojt_infomation')->whereNotNull('assigned_office')->where('assigned_office', '!=', '')->distinct('assigned_office')->count('assigned_office');

        // Hours aggregates
        $hoursAgg = DB::table('ojt_infomation')
            ->selectRaw('COALESCE(SUM(required_ojt_hours),0) as total_required, COALESCE(SUM(hours_rendered),0) as total_rendered')
            ->first();
        $totalRequiredHours = (int) ($hoursAgg->total_required ?? 0);
        $totalHoursRendered = (int) ($hoursAgg->total_rendered ?? 0);

        // Incomplete = required > rendered (record-level)
        $incompleteOjts = (int) DB::table('ojt_infomation')->whereColumn('hours_rendered', '<', 'required_ojt_hours')->count();

        // Average completion rate across OJTs with required > 0
        $avgCompletion = DB::table('ojt_infomation')
            ->selectRaw('AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1, hours_rendered / required_ojt_hours) END) as avg_rate')
            ->value('avg_rate');
        $avgCompletionPct = $avgCompletion !== null ? round($avgCompletion * 100, 1) : 0.0;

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
