<?php

namespace App\Http\Controllers;

use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\Attendance;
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
            'student_id' => 'required|string|max:64|unique:personal_information,student_id',
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'email' => 'nullable|email|max:64',
            'contact_number' => 'nullable|string|max:64',
            'address' => 'nullable|string|max:64',
        ]);

        $nextPerId = (int) (PersonalInformation::max('per_id') ?? 0) + 1;

        $pi = new PersonalInformation();
        $pi->per_id = $nextPerId;
        $pi->student_id = $validated['student_id'];
        $pi->fname = $validated['fname'];
        $pi->lname = $validated['lname'];
        $pi->email = $validated['email'] ?? null;
        $pi->contact_number = $validated['contact_number'] ?? null;
        $pi->address = $validated['address'] ?? null;
        $pi->save();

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
        return view('students.personal', compact('personal'));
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

        return redirect()->route('students.index')->with('status', 'Student updated.');
    }

    public function destroy($perId)
    {
        $personal = PersonalInformation::findOrFail($perId);
        $personal->delete(); // Cascades via DB FKs down the chain
        return redirect()->route('students.index')->with('status', 'Student deleted.');
    }
}
