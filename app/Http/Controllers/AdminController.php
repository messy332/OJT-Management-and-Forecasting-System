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
                'pi.per_id', 'pi.student_id', 'pi.fname', 'pi.lname', 'pi.age', 'pi.date_of_birth', 'pi.gender', 'pi.address', 'pi.contact_number as student_contact',
                'si.school_id', 'si.school_name','si.department','si.course','si.year_level','si.semester','si.section','si.student_type','si.academic_year'
            )
            ->first();

        if (!$student) {
            abort(404);
        }

        $ojtAndAttendance = DB::table('ojt_infomation as oi')
            ->join('school_information as si', 'oi.school_id', '=', 'si.school_id')
            ->leftJoin('attendance as a', 'a.ojt_id', '=', 'oi.ojt_id')
            ->where('si.per_id', $perId)
            ->select(
                'oi.ojt_id', 'oi.assigned_office', 'oi.required_ojt_hours', 'oi.hours_rendered', 'oi.ojt_start_date', 'oi.ojt_end_date',
                'oi.supervisor_fname', 'oi.coordinator_fname', 'oi.coordinator_contact_number', 'oi.skills_specialization', 'oi.ojt_status as ojt_status_overall',
                DB::raw('a.date as attendance_date'), 'a.time_in', 'a.time_out', DB::raw('a.ojt_status as attendance_status'), DB::raw('a.assigned_office as attendance_office')
            )
            ->orderByDesc('a.date')
            ->orderByDesc('a.time_in')
            ->get();

        return view('attendance.print_student', [
            'student' => $student,
            'rows' => $ojtAndAttendance,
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
