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
                'oi.supervisor_fname','oi.coordinator_fname','oi.coordinator_contact_number','oi.skills_specialization', DB::raw('oi.ojt_status as ojt_status_overall'), 'oi.remarks'
            )
            ->orderByDesc('oi.ojt_start_date')
            ->first();

        return compact('student','ojt');
    }

    public function profile(int $perId)
    {
        $bundle = $this->loadStudentBundle($perId);
        return view('reports.profile', $bundle);
    }

    public function ojt(int $perId, Request $request)
    {
        $bundle = $this->loadStudentBundle($perId);
        $ojt = $bundle['ojt'];
        $student = $bundle['student'];

        // Build attendance within OJT window if present
        $rowsQ = DB::table('attendance as a')
            ->join('ojt_infomation as oi', 'a.ojt_id', '=', 'oi.ojt_id')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->where('si.per_id', $perId)
            ->select(
                DB::raw('a.date as attendance_date'), 'a.time_in','a.time_out', DB::raw('a.ojt_status as attendance_status'), DB::raw('COALESCE(a.assigned_office, oi.assigned_office) as attendance_office')
            );
        if ($ojt && $ojt->ojt_start_date) $rowsQ->whereDate('a.date', '>=', $ojt->ojt_start_date);
        if ($ojt && $ojt->ojt_end_date) $rowsQ->whereDate('a.date', '<=', $ojt->ojt_end_date);
        $rows = $rowsQ->orderBy('a.date')->get();

        // Compute hours and weekly breakdown
        $weeks = [];
        $totalHours = 0;
        foreach ($rows as $r) {
            $hours = 0;
            if (!empty($r->time_in) && !empty($r->time_out)) {
                try {
                    $in = new \DateTime($r->time_in);
                    $out = new \DateTime($r->time_out);
                    $hours = max(0, intval(($out->getTimestamp() - $in->getTimestamp())/3600));
                } catch (\Exception $e) {}
            }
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
}
