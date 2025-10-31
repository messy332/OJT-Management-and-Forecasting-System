<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class CoordinatorController extends Controller
{
    /**
     * Coordinator Dashboard - Overview of all OJT placements and student performance
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role->slug === 'super_admin') {
            // Super Admin sees all students and metrics
            $assignedStudents = DB::table('ojt_infomation')->pluck('student_id');
            
            $metrics = [
                'total_placements' => $assignedStudents->count(),
                'active_supervisors' => DB::table('ojt_infomation')
                    ->whereNotNull('supervisor_fname')
                    ->distinct('supervisor_fname')
                    ->count(),
                'partner_companies' => DB::table('ojt_infomation')
                    ->whereNotNull('assigned_office')
                    ->distinct('assigned_office')
                    ->count(),
                'pending_evaluations' => DB::table('ojt_infomation')
                    ->where('ojt_status', 'Pending')
                    ->count(),
            ];
        } else {
            // Regular coordinator sees only their assigned students
            $coordinatorName = $user->name;
            $assignedStudents = DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->pluck('student_id');

            $metrics = [
                'total_placements' => $assignedStudents->count(),
                'active_supervisors' => DB::table('ojt_infomation')
                    ->where('coordinator_fname', $coordinatorName)
                    ->whereNotNull('supervisor_fname')
                    ->distinct('supervisor_fname')
                    ->count(),
                'partner_companies' => DB::table('ojt_infomation')
                    ->where('coordinator_fname', $coordinatorName)
                    ->whereNotNull('assigned_office')
                    ->distinct('assigned_office')
                    ->count(),
                'pending_evaluations' => DB::table('ojt_infomation')
                    ->where('coordinator_fname', $coordinatorName)
                    ->where('ojt_status', 'Pending')
                    ->count(),
            ];
        }

        return view('coordinator.dashboard', compact('metrics'));
    }

    /**
     * Manage OJT Assignments - Assign students to supervisors/companies
     */
    public function assignments()
    {
        $user = Auth::user();
        $coordinatorName = $user->name;

        $assignments = DB::table('ojt_infomation as oi')
            ->join('personal_information as pi', 'oi.student_id', '=', 'pi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->select('oi.*', 'pi.fname', 'pi.lname', 'pi.student_id')
            ->paginate(15);

        $availableSupervisors = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.slug', 'supervisor')
            ->select('users.name')
            ->get();

        return view('coordinator.assignments', compact('assignments', 'availableSupervisors'));
    }

    /**
     * Attendance & Evaluation Records
     */
    public function attendanceRecords()
    {
        $user = Auth::user();
        $coordinatorName = $user->name;

        $attendanceData = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('personal_information as pi', 'oi.student_id', '=', 'pi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->select('a.*', 'pi.fname', 'pi.lname', 'pi.student_id', 'oi.assigned_office')
            ->orderBy('a.date', 'desc')
            ->paginate(20);

        return view('coordinator.attendance', compact('attendanceData'));
    }

    /**
     * Company Management - Add/edit company partners
     */
    public function companies()
    {
        $user = Auth::user();
        $coordinatorName = $user->name;

        $companies = DB::table('ojt_infomation')
            ->where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->select('assigned_office', DB::raw('COUNT(*) as student_count'))
            ->groupBy('assigned_office')
            ->get();

        return view('coordinator.companies', compact('companies'));
    }

    /**
     * Reports - Department-wide analytics
     */
    public function reports()
    {
        $user = Auth::user();
        $coordinatorName = $user->name;

        $reportData = [
            'completion_rates' => DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->selectRaw('ojt_status, COUNT(*) as count')
                ->groupBy('ojt_status')
                ->get(),
            'office_distribution' => DB::table('ojt_infomation')
                ->where('coordinator_fname', $coordinatorName)
                ->selectRaw('assigned_office, COUNT(*) as count')
                ->groupBy('assigned_office')
                ->get(),
        ];

        return view('coordinator.reports', compact('reportData'));
    }

    /**
     * Announcements - Post important internship announcements
     */
    public function announcements()
    {
        // This would require an announcements table
        return view('coordinator.announcements');
    }

    /**
     * Assign student to supervisor
     */
    public function assignStudent(Request $request)
    {
        $request->validate([
            'ojt_id' => 'required|exists:ojt_infomation,ojt_id',
            'supervisor_name' => 'required|string',
            'assigned_office' => 'required|string',
        ]);

        DB::table('ojt_infomation')
            ->where('ojt_id', $request->ojt_id)
            ->update([
                'supervisor_fname' => $request->supervisor_name,
                'assigned_office' => $request->assigned_office,
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', 'Student assignment updated successfully.');
    }
}