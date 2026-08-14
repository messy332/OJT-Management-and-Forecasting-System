<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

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

        $roleSlug = $user->role?->slug ?? 'guest';
        $cacheKey = "dashboard_metrics_{$roleSlug}_{$user->id}";

        $metrics = Cache::remember($cacheKey, 300, function () use ($user, $roleSlug) {
            return $this->buildMetrics($user, $roleSlug);
        });

        // Chart datasets (cached per role, not per user for shared data)
        $charts = Cache::remember("dashboard_charts_{$roleSlug}", 300, function () use ($user, $roleSlug) {
            return $this->buildCharts($user, $roleSlug);
        });

        return view('dashboard', compact('metrics', 'charts'));
    }

    private function buildMetrics($user, string $roleSlug): array
    {
        $defaults = [
            'total_students' => 0, 'ojt_completed' => 0, 'ojt_ongoing' => 0,
            'ojt_pending' => 0, 'total_supervisors' => 0, 'total_coordinators' => 0,
            'total_partner_offices' => 0, 'total_required_hours' => 0,
            'total_hours_rendered' => 0, 'incomplete_ojts' => 0, 'avg_completion_pct' => 0.0,
        ];

        if ($roleSlug === 'super_admin') {
            // Batch: all status counts + hours in 2 queries
            $agg = DB::table('ojt_infomation')->selectRaw("
                COUNT(*) as total_students,
                SUM(CASE WHEN ojt_status = 'Completed' THEN 1 ELSE 0 END) as ojt_completed,
                SUM(CASE WHEN ojt_status = 'Ongoing'   THEN 1 ELSE 0 END) as ojt_ongoing,
                SUM(CASE WHEN ojt_status = 'Pending'   THEN 1 ELSE 0 END) as ojt_pending,
                COUNT(DISTINCT CASE WHEN supervisor_fname != '' THEN supervisor_fname END) as total_supervisors,
                COUNT(DISTINCT CASE WHEN coordinator_fname != '' THEN coordinator_fname END) as total_coordinators,
                COUNT(DISTINCT CASE WHEN assigned_office != '' THEN assigned_office END) as total_partner_offices,
                COALESCE(SUM(required_ojt_hours), 0) as total_required_hours,
                COALESCE(SUM(hours_rendered), 0) as total_hours_rendered,
                SUM(CASE WHEN hours_rendered < required_ojt_hours THEN 1 ELSE 0 END) as incomplete_ojts,
                AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1.0, hours_rendered::float / required_ojt_hours) END) as avg_rate
            ")->first();

            $totalStudents = (int) DB::table('personal_information')->count('per_id');

        } elseif ($roleSlug === 'supervisor') {
            $filter = ['supervisor_fname' => $user->name];
            $agg = $this->aggregateOjt($filter);
            $agg->total_supervisors = 1;
            $agg->total_coordinators = 0;
            $totalStudents = (int) $agg->total_students;

        } elseif ($roleSlug === 'coordinator') {
            $filter = ['coordinator_fname' => $user->name];
            $agg = $this->aggregateOjt($filter);
            $agg->total_coordinators = 1;
            $totalStudents = (int) $agg->total_students;

        } else {
            // OJT student
            $studentRecord = DB::table('personal_information')->where('email', $user->email)->value('student_id');
            if (!$studentRecord) return $defaults;

            $filter = ['student_id' => $studentRecord];
            $agg = $this->aggregateOjt($filter);
            $agg->total_supervisors = 0;
            $agg->total_coordinators = 0;
            $totalStudents = 1;
        }

        return [
            'total_students'       => $totalStudents ?? (int) ($agg->total_students ?? 0),
            'ojt_completed'        => (int) ($agg->ojt_completed ?? 0),
            'ojt_ongoing'          => (int) ($agg->ojt_ongoing ?? 0),
            'ojt_pending'          => (int) ($agg->ojt_pending ?? 0),
            'total_supervisors'    => (int) ($agg->total_supervisors ?? 0),
            'total_coordinators'   => (int) ($agg->total_coordinators ?? 0),
            'total_partner_offices'=> (int) ($agg->total_partner_offices ?? 0),
            'total_required_hours' => (int) ($agg->total_required_hours ?? 0),
            'total_hours_rendered' => (int) ($agg->total_hours_rendered ?? 0),
            'incomplete_ojts'      => (int) ($agg->incomplete_ojts ?? 0),
            'avg_completion_pct'   => round((float) ($agg->avg_rate ?? 0) * 100, 1),
        ];
    }

    /** Single aggregate query for a filtered set of ojt_infomation rows. */
    private function aggregateOjt(array $where): object
    {
        return DB::table('ojt_infomation')->where($where)->selectRaw("
            COUNT(*) as total_students,
            SUM(CASE WHEN ojt_status = 'Completed' THEN 1 ELSE 0 END) as ojt_completed,
            SUM(CASE WHEN ojt_status = 'Ongoing'   THEN 1 ELSE 0 END) as ojt_ongoing,
            SUM(CASE WHEN ojt_status = 'Pending'   THEN 1 ELSE 0 END) as ojt_pending,
            COUNT(DISTINCT CASE WHEN supervisor_fname IS NOT NULL AND supervisor_fname != '' THEN supervisor_fname END) as total_supervisors,
            COUNT(DISTINCT CASE WHEN assigned_office IS NOT NULL AND assigned_office != '' THEN assigned_office END) as total_partner_offices,
            COALESCE(SUM(required_ojt_hours), 0) as total_required_hours,
            COALESCE(SUM(hours_rendered), 0) as total_hours_rendered,
            SUM(CASE WHEN hours_rendered < required_ojt_hours THEN 1 ELSE 0 END) as incomplete_ojts,
            AVG(CASE WHEN required_ojt_hours > 0 THEN LEAST(1.0, hours_rendered::float / required_ojt_hours) END) as avg_rate
        ")->first() ?? (object) [];
    }

    private function buildCharts($user, string $roleSlug): array
    {
        $deptCounts = DB::table('school_information as si')
            ->select('si.department', DB::raw('COUNT(si.per_id) as cnt'))
            ->whereNotNull('si.department')->where('si.department', '!=', '')
            ->groupBy('si.department')->orderByDesc('cnt')->limit(10)->get();

        $monthly = DB::table('ojt_infomation')
            ->selectRaw("TO_CHAR(ojt_end_date, 'YYYY-MM') as ym, COUNT(*) as c")
            ->whereNotNull('ojt_end_date')
            ->groupBy('ym')->orderBy('ym')->limit(12)->get();

        return [
            'status' => [], // Populated from metrics in the view
            'departments' => [
                'labels' => $deptCounts->pluck('department'),
                'values' => $deptCounts->pluck('cnt'),
            ],
            'monthly' => [
                'labels' => $monthly->pluck('ym'),
                'values' => $monthly->pluck('c'),
            ],
        ];
    }
}
