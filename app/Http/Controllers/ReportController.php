<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    private function loadStudentBundle(int $perId): array
    {
        $student = DB::table('personal_information as pi')
            ->leftJoin('school_information as si', 'si.per_id', '=', 'pi.per_id')
            ->where('pi.per_id', $perId)
            ->select(
                'pi.per_id','pi.student_id','pi.fname','pi.lname','pi.age','pi.date_of_birth','pi.gender','pi.address', DB::raw('pi.contact_number as student_contact'), 'pi.email',
                'si.school_id','si.school_name','si.department','si.course','si.year_level','si.semester','si.section','si.student_type','si.academic_year'
            )->first();
        if (!$student) abort(404);

        $ojt = DB::table('ojt_infomation as oi')
            ->when(!empty($student->school_id), function($q) use ($student){
                $q->where('oi.school_id', $student->school_id);
            })
            ->select(
                'oi.ojt_id','oi.assigned_office','oi.required_ojt_hours','oi.hours_rendered','oi.ojt_start_date','oi.ojt_end_date',
                'oi.company_institution as supervisor_fname','oi.coordinator_fname','oi.coordinator_contact_number','oi.skills_specialization', 
                'oi.hte_admin_fname', 'oi.hte_name', DB::raw('oi.ojt_status as ojt_status_overall')
            )
            ->orderByDesc('oi.ojt_start_date')
            ->first();

        // Calculate actual hours from daily_time_records
        if ($ojt && $student->student_id) {
            $totalHours = DB::table('daily_time_records')
                ->where('student_id', $student->student_id)
                ->sum('total_hours');
            $ojt->hours_rendered = round($totalHours, 2);
        }

        return compact('student','ojt');
    }

    /**
     * Authorize: students can only see their own report; staff roles see all.
     */
    private function authorizeReportAccess(int $perId): void
    {
        $user = auth()->user();

        // Staff roles (admin, hte_admin, coordinator, supervisor) can access any student
        if ($user->isSuperAdmin() || $user->isHteAdmin() || $user->isCoordinator() || $user->isSupervisor()) {
            return;
        }

        // OJT student must own the record
        if ($user->isOjtStudent()) {
            $personal = \App\Models\PersonalInformation::where('per_id', $perId)
                ->where('email', $user->email)
                ->first();

            if (!$personal) {
                abort(403, 'You are not authorized to view this report.');
            }
            return;
        }

        abort(403);
    }

    public function profile(int $perId)
    {
        $this->authorizeReportAccess($perId);
        $bundle = $this->loadStudentBundle($perId);
        return view('reports.profile', $bundle);
    }

    public function ojt(int $perId, Request $request)
    {
        $this->authorizeReportAccess($perId);
        $bundle = $this->loadStudentBundle($perId);
        $ojt = $bundle['ojt'];
        $student = $bundle['student'];

        // Build attendance within OJT window if present
        $rowsQ = DB::table('daily_time_records as dtr')
            ->join('ojt_infomation as oi', 'dtr.ojt_id', '=', 'oi.ojt_id')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->where('si.per_id', $perId)
            ->select(
                DB::raw('dtr.date as attendance_date'), 
                'dtr.am_time_in',
                'dtr.am_time_out',
                'dtr.pm_time_in',
                'dtr.pm_time_out',
                'dtr.total_hours',
                DB::raw('dtr.daily_status as attendance_status'), 
                DB::raw('oi.assigned_office as attendance_office')
            );
        if ($ojt && $ojt->ojt_start_date) $rowsQ->whereDate('dtr.date', '>=', $ojt->ojt_start_date);
        if ($ojt && $ojt->ojt_end_date) $rowsQ->whereDate('dtr.date', '<=', $ojt->ojt_end_date);
        $rows = $rowsQ->orderBy('dtr.date')->get();

        // Compute hours and weekly breakdown
        $weeks = [];
        $totalHours = 0;
        foreach ($rows as $r) {
            // Use the pre-calculated total_hours from the model
            $hours = $r->total_hours ?? 0;
            $r->hours = $hours;
            $totalHours += $hours;
            $week = Carbon::parse($r->attendance_date)->isoWeek();
            $year = Carbon::parse($r->attendance_date)->isoWeekYear();
            $key = $year.'-W'.str_pad($week,2,'0',STR_PAD_LEFT);
            if (!isset($weeks[$key])) $weeks[$key] = ['week'=>$key,'hours'=>0,'days'=>0];
            $weeks[$key]['hours'] += $hours;
            $weeks[$key]['days']++;
        }

        $required = $ojt->required_ojt_hours ?? 0;
        $remaining = max(0, $required - $totalHours);
        $pct = $required > 0 ? round(($totalHours/$required)*100) : 0;

        return view('reports.ojt', [
            'student' => $student,
            'ojt' => $ojt,
            'weeks' => $weeks,
            'totalHours' => $totalHours,
            'required' => $required,
            'remaining' => $remaining,
            'pct' => $pct,
        ]);
    }

    public function overview(int $perId)
    {
        $this->authorizeReportAccess($perId);
        $bundle = $this->loadStudentBundle($perId);
        $student = $bundle['student'];
        $ojt = $bundle['ojt'];

        // Recent attendance (last 7 entries)
        $recent = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->where('si.per_id', $perId)
            ->select(
                DB::raw('a.date as attendance_date'), 'a.time_in', 'a.time_out', DB::raw('a.ojt_status as attendance_status'), DB::raw('COALESCE(a.assigned_office, oi.assigned_office) as attendance_office')
            )
            ->orderByDesc('a.date')
            ->orderByDesc('a.time_in')
            ->limit(7)
            ->get();

        // All attendance within OJT window for aggregates
        $rowsQ = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->where('si.per_id', $perId)
            ->select(
                DB::raw('a.date as attendance_date'), 'a.time_in', 'a.time_out', DB::raw('a.ojt_status as attendance_status'), DB::raw('COALESCE(a.assigned_office, oi.assigned_office) as attendance_office')
            );
        if ($ojt && $ojt->ojt_start_date) $rowsQ->whereDate('a.date', '>=', $ojt->ojt_start_date);
        if ($ojt && $ojt->ojt_end_date) $rowsQ->whereDate('a.date', '<=', $ojt->ojt_end_date);
        $all = $rowsQ->orderBy('a.date')->get();

        // Aggregations
        $present=0;$late=0;$excused=0;$absent=0;$hoursTotal=0; $offices=[]; $weeks=[];
        foreach ($all as $r) {
            $st = $r->attendance_status;
            if ($st==='Present') $present++; elseif ($st==='Late') $late++; elseif ($st==='Excused') $excused++; elseif ($st==='Absent') $absent++;
            // hours per row
            $h=0; if (!empty($r->time_in) && !empty($r->time_out)) {
                try { $in=new \DateTime($r->time_in); $out=new \DateTime($r->time_out); $h=max(0,intval(($out->getTimestamp()-$in->getTimestamp())/3600)); } catch (\Exception $e) {}
            }
            $hoursTotal += $h;
            // office counts
            $off = $r->attendance_office ?? 'Unknown';
            $offices[$off] = ($offices[$off] ?? 0) + 1;
            // weekly aggregation
            $week = \Carbon\Carbon::parse($r->attendance_date)->isoWeek();
            $year = \Carbon\Carbon::parse($r->attendance_date)->isoWeekYear();
            $key = $year.'-W'.str_pad($week,2,'0',STR_PAD_LEFT);
            $weeks[$key] = ($weeks[$key] ?? 0) + $h;
        }
        $attDays = $present + $late + $excused + $absent;
        $attendanceRate = $attDays>0 ? round(($present/$attDays)*100,2) : 0.0;
        $complianceRate = $attDays>0 ? round((($present+$excused)/$attDays)*100,2) : 0.0;

        // Progress
        $required = (int)($ojt->required_ojt_hours ?? 0);
        $completed = $hoursTotal;
        $remaining = max(0, $required - $completed);
        $pct = $required>0 ? round(($completed/$required)*100,2) : 0.0;

        // Dates and remaining days
        $start = $ojt?->ojt_start_date ? \Carbon\Carbon::parse($ojt->ojt_start_date) : null;
        $end = $ojt?->ojt_end_date ? \Carbon\Carbon::parse($ojt->ojt_end_date) : null;
        $today = \Carbon\Carbon::today();
        $daysTotal = ($start && $end) ? $start->diffInDays($end) : null;
        $daysElapsed = ($start) ? $start->diffInDays(min($today, $end ?? $today)) : null;
        $daysRemaining = ($end) ? max(0, $today->diffInDays($end, false) * -1 === 0 ? $end->diffInDays($today,false) : $today->diffInDays($end,false)) : null; // robust but may be negative; ensure non-negative
        if ($end) { $daysRemaining = max(0, $end->diffInDays($today,false) >=0 ? 0 : $today->diffInDays($end,false)*-1 ); }

        // Alerts
        $requiredAvg = ($daysElapsed && $daysElapsed>0) ? round($completed / $daysElapsed,1) : 0.0;
        $needPerDay = ($daysRemaining && $daysRemaining>0) ? round($remaining / $daysRemaining,1) : ($remaining>0? $remaining : 0);
        $alerts = [];
        if ($required>0 && $needPerDay> $requiredAvg) {
            $alerts[] = 'Behind Schedule: You need '.$needPerDay.' hrs/day to complete on time (current average: '.$requiredAvg.' hrs/day)';
        }
        if ($absent >= 2) { $alerts[] = '2 Absent Days: Please coordinate with supervisor'; }
        if ($daysRemaining !== null && $daysRemaining <= 14) { $alerts[] = $daysRemaining.' Days Remaining: OJT ends on '.($end? $end->toFormattedDateString() : 'N/A'); }

        // Calendar for current month (basic map date=>status)
        $monthStart = \Carbon\Carbon::today()->startOfMonth();
        $monthEnd = \Carbon\Carbon::today()->endOfMonth();
        $monthRows = DB::table('attendance as a')
            ->join('ojt_infomation as oi','a.ojt_id','=','oi.ojt_id')
            ->join('school_information as si','oi.school_id','=','si.school_id')
            ->where('si.per_id',$perId)
            ->whereBetween('a.date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->select('a.date', DB::raw('a.ojt_status as attendance_status'))
            ->get();
        $monthMap=[]; foreach($monthRows as $mr){ $monthMap[$mr->date] = $mr->attendance_status; }

        // Office rotation list sorted by frequency desc
        arsort($offices);

        return view('reports.overview', [
            'student' => $student,
            'ojt' => $ojt,
            'recent' => $recent,
            'present' => $present,
            'late' => $late,
            'excused' => $excused,
            'absent' => $absent,
            'attendanceRate' => $attendanceRate,
            'complianceRate' => $complianceRate,
            'required' => $required,
            'completed' => $completed,
            'remaining' => $remaining,
            'pct' => $pct,
            'daysTotal' => $daysTotal,
            'daysElapsed' => $daysElapsed,
            'daysRemaining' => $daysRemaining,
            'needPerDay' => $needPerDay,
            'requiredAvg' => $requiredAvg,
            'weeks' => $weeks,
            'offices' => $offices,
            'alerts' => $alerts,
            'monthStart' => $monthStart,
            'monthMap' => $monthMap,
        ]);
    }
}
