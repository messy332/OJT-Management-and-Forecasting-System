<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\PersonalInformation;

class AdminController extends Controller
{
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
}
