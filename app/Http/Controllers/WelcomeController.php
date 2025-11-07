<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PersonalInformation;
use App\Models\DailyTimeRecord;
use App\Models\OjtInfomation;
use App\Models\SchoolInformation;
use App\Models\Role;
use Illuminate\Http\Request;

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
        
        // Count active OJT internships
        $activeInternships = OjtInfomation::where('ojt_status', 'Ongoing')->count();
        
        // Count completed OJT internships
        $completedInternships = OjtInfomation::where('ojt_status', 'Completed')->count();
        
        // Count total OJT internships
        $totalInternships = OjtInfomation::count();
        
        // Calculate completion rate
        $completionRate = $totalInternships > 0 ? round(($completedInternships / $totalInternships) * 100, 1) : 0;
        
        // Count active interns (students with ongoing OJT)
        $activeInterns = OjtInfomation::where('ojt_status', 'Ongoing')->count();
        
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
        $ojtRecords = OjtInfomation::whereNotNull('ojt_start_date')
            ->whereNotNull('ojt_end_date')
            ->get();
        
        if ($ojtRecords->isEmpty()) {
            return 12; // Default 12 weeks
        }
        
        $totalDays = 0;
        $count = 0;
        
        foreach ($ojtRecords as $ojt) {
            try {
                $start = new \DateTime($ojt->ojt_start_date);
                $end = new \DateTime($ojt->ojt_end_date);
                $diff = $start->diff($end);
                $totalDays += $diff->days;
                $count++;
            } catch (\Exception $e) {
                // Skip invalid dates
                continue;
            }
        }
        
        if ($count > 0) {
            $avgDays = $totalDays / $count;
            return round($avgDays / 7, 1); // Convert to weeks
        }
        
        return 12; // Default 12 weeks
    }
}
