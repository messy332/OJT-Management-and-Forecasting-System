<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PersonalInformation;
use App\Models\DailyTimeRecord;
use App\Models\OjtInfomation;
use App\Models\SchoolInformation;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WelcomeController extends Controller
{
    public function index()
    {
        // Get statistics from database
        $stats = $this->getStatistics();
        
        // Get roles for registration modal
        $roles = Role::all();
        
        return view('welcome', compact('stats', 'roles'));
    }

    private function getStatistics()
    {
        // Count active users (students)
        $activeUsers = User::count();
        
        // Count students from personal information
        $totalStudents = PersonalInformation::count();
        
        // Count OJT internships by status in one query
        $ojtCounts = OjtInfomation::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN ojt_status = 'Ongoing' THEN 1 ELSE 0 END) as ongoing,
            SUM(CASE WHEN ojt_status = 'Completed' THEN 1 ELSE 0 END) as completed
        ")->first();

        $activeInternships = (int) $ojtCounts->ongoing;
        $completedInternships = (int) $ojtCounts->completed;
        $totalInternships = (int) $ojtCounts->total;
        $completionRate = $totalInternships > 0 ? round(($completedInternships / $totalInternships) * 100, 1) : 0;
        $activeInterns = $activeInternships;
        
        // Get average internship duration (in weeks)
        $avgDuration = $this->getAverageInternshipDuration();
        
        // Count today's attendance
        $todayAttendance = DailyTimeRecord::whereDate('date', today())->count();
        
        // Count this month's attendance
        $monthlyAttendance = DailyTimeRecord::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();
        
        // Get recent activities (last 5 OJT registrations)
        $recentActivities = OjtInfomation::with('schoolInformation.personalInformation')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Count by office/department
        $officeStats = OjtInfomation::selectRaw('assigned_office, COUNT(*) as count')
            ->whereNotNull('assigned_office')
            ->groupBy('assigned_office')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();
        
        // Count by school
        $schoolStats = SchoolInformation::selectRaw('school_name, COUNT(*) as count')
            ->whereNotNull('school_name')
            ->groupBy('school_name')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        return [
            'activeUsers' => $activeUsers,
            'totalStudents' => $totalStudents,
            'activeInternships' => $activeInternships,
            'completedInternships' => $completedInternships,
            'totalInternships' => $totalInternships,
            'completionRate' => $completionRate,
            'activeInterns' => $activeInterns,
            'avgDuration' => $avgDuration,
            'todayAttendance' => $todayAttendance,
            'monthlyAttendance' => $monthlyAttendance,
            'recentActivities' => $recentActivities,
            'officeStats' => $officeStats,
            'schoolStats' => $schoolStats,
        ];
    }

    private function getAverageInternshipDuration()
    {
        $driver = DB::getDriverName();

        $result = match ($driver) {
            'sqlite' => OjtInfomation::whereNotNull('ojt_start_date')
                ->whereNotNull('ojt_end_date')
                ->selectRaw('AVG(julianday(ojt_end_date) - julianday(ojt_start_date)) as avg_days')
                ->value('avg_days'),
            'pgsql' => OjtInfomation::whereNotNull('ojt_start_date')
                ->whereNotNull('ojt_end_date')
                ->selectRaw('AVG(ojt_end_date::date - ojt_start_date::date) as avg_days')
                ->value('avg_days'),
            default => OjtInfomation::whereNotNull('ojt_start_date')
                ->whereNotNull('ojt_end_date')
                ->selectRaw('AVG(DATEDIFF(ojt_end_date, ojt_start_date)) as avg_days')
                ->value('avg_days'),
        };

        if ($result === null) {
            return 12; // Default 12 weeks
        }

        return round($result / 7, 1); // Convert days to weeks
    }
}
