<?php

namespace App\Http\Controllers;

use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function ojtIndex()
    {
        $ojts = OjtInfomation::with(['schoolInformation.personalInformation', 'attendance'])
            ->orderByDesc('ojt_start_date')
            ->paginate(15);
        return view('students.ojt', compact('ojts'));
    }

    public function personalIndex()
    {
        $people = PersonalInformation::orderBy('lname')->paginate(15);
        return view('students.personal', compact('people'));
    }

    public function schoolIndex()
    {
        $schools = SchoolInformation::with('personalInformation')->orderBy('school_name')->paginate(15);
        return view('students.school', compact('schools'));
    }

    public function attendanceTodayIndex()
    {
        $today = now()->toDateString();
        $records = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
            ->whereDate('date', $today)
            ->orderByDesc('time_in')
            ->paginate(20);
        return view('students.attendance_today', compact('records', 'today'));
    }

    public function attendanceByStudent($perId)
    {
        $personal = PersonalInformation::findOrFail($perId);
        $records = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
            ->whereHas('ojtInfomation.schoolInformation', function ($q) use ($perId) {
                $q->where('per_id', $perId);
            })
            ->orderByDesc('date')
            ->orderByDesc('time_in')
            ->paginate(30);
        return view('students.attendance_student', compact('records', 'personal'));
    }

    public function createOjt($perId)
    {
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        return view('students.ojt', compact('personal'));
    }

    public function storeOjt(Request $request, $perId)
    {
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        $school = $personal->schoolInformation()->first();

        if (!$school) {
            return back()->withErrors(['school' => 'No school information found for this student.']);
        }

        $validated = $request->validate([
            'assigned_office' => 'required|string|max:40',
            'required_ojt_hours' => 'required|integer|min:0',
            'hours_rendered' => 'nullable|integer|min:0',
            'ojt_start_date' => 'required|date',
            'ojt_end_date' => 'nullable|date|after_or_equal:ojt_start_date',
            'supervisor_fname' => 'nullable|string|max:64',
            'coordinator_fname' => 'nullable|string|max:64',
            'coordinator_contact_number' => 'nullable|string|max:15',
            'skills_specialization' => 'nullable|string|max:40',
            'ojt_status' => 'required|string|max:40',
            'remarks' => 'nullable|string',
        ]);

        $nextId = ((int) (OjtInfomation::max('ojt_id') ?? 0)) + 1;

        OjtInfomation::create(array_merge($validated, [
            'ojt_id' => $nextId,
            'student_id' => $personal->student_id,
            'register_at' => now(),
            'school_id' => $school->school_id,
        ]));

        return redirect()->route('students.ojt.index')->with('status', 'OJT added.');
    }

    // Add Student (Personal Information)
    public function personalCreate()
    {
        return view('students.personal_create');
    }

    public function personalStore(Request $request)
    {
        $validated = $request->validate([
            // personal_information
            'student_id' => 'required|string|max:64|unique:personal_information,student_id',
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'age' => 'required|integer|min:18', // 4th-year eligibility example: >=18
            'date_of_birth' => 'required|date',
            'gender' => ['required','string', Rule::in(['Male','Female','Other'])],
            'address' => 'nullable|string|max:64',
            'contact_number' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:64',
            'username' => 'required|string|max:40|unique:personal_information,username',
            'password' => 'required|string|min:8|max:40',
            'person_contact' => 'nullable|string|max:64',
            'person_contact_number' => 'nullable|string|max:25',

            // school_information
            'school_name' => 'required|string|max:64',
            'department' => 'required|string|max:64',
            'course' => 'required|string|max:64',
            'year_level' => ['required','string', Rule::in(['4th Year'])],
            'semester' => 'required|string|max:40',
            'section' => 'required|string|max:40',
            'student_type' => 'required|string|max:40',
            'academic_year' => 'required|string|max:40',

            // ojt_infomation
            'assigned_office' => 'required|string|max:40',
            'assigned_office_other' => 'nullable|string|max:40|required_if:assigned_office,Other',
            'skills_specialization' => 'required|string|max:40',
            'required_ojt_hours' => 'required|integer|min:0',
            'hours_rendered' => 'required|integer|min:0',
            'ojt_start_date' => 'required|date',
            'ojt_end_date' => 'required|date|after_or_equal:ojt_start_date',
            'supervisor_fname' => 'required|string|max:64',
            'coordinator_fname' => 'required|string|max:64',
            'coordinator_contact_number' => 'nullable|string|max:25',
            'ojt_status' => ['required','string', Rule::in(['Ongoing','Completed','Pending'])],
            'remarks' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // personal_information
            $nextPerId = (int) (PersonalInformation::max('per_id') ?? 0) + 1;
            $pi = new PersonalInformation();
            $pi->per_id = $nextPerId;
            $pi->student_id = $validated['student_id'];
            $pi->fname = $validated['fname'];
            $pi->lname = $validated['lname'];
            $pi->age = $validated['age'];
            $pi->date_of_birth = $validated['date_of_birth'];
            $pi->gender = $validated['gender'];
            $pi->address = $validated['address'] ?? null;
            $pi->contact_number = $validated['contact_number'] ?? null;
            $pi->email = $validated['email'] ?? null;
            $pi->username = $validated['username'];
            $pi->password = $validated['password']; // note: schema limits to 40 chars
            $pi->person_contact = $validated['person_contact'] ?? null;
            $pi->person_contact_number = $validated['person_contact_number'] ?? null;
            $pi->save();

            // school_information
            $nextSchoolId = (int) (SchoolInformation::max('school_id') ?? 0) + 1;
            $si = new SchoolInformation();
            $si->school_id = $nextSchoolId;
            $si->student_id = $pi->student_id; // optional link
            $si->school_name = $validated['school_name'];
            $si->department = $validated['department'];
            $si->course = $validated['course'];
            $si->year_level = $validated['year_level'];
            $si->semester = $validated['semester'];
            $si->section = $validated['section'];
            $si->student_type = $validated['student_type'];
            $si->academic_year = $validated['academic_year'];
            $si->per_id = $nextPerId;
            $si->save();

            // ojt_infomation
            $nextOjtId = (int) (OjtInfomation::max('ojt_id') ?? 0) + 1;
            $oi = new OjtInfomation();
            $oi->ojt_id = $nextOjtId;
            $oi->student_id = $pi->student_id; // optional link
            $oi->assigned_office = ($validated['assigned_office'] === 'Other')
                ? ($validated['assigned_office_other'] ?? 'Other')
                : $validated['assigned_office'];
            $oi->required_ojt_hours = $validated['required_ojt_hours'];
            $oi->hours_rendered = $validated['hours_rendered'];
            $oi->ojt_start_date = $validated['ojt_start_date'];
            $oi->ojt_end_date = $validated['ojt_end_date'];
            $oi->supervisor_fname = $validated['supervisor_fname'];
            $oi->coordinator_fname = $validated['coordinator_fname'];
            $oi->coordinator_contact_number = $validated['coordinator_contact_number'] ?? null;
            $oi->skills_specialization = $validated['skills_specialization'];
            $oi->ojt_status = $validated['ojt_status'];
            $oi->remarks = $validated['remarks'] ?? null;
            $oi->register_at = now();
            $oi->school_id = $nextSchoolId;
            $oi->save();
        });

        return redirect()->route('students.personal.index')->with('status', 'Student added.');
    }

    // Delete School Information by school_id
    public function destroySchool($schoolId)
    {
        $school = SchoolInformation::where('school_id', $schoolId)->firstOrFail();
        $school->delete();
        return redirect()->route('students.school.index')->with('status', 'School record deleted.');
    }

    // Delete OJT Information by ojt_id
    public function destroyOjt($ojtId)
    {
        $ojt = OjtInfomation::where('ojt_id', $ojtId)->firstOrFail();
        $ojt->delete();
        return redirect()->route('students.ojt.index')->with('status', 'OJT record deleted.');
    }

    public function edit($perId)
    {
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        return view('students.personal_edit', compact('personal'));
    }

    public function update(Request $request, $perId)
    {
        $personal = PersonalInformation::findOrFail($perId);
        $validated = $request->validate([
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'email' => 'nullable|email|max:64',
            'contact_number' => 'nullable|string|max:64',
            'address' => 'nullable|string|max:64',
        ]);
        $personal->fill($validated);
        $personal->save();

        return redirect()->route('students.personal.index')->with('status', 'Student updated.');
    }

    public function destroy($perId)
    {
        $personal = PersonalInformation::findOrFail($perId);
        $personal->delete(); // Cascades via DB FKs down the chain
        return redirect()->route('students.personal.index')->with('status', 'Student deleted.');
    }
}
