<?php

namespace App\Http\Controllers;

use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    public function ojtIndex()
    {
        $q = trim((string) request('q', ''));
        $ojts = OjtInfomation::with(['schoolInformation.personalInformation', 'attendance'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('assigned_office', 'like', "%$q%")
                      ->orWhere('ojt_status', 'like', "%$q%")
                      ->orWhere('skills_specialization', 'like', "%$q%")
                      ->orWhereHas('schoolInformation.personalInformation', function ($p) use ($q) {
                          $p->where('student_id', 'like', "%$q%")
                            ->orWhere('fname', 'like', "%$q%")
                            ->orWhere('lname', 'like', "%$q%")
                            ->orWhere('email', 'like', "%$q%");
                      });
                });
            })
            ->orderByDesc('ojt_start_date')
            ->paginate(15)
            ->appends(['q' => $q]);
        return view('students.ojt', compact('ojts'));
    }

    public function personalIndex()
    {
        $q = trim((string) request('q', ''));
        $people = PersonalInformation::with(['schoolInformation.ojtInfomations'])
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
        return view('students.personal', compact('people'));
    }

    public function schoolIndex()
    {
        $q = trim((string) request('q', ''));
        $schools = SchoolInformation::with('personalInformation')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('school_name', 'like', "%$q%")
                      ->orWhere('department', 'like', "%$q%")
                      ->orWhere('course', 'like', "%$q%")
                      ->orWhere('year_level', 'like', "%$q%")
                      ->orWhere('semester', 'like', "%$q%")
                      ->orWhere('section', 'like', "%$q%")
                      ->orWhereHas('personalInformation', function ($p) use ($q) {
                          $p->where('student_id', 'like', "%$q%")
                            ->orWhere('fname', 'like', "%$q%")
                            ->orWhere('lname', 'like', "%$q%")
                            ->orWhere('email', 'like', "%$q%");
                      });
                });
            })
            ->orderBy('school_name')
            ->paginate(15)
            ->appends(['q' => $q]);
        return view('students.school', compact('schools'));
    }

    public function attendanceTodayIndex()
    {
        $today = now()->toDateString(); // Get current date
        $q = trim((string) request('q', ''));
        $records = Attendance::with(['ojtInfomation.schoolInformation.personalInformation'])
            ->whereDate('date', $today) // Filter by current date
            ->whereNotNull('time_in')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('assigned_office', 'like', "%$q%")
                      ->orWhere('ojt_status', 'like', "%$q%")
                      ->orWhereHas('ojtInfomation.schoolInformation.personalInformation', function ($p) use ($q) {
                          $p->where('student_id', 'like', "%$q%")
                            ->orWhere('fname', 'like', "%$q%")
                            ->orWhere('lname', 'like', "%$q%")
                            ->orWhere('email', 'like', "%$q%");
                      });
                });
            })
            ->orderByDesc('time_in')
            ->paginate(20)
            ->appends(['q' => $q]);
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

    public function storeAttendance(Request $request, $perId)
    {
        $personal = PersonalInformation::with('schoolInformation.ojtInfomations')->findOrFail($perId);
        $school = $personal->schoolInformation->first();
        if (!$school) {
            return back()->withErrors(['school' => 'No school information found for this student.']);
        }

        // Find latest OJT record under this student's school
        $ojt = $school->ojtInfomations->sortByDesc('ojt_start_date')->first();
        if (!$ojt) {
            return back()->withErrors(['ojt' => 'No OJT record found for this student.']);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'time_in' => 'nullable|date_format:H:i',
            'time_out' => 'nullable|date_format:H:i|after:time_in',
        ]);

        // Next attend_id (model uses non-incrementing key)
        $nextAttendId = ((int) (Attendance::max('attend_id') ?? 0)) + 1;

        Attendance::create([
            'attend_id' => $nextAttendId,
            'student_id' => $personal->student_id,
            'date' => $validated['date'],
            'time_in' => $validated['time_in'] ?? null,
            'time_out' => $validated['time_out'] ?? null,
            // ojt_status will be auto-computed in model booted()
            'assigned_office' => null, // will default from OJT in model if null
            'ojt_id' => $ojt->ojt_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('students.attendance.student', $perId)
            ->with('status', 'Attendance added.');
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
            'student_id' => ['required','string','max:64','regex:/^\d{4}-\d{4}$/','unique:personal_information,student_id'],
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'age' => 'required|integer|min:18', // 4th-year eligibility example: >=18
            'date_of_birth' => 'required|date',
            'gender' => ['required','string', Rule::in(['Male','Female','Other'])],
            'address' => 'nullable|string|max:64',
            'contact_number' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:64',
            'username' => 'required|string|max:40|unique:personal_information,username',
            'password' => ['required', 'string', 'min:8', 'max:40', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]).{8,}$/'],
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
        ], [
            'password.regex' => 'Password must contain at least 8 characters with uppercase, lowercase, number, and special character.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = Auth::user();
            
            // If a supervisor is creating the student, use the provided supervisor name
            // (they can set their preferred name in the form)
            if ($user->role && $user->role->slug === 'supervisor') {
                // Use the supervisor name from the form, but ensure it's valid
                if (empty($validated['supervisor_fname']) || !preg_match('/^[A-Za-z\s]{2,50}$/', $validated['supervisor_fname'])) {
                    $validated['supervisor_fname'] = 'Supervisor'; // Default fallback
                }
            }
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
        $personal = PersonalInformation::with('schoolInformation.ojtInfomations')->findOrFail($perId);
        $school = $personal->schoolInformation->first();
        $ojt = $school ? $school->ojtInfomations->sortByDesc('ojt_start_date')->first() : null;
        return view('students.personal_edit', compact('personal', 'school', 'ojt'));
    }

    public function update(Request $request, $perId)
    {
        $personal = PersonalInformation::findOrFail($perId);
        $validated = $request->validate([
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'age' => 'nullable|integer|min:0',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'email' => 'nullable|email|max:64',
            'contact_number' => 'nullable|string|max:64',
            'address' => 'nullable|string|max:64',
            'username' => 'nullable|string|max:40|unique:personal_information,username,'.$perId.',per_id',
            'person_contact' => 'nullable|string|max:64',
            'person_contact_number' => 'nullable|string|max:25',
            // remarks (optional) for completed OJT only
            'remarks' => 'nullable|string',

            // School (editable)
            'school_name' => 'nullable|string|max:64',
            'department' => 'nullable|string|max:64',
            'course' => 'nullable|string|max:64',
            'year_level' => 'nullable|string|max:40',
            'semester' => 'nullable|string|max:40',
            'section' => 'nullable|string|max:40',
            'student_type' => 'nullable|string|max:40',
            'academic_year' => 'nullable|string|max:40',

            // OJT (editable except hours_rendered & ojt_status)
            'assigned_office' => 'nullable|string|max:40',
            'assigned_office_other' => 'nullable|string|max:40|required_if:assigned_office,Other',
            'required_ojt_hours' => 'nullable|integer|min:0',
            'ojt_start_date' => 'nullable|date',
            'ojt_end_date' => 'nullable|date|after_or_equal:ojt_start_date',
            'supervisor_fname' => 'nullable|string|max:64',
            'coordinator_fname' => 'nullable|string|max:64',
            'coordinator_contact_number' => 'nullable|string|max:25',
            'skills_specialization' => 'nullable|string|max:40',
        ]);

        $personal->fname = $validated['fname'];
        $personal->lname = $validated['lname'];
        $personal->age = $validated['age'] ?? $personal->age;
        $personal->date_of_birth = $validated['date_of_birth'] ?? $personal->date_of_birth;
        $personal->gender = $validated['gender'] ?? $personal->gender;
        $personal->email = $validated['email'] ?? $personal->email;
        $personal->contact_number = $validated['contact_number'] ?? $personal->contact_number;
        $personal->address = $validated['address'] ?? $personal->address;
        $personal->username = $validated['username'] ?? $personal->username;
        $personal->person_contact = $validated['person_contact'] ?? $personal->person_contact;
        $personal->person_contact_number = $validated['person_contact_number'] ?? $personal->person_contact_number;
        $personal->save();

        // Update School (if exists)
        $school = SchoolInformation::where('per_id', $perId)->first();
        if ($school) {
            $school->school_name = $validated['school_name'] ?? $school->school_name;
            $school->department = $validated['department'] ?? $school->department;
            $school->course = $validated['course'] ?? $school->course;
            $school->year_level = $validated['year_level'] ?? $school->year_level;
            $school->semester = $validated['semester'] ?? $school->semester;
            $school->section = $validated['section'] ?? $school->section;
            $school->student_type = $validated['student_type'] ?? $school->student_type;
            $school->academic_year = $validated['academic_year'] ?? $school->academic_year;
            $school->save();

            // Update latest OJT (if exists)
            $ojt = OjtInfomation::where('school_id', $school->school_id)
                ->orderByDesc('ojt_start_date')
                ->first();
            if ($ojt) {
                if (array_key_exists('assigned_office', $validated)) {
                    $ojt->assigned_office = ($validated['assigned_office'] === 'Other')
                        ? ($validated['assigned_office_other'] ?? $ojt->assigned_office)
                        : ($validated['assigned_office'] ?: $ojt->assigned_office);
                }
                if (array_key_exists('required_ojt_hours', $validated) && $validated['required_ojt_hours'] !== null) {
                    $ojt->required_ojt_hours = $validated['required_ojt_hours'];
                }
                if (!empty($validated['ojt_start_date'])) {
                    $ojt->ojt_start_date = $validated['ojt_start_date'];
                }
                if (!empty($validated['ojt_end_date'])) {
                    $ojt->ojt_end_date = $validated['ojt_end_date'];
                }
                if (array_key_exists('supervisor_fname', $validated)) {
                    $ojt->supervisor_fname = $validated['supervisor_fname'] ?? $ojt->supervisor_fname;
                }
                if (array_key_exists('coordinator_fname', $validated)) {
                    $ojt->coordinator_fname = $validated['coordinator_fname'] ?? $ojt->coordinator_fname;
                }
                if (array_key_exists('coordinator_contact_number', $validated)) {
                    $ojt->coordinator_contact_number = $validated['coordinator_contact_number'] ?? $ojt->coordinator_contact_number;
                }
                if (array_key_exists('skills_specialization', $validated)) {
                    $ojt->skills_specialization = $validated['skills_specialization'] ?? $ojt->skills_specialization;
                }
                // Remarks only if completed
                if ($ojt->ojt_status === 'Completed' && array_key_exists('remarks', $validated)) {
                    $ojt->remarks = $validated['remarks'];
                }
                // Do not touch hours_rendered or ojt_status (auto-managed)
                $ojt->save();
            }
        }

        return redirect()->route('students.personal.index')->with('status', 'Student updated.');
    }

    public function destroy($perId)
    {
        $personal = PersonalInformation::findOrFail($perId);
        $personal->delete(); // Cascades via DB FKs down the chain
        return redirect()->route('students.personal.index')->with('status', 'Student deleted.');
    }

    /**
     * Update OJT status
     */
    public function updateOJTStatus(Request $request, $ojtId)
    {
        $request->validate([
            'status' => 'required|in:Pending,Ongoing,Completed'
        ]);

        $updated = DB::table('ojt_infomation')
            ->where('ojt_id', $ojtId)
            ->update([
                'ojt_status' => $request->status,
                'updated_at' => now()
            ]);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'OJT record not found'], 404);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'OJT status updated successfully!',
                'status' => $request->status
            ]);
        }

        return redirect()->route('students.ojt.index')->with('status', 'OJT status updated successfully!');
    }
}
