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

        return view('dashboard', [
            'metrics' => [
                'total_students' => $totalStudents,
                'ojt_completed' => $ojtCompleted,
                'ojt_ongoing' => $ojtOngoing,
                'ojt_pending' => $ojtPending,
            ],
        ]);
    }
}
