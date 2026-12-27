<?php

namespace App\Http\Controllers;

use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;
use App\Models\User;
use App\Models\Role;
use App\Models\Office;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    private function deleteStudentRecord(PersonalInformation $personal): void
    {
        OjtInfomation::where('student_id', $personal->student_id)
            ->pluck('memo_attachment_path')
            ->filter()
            ->each(fn ($path) => Storage::disk('public')->delete($path));

        if ($personal->email) {
            $studentRole = Role::where('slug', 'ojt_student')->first();
            if ($studentRole) {
                User::where('email', $personal->email)
                    ->where('role_id', $studentRole->id)
                    ->delete();
            }
        }

        $personal->delete();
    }

    private function resolveAssignedOfficeValue(array $validated): ?string
    {
        if (!array_key_exists('assigned_office', $validated)) {
            return null;
        }

        if (($validated['assigned_office'] ?? null) === 'Other') {
            return $validated['assigned_office_other'] ?? 'Other';
        }

        return $validated['assigned_office'] ?? null;
    }

    private function resolveHteAdminName(?string $assignedOffice, ?string $submittedHteAdmin = null): ?string
    {
        $normalizedOffice = trim((string) $assignedOffice);

        if ($normalizedOffice !== '' && !in_array($normalizedOffice, ['Other', 'Not Assigned', 'To be assigned by Admin'], true)) {
            $office = Office::with('createdByHteAdmin')
                ->where('name', $normalizedOffice)
                ->first();

            if ($office?->createdByHteAdmin?->name) {
                return $office->createdByHteAdmin->name;
            }
        }

        $submitted = trim((string) $submittedHteAdmin);

        return $submitted !== '' ? $submitted : null;
    }

    private function buildStudentUsername(string $firstName, string $lastName): string
    {
        $firstName = strtolower(trim($firstName));
        $lastName = strtolower(trim($lastName));

        $firstName = preg_replace('/[^a-z0-9]/', '', $firstName);
        $lastName = preg_replace('/[^a-z0-9]/', '', $lastName);

        return $firstName . $lastName;
    }

    private function storeMemoAttachment(?\Illuminate\Http\UploadedFile $file, ?string $existingPath = null): array
    {
        if (!$file) {
            return [
                'path' => $existingPath,
                'name' => $existingPath ? basename($existingPath) : null,
            ];
        }

        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        $storedPath = $file->store('student-memos', 'public');

        return [
            'path' => $storedPath,
            'name' => $file->getClientOriginalName(),
        ];
    }

    public function ojtIndex()
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $q = trim((string) request('q', ''));
        $office = trim((string) request('office', ''));
        $status = trim((string) request('status', ''));
        $supervisor = trim((string) request('supervisor', ''));
        $hteAdmin = trim((string) request('hte_admin', ''));

        $query = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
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
            ->when($office !== '', fn ($query) => $query->where('assigned_office', $office))
            ->when($status !== '', fn ($query) => $query->where('ojt_status', $status))
            ->when($supervisor !== '', fn ($query) => $query->where('company_institution', $supervisor))
            ->when($hteAdmin !== '', fn ($query) => $query->where('hte_admin_fname', $hteAdmin));

        // HTE Admin can only see OJT records for students assigned to them
        if ($currentUser && $currentUser->isHteAdmin()) {
            $query->where('hte_admin_fname', $currentUser->name);
        }

        // Supervisor can only see OJT records for their assigned students
        if ($currentUser && $currentUser->isSupervisor()) {
            $query->where('company_institution', $currentUser->name);
        }

        $filterQuery = clone $query;

        $ojts = $query->orderByDesc('created_at')
            ->paginate(15)
            ->appends(request()->query());

        // Calculate real-time statistics for total students
        $totalStudentsQuery = PersonalInformation::query();
        $assignedStudentIds = collect();

        // HTE Admin can only see their assigned students
        if ($currentUser && $currentUser->isHteAdmin()) {
            $assignedStudentIds = DB::table('ojt_infomation')
                ->where('hte_admin_fname', $currentUser->name)
                ->pluck('student_id');
            $totalStudentsQuery->whereIn('student_id', $assignedStudentIds);
        }

        // Supervisor can only see their assigned students
        if ($currentUser && $currentUser->isSupervisor()) {
            $assignedStudentIds = DB::table('ojt_infomation')
                ->where('company_institution', $currentUser->name)
                ->pluck('student_id');
            $totalStudentsQuery->whereIn('student_id', $assignedStudentIds);
        }

        $totalStudents = $totalStudentsQuery->count();

        $filterOptions = [
            'offices' => (clone $filterQuery)->select('assigned_office')->distinct()->orderBy('assigned_office')->pluck('assigned_office')->filter()->values(),
            'statuses' => (clone $filterQuery)->select('ojt_status')->distinct()->orderBy('ojt_status')->pluck('ojt_status')->filter()->values(),
            'supervisors' => (clone $filterQuery)->select('company_institution')->distinct()->orderBy('company_institution')->pluck('company_institution')->filter()->values(),
            'hte_admins' => (clone $filterQuery)->select('hte_admin_fname')->distinct()->orderBy('hte_admin_fname')->pluck('hte_admin_fname')->filter()->values(),
        ];

        return view('students.ojt', compact('ojts', 'totalStudents', 'filterOptions'));
    }

    public function personalIndex()
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $q = trim((string) request('q', ''));
        $gender = trim((string) request('gender', ''));
        $yearLevel = trim((string) request('year_level', ''));
        $studentType = trim((string) request('student_type', ''));
        $ojtStatus = trim((string) request('ojt_status', ''));
        $assignedStudentIds = collect();

        // Build base query
        $query = PersonalInformation::with(['schoolInformation.ojtInfomation'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_id', 'like', "%$q%")
                      ->orWhere('fname', 'like', "%$q%")
                      ->orWhere('lname', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
                });
            })
            ->when($gender !== '', fn ($query) => $query->where('gender', $gender))
            ->when($yearLevel !== '', fn ($query) => $query->whereHas('schoolInformation', fn ($schoolQuery) => $schoolQuery->where('year_level', $yearLevel)))
            ->when($studentType !== '', fn ($query) => $query->whereHas('schoolInformation', fn ($schoolQuery) => $schoolQuery->where('student_type', $studentType)))
            ->when($ojtStatus !== '', fn ($query) => $query->whereHas('schoolInformation.ojtInfomation', fn ($ojtQuery) => $ojtQuery->where('ojt_status', $ojtStatus)));

        // HTE Admin can only see students assigned to them
        if ($currentUser && $currentUser->isHteAdmin()) {
            $assignedStudentIds = DB::table('ojt_infomation')
                ->where('hte_admin_fname', $currentUser->name)
                ->pluck('student_id');

            $query->whereIn('student_id', $assignedStudentIds);
        }

        // Supervisor can only see their assigned students
        if ($currentUser && $currentUser->isSupervisor()) {
            $assignedStudentIds = DB::table('ojt_infomation')
                ->where('company_institution', $currentUser->name)
                ->pluck('student_id');

            $query->whereIn('student_id', $assignedStudentIds);
        }

        $filterQuery = clone $query;

        $sortBy = trim((string) request('sort_by', 'created_at'));
        $sortDir = trim((string) request('sort_dir', 'desc'));
        $allowedSorts = ['lname', 'fname', 'created_at', 'student_id'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        $people = $query->orderBy($sortBy, $sortDir)
            ->paginate(15)
            ->appends(request()->query());

        // Calculate real-time statistics for all students (not just current page)
        $statsQuery = PersonalInformation::with(['schoolInformation.ojtInfomation']);

        // HTE Admin can only see statistics for their assigned students
        if ($currentUser && $currentUser->isHteAdmin()) {
            $statsQuery->whereIn('student_id', $assignedStudentIds);
        }

        // Supervisor can only see statistics for their assigned students
        if ($currentUser && $currentUser->isSupervisor()) {
            $statsQuery->whereIn('student_id', $assignedStudentIds);
        }

        $allStudents = $statsQuery->get();

        $completeProfiles = 0;
        $pendingOJT = 0;
        $ongoingOJT = 0;
        $completedOJT = 0;

        foreach($allStudents as $student) {
            $hasBasicInfo = !empty($student->fname) && !empty($student->lname) && !empty($student->email) && !empty($student->contact_number);
            $hasSchoolInfo = $student->schoolInformation !== null;
            $hasOjtInfo = false;
            $studentCounted = false; // Flag to ensure each student is counted only once per status

            if ($hasSchoolInfo) {
                $school = $student->schoolInformation;
                if ($school->ojtInfomation->isNotEmpty()) {
                    $hasOjtInfo = true;

                    // Count OJT statuses - prioritize latest status per student
                    $latestOjt = $school->ojtInfomation->sortByDesc('ojt_start_date')->first();
                    if ($latestOjt && !$studentCounted) {
                        if ($latestOjt->ojt_status === 'Pending') {
                            $pendingOJT++;
                            $studentCounted = true;
                        } elseif ($latestOjt->ojt_status === 'Ongoing') {
                            $ongoingOJT++;
                            $studentCounted = true;
                        } elseif ($latestOjt->ojt_status === 'Completed') {
                            $completedOJT++;
                            $studentCounted = true;
                        }
                    }
                }
            }

            if ($hasBasicInfo && $hasSchoolInfo && $hasOjtInfo) {
                $completeProfiles++;
            }
        }

        $statistics = [
            'total' => $allStudents->count(),
            'completeProfiles' => $completeProfiles,
            'pendingOJT' => $pendingOJT,
            'ongoingOJT' => $ongoingOJT,
            'completedOJT' => $completedOJT
        ];

        $isScopedUser = ($currentUser && ($currentUser->isHteAdmin() || $currentUser->isSupervisor()));

        $filterOptions = [
            'genders' => (clone $filterQuery)->select('gender')->distinct()->orderBy('gender')->pluck('gender')->filter()->values(),
            'year_levels' => SchoolInformation::query()
                ->when($isScopedUser, function ($schoolQuery) use ($assignedStudentIds) {
                    $schoolQuery->whereIn('student_id', $assignedStudentIds);
                })
                ->select('year_level')->distinct()->orderBy('year_level')->pluck('year_level')->filter()->values(),
            'student_types' => SchoolInformation::query()
                ->when($isScopedUser, function ($schoolQuery) use ($assignedStudentIds) {
                    $schoolQuery->whereIn('student_id', $assignedStudentIds);
                })
                ->select('student_type')->distinct()->orderBy('student_type')->pluck('student_type')->filter()->values(),
            'ojt_statuses' => OjtInfomation::query()
                ->when($currentUser && $currentUser->isHteAdmin(), fn ($ojtQuery) => $ojtQuery->where('hte_admin_fname', $currentUser->name))
                ->when($currentUser && $currentUser->isSupervisor(), fn ($ojtQuery) => $ojtQuery->whereIn('student_id', $assignedStudentIds))
                ->select('ojt_status')->distinct()->orderBy('ojt_status')->pluck('ojt_status')->filter()->values(),
        ];

        return view('students.personal', compact('people', 'statistics', 'filterOptions'));
    }

    /**
     * Show the form for creating a new student
     */
    public function personalCreate()
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($currentUser->isSupervisor()) {
            abort(403, 'Supervisors are not allowed to add students.');
        }

        return view('students.personal_create');
    }

    public function schoolIndex()
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $q = trim((string) request('q', ''));
        $schoolName = trim((string) request('school_name', ''));
        $department = trim((string) request('department', ''));
        $yearLevel = trim((string) request('year_level', ''));
        $semester = trim((string) request('semester', ''));
        $assignedStudentIds = collect();

        $query = SchoolInformation::with('personalInformation')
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
            ->when($schoolName !== '', fn ($query) => $query->where('school_name', $schoolName))
            ->when($department !== '', fn ($query) => $query->where('department', $department))
            ->when($yearLevel !== '', fn ($query) => $query->where('year_level', $yearLevel))
            ->when($semester !== '', fn ($query) => $query->where('semester', $semester));

        // HTE Admin can only see school records for students assigned to them
        if ($currentUser && $currentUser->isHteAdmin()) {
            $assignedStudentIds = DB::table('ojt_infomation')
                ->where('hte_admin_fname', $currentUser->name)
                ->pluck('student_id');

            $query->whereHas('personalInformation', function($q) use ($assignedStudentIds) {
                $q->whereIn('student_id', $assignedStudentIds);
            });
        }

        // Supervisor can only see school records for their assigned students
        if ($currentUser && $currentUser->isSupervisor()) {
            $assignedStudentIds = DB::table('ojt_infomation')
                ->where('company_institution', $currentUser->name)
                ->pluck('student_id');

            $query->whereHas('personalInformation', function($q) use ($assignedStudentIds) {
                $q->whereIn('student_id', $assignedStudentIds);
            });
        }

        $filterQuery = clone $query;

        $schools = $query->orderByDesc('created_at')
            ->paginate(15)
            ->appends(request()->query());

        // Calculate real-time statistics for total students
        $totalStudentsQuery = PersonalInformation::query();

        // HTE Admin can only see their assigned students
        if ($currentUser && $currentUser->isHteAdmin()) {
            $totalStudentsQuery->whereIn('student_id', $assignedStudentIds);
        }

        // Supervisor can only see their assigned students
        if ($currentUser && $currentUser->isSupervisor()) {
            $totalStudentsQuery->whereIn('student_id', $assignedStudentIds);
        }

        $totalStudents = $totalStudentsQuery->count();

        $filterOptions = [
            'schools' => (clone $filterQuery)->select('school_name')->distinct()->orderBy('school_name')->pluck('school_name')->filter()->values(),
            'departments' => (clone $filterQuery)->select('department')->distinct()->orderBy('department')->pluck('department')->filter()->values(),
            'year_levels' => (clone $filterQuery)->select('year_level')->distinct()->orderBy('year_level')->pluck('year_level')->filter()->values(),
            'semesters' => (clone $filterQuery)->select('semester')->distinct()->orderBy('semester')->pluck('semester')->filter()->values(),
        ];

        return view('students.school', compact('schools', 'totalStudents', 'filterOptions'));
    }



    public function attendanceByStudent($perId)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Students can only view their own attendance
        if ($user->isOjtStudent()) {
            $personal = PersonalInformation::where('per_id', $perId)
                ->where('email', $user->email)
                ->firstOrFail();
        } else {
            $personal = PersonalInformation::findOrFail($perId);
        }

        $records = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
            ->whereHas('ojtInformation.schoolInformation', function ($q) use ($perId) {
                $q->where('per_id', $perId);
            })
            ->orderByDesc('date')
            ->paginate(30);
        return view('students.attendance_student', compact('records', 'personal'));
    }

    public function storeAttendance(Request $request, $perId)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Students can only submit their own attendance
        if ($user->isOjtStudent()) {
            $personal = PersonalInformation::with('schoolInformation.ojtInfomation')
                ->where('per_id', $perId)
                ->where('email', $user->email)
                ->firstOrFail();
        } else {
            $personal = PersonalInformation::with('schoolInformation.ojtInfomation')->findOrFail($perId);
        }

        $school = $personal->schoolInformation;
        if (!$school) {
            return back()->withErrors(['school' => 'No school information found for this student.']);
        }

        // Find latest OJT record under this student's school
        $ojt = $school->ojtInfomation->sortByDesc('ojt_start_date')->first();
        if (!$ojt) {
            return back()->withErrors(['ojt' => 'No OJT record found for this student.']);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'session' => 'required|in:AM,PM',
            'action' => 'required|in:time_in,time_out',
            'time' => 'required|date_format:H:i',
        ]);

        // Automatically record to DTR
        $this->recordToDTR($personal->student_id, $ojt->ojt_id, $validated['date'], $validated['session'], $validated['action'], $validated['time']);

        // Also create/update legacy attendance record for backward compatibility
        $this->createOrUpdateAttendance($personal->student_id, $ojt->ojt_id, $validated['date'], $validated['session'], $validated['action'], $validated['time']);

        $actionText = $validated['session'] . ' ' . ucfirst(str_replace('_', ' ', $validated['action']));
        return redirect()->route('students.attendance.student', $perId)
            ->with('status', $actionText . ' recorded successfully at ' . \Carbon\Carbon::parse($validated['time'])->format('g:i A'));
    }

    /**
     * Record attendance directly to DTR system
     */
    private function recordToDTR($studentId, $ojtId, $date, $session, $action, $time)
    {
        $fieldName = strtolower($session) . '_' . $action;
        $fullDateTime = $date . ' ' . $time . ':00';

        // Get or create DTR record for the date
        $dtr = DailyTimeRecord::updateOrCreate(
            [
                'student_id' => $studentId,
                'date' => $date
            ],
            [
                'ojt_id' => $ojtId,
                $fieldName => $fullDateTime
            ]
        );

        return $dtr;
    }

    /**
     * Create or update legacy attendance record for backward compatibility
     */
    private function createOrUpdateAttendance($studentId, $ojtId, $date, $session, $action, $time)
    {
        // Check if attendance record exists for this date
        $attendance = DailyTimeRecord::where('student_id', $studentId)
            ->where('date', $date)
            ->first();

        if ($attendance) {
            // Update existing record
            if ($session === 'AM' && $action === 'time_in') {
                $attendance->am_time_in = $time;
            } elseif ($session === 'PM' && $action === 'time_out') {
                $attendance->pm_time_out = $time;
            }
            $attendance->save();
        } else {
            // Create new attendance record
            $attendanceData = [
                'student_id' => $studentId,
                'date' => $date,
                'ojt_id' => $ojtId,
            ];

            if ($session === 'AM' && $action === 'time_in') {
                $attendanceData['am_time_in'] = $time;
            } elseif ($session === 'PM' && $action === 'time_out') {
                $attendanceData['pm_time_out'] = $time;
            }

            DailyTimeRecord::create($attendanceData);
        }
    }

    public function createOjt($perId)
    {
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        return view('students.ojt', compact('personal'));
    }

    public function storeOjt(Request $request, $perId)
    {
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        $school = $personal->schoolInformation;

        if (!$school) {
            return back()->withErrors(['school' => 'No school information found for this student.']);
        }

        $validated = $request->validate([
            'assigned_office' => 'required|string|max:40',
            'required_ojt_hours' => 'required|integer|min:0',
            'hours_rendered' => 'nullable|integer|min:0',
            'ojt_start_date' => 'required|date|after_or_equal:today',
            'ojt_end_date' => 'nullable|date|after_or_equal:ojt_start_date',
            'supervisor_fname' => 'nullable|string|max:64',
            'coordinator_fname' => 'nullable|string|max:64',
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'skills_specialization' => 'nullable|string|max:40',
            'ojt_status' => 'required|string|max:40',
        ]);

        $existingOjt = OjtInfomation::where('school_id', $school->school_id)->exists();
        if ($existingOjt) {
            return redirect()->route('students.ojt.index')->with('error', 'This student already has an OJT record. Edit the existing OJT information instead of adding a duplicate.');
        }

        $nextId = ((int) (OjtInfomation::max('ojt_id') ?? 0)) + 1;

        OjtInfomation::create(array_merge($validated, [
            'ojt_id' => $nextId,
            'student_id' => $personal->student_id,
            'register_at' => now(),
            'school_id' => $school->school_id,
        ]));

        return redirect()->route('students.ojt.index')->with('status', 'OJT added.');
    }



    public function personalStore(Request $request)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        if ($currentUser->isSupervisor()) {
            abort(403, 'Supervisors are not allowed to add students.');
        }

        Log::info('Student Creation Attempt', [
            'user_id' => Auth::id(),
            'role' => $currentUser->role->slug ?? 'unknown',
            'request_data' => $request->except(['password', 'password_confirmation'])
        ]);

        $validated = $request->validate([
            // personal_information
            'student_id' => ['required','string','max:64','regex:/^\d{4}-\d{4}$/','unique:personal_information,student_id'],
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'age' => 'required|integer|min:16|max:65', // Age range validation
            'date_of_birth' => 'required|date',
            'gender' => ['required','string', Rule::in(['Male','Female','Other'])],
            'address' => 'nullable|string|max:64',
            'contact_number' => 'nullable|string|max:64',
            'email' => ['nullable','email','max:64','unique:users,email'],
            'person_contact' => 'nullable|string|max:64',
            'person_contact_number' => 'nullable|string|max:25',

            // school_information
            'school_name' => 'required|string|max:64',
            'department' => 'required|string|max:64',
            'course' => 'required|string|max:64',
            'year_level' => ['required','string', Rule::in(['4th Year'])],
            'semester' => ['required','string', Rule::in(['1st Sem','2nd Sem'])],
            'section' => 'required|string|max:40',
            'student_type' => 'required|string|max:40',
            'academic_year' => 'required|string|max:40',

            // ojt_infomation
            'assigned_office' => 'required|string|max:40',
            'assigned_office_other' => 'nullable|string|max:40|required_if:assigned_office,Other',
            'skills_specialization' => 'required|string|max:40',
            'required_ojt_hours' => 'required|integer|min:0',
            'hours_rendered' => 'required|integer|min:0',
            'ojt_start_date' => 'required|date|after_or_equal:today',
            'ojt_end_date' => 'required|date|after_or_equal:ojt_start_date',
            'hte_name' => 'required|string|max:100',
            'supervisor_fname' => ['required','string','max:64','regex:/^[A-Za-z0-9\s\.\-\,]+$/'],
            'coordinator_fname' => ['required','string','max:64','regex:/^[A-Za-z0-9\s\.\-\,]+$/'],
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'ojt_status' => ['required','string', Rule::in(['Ongoing','Completed','Pending'])],
            'hte_admin_fname' => 'nullable|string|max:100',
            'memo_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ], [
            'student_id.unique' => 'This student ID already exists. Please use a different student ID.',
            'student_id.regex' => 'Student ID must use the format YYYY-NNNN, for example 2024-0001.',
            'email.unique' => 'This email address is already in use.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                /** @var User|null $user */
                $user = Auth::user();
                $assignedOffice = $this->resolveAssignedOfficeValue($validated);
                $hteAdminName = $this->resolveHteAdminName($assignedOffice, $validated['hte_admin_fname'] ?? null);
                $memoAttachment = $this->storeMemoAttachment($request->file('memo_attachment'));

            // If a supervisor is creating the student, use the provided supervisor name
            // (they can set their preferred name in the form)
            if ($user->role && $user->role->slug === 'supervisor') {
                // Use the supervisor name from the form, but ensure it's valid
                if (empty($validated['supervisor_fname'])) {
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
            $pi->username = ''; // Will be set by createStudentUserAccount
            $pi->password = ''; // Will be set by createStudentUserAccount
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
            $oi->assigned_office = $assignedOffice;
            $oi->required_ojt_hours = $validated['required_ojt_hours'];
            $oi->hours_rendered = $validated['hours_rendered'];
            $oi->ojt_start_date = $validated['ojt_start_date'];
            $oi->ojt_end_date = $validated['ojt_end_date'];
            $oi->hte_name = $validated['hte_name'];
            $oi->supervisor_fname = $validated['supervisor_fname'];
            $oi->coordinator_fname = $validated['coordinator_fname'];
            $oi->hte_admin_fname = $hteAdminName;
            $oi->coordinator_contact_number = $validated['coordinator_contact_number'] ?? null;
            $oi->skills_specialization = $validated['skills_specialization'];
            $oi->ojt_status = $validated['ojt_status'];
            $oi->memo_attachment_path = $memoAttachment['path'];
            $oi->memo_attachment_name = $memoAttachment['name'];
            $oi->register_at = now();
            $oi->school_id = $nextSchoolId;
            $oi->save();

                // Create user account with default credentials
                $this->createStudentUserAccount($pi);
            });

            return redirect()->route('students.personal.index')->with('status', 'Student added.');
        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Student Creation Query Error', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            // Check if it's a duplicate email error
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'users_email_unique') !== false) {
                return back()->withInput()->withErrors(['email' => 'This email address is already registered in the system. Please use a different email.']);
            }
            return back()->withInput()->with('error', 'We could not save the student record. Please try again.');
        } catch (\Exception $e) {
            Log::error('Student Creation General Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withInput()->with('error', 'We could not complete the request. Please try again.');
        }
    }

    // Delete School Information by school_id
    public function destroySchool($schoolId)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $school = SchoolInformation::where('school_id', $schoolId)->firstOrFail();

        // Only Coordinators and Super Admins can delete school records
        // HTE Admins and Supervisors are NOT allowed
        if ($currentUser && ($currentUser->isHteAdmin() || $currentUser->isSupervisor())) {
            return redirect()->route('students.school.index')
                ->with('error', 'You do not have permission to delete school records. Only coordinators and super admins can delete student data.');
        }

        $personal = PersonalInformation::findOrFail($school->per_id);
        $this->deleteStudentRecord($personal);

        return redirect()->route('students.school.index')->with('status', 'Student and all related records deleted successfully.');
    }

    // Delete OJT Information by ojt_id
    public function destroyOjt($ojtId)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $ojt = OjtInfomation::where('ojt_id', $ojtId)->firstOrFail();

        // Only Coordinators and Super Admins can delete OJT records
        // HTE Admins and Supervisors are NOT allowed
        if ($currentUser && ($currentUser->isHteAdmin() || $currentUser->isSupervisor())) {
            return redirect()->route('students.ojt.index')
                ->with('error', 'You do not have permission to delete OJT records. Only coordinators and super admins can delete student data.');
        }

        $school = SchoolInformation::where('school_id', $ojt->school_id)->firstOrFail();
        $personal = PersonalInformation::findOrFail($school->per_id);
        $this->deleteStudentRecord($personal);

        return redirect()->route('students.ojt.index')->with('status', 'Student and all related records deleted successfully.');
    }

    public function edit($perId)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $personal = PersonalInformation::with('schoolInformation.ojtInfomation')->findOrFail($perId);

        // HTE Admin can only edit students assigned to them
        if ($currentUser && $currentUser->isHteAdmin()) {
            $isAssigned = DB::table('ojt_infomation')
                ->where('hte_admin_fname', $currentUser->name)
                ->where('student_id', $personal->student_id)
                ->exists();

            if (!$isAssigned) {
                abort(404, 'Student not found or you do not have permission to edit this student');
            }
        }

        $school = $personal->schoolInformation;
        $ojt = $school && $school->ojtInfomation ? $school->ojtInfomation->sortByDesc('ojt_start_date')->first() : null;

        // Get HTE Admins for assignment
        $hteAdmins = \App\Models\User::whereHas('role', function($q) {
            $q->where('slug', 'hte_admin');
        })
        ->where(function ($query) use ($ojt) {
            $query->where('is_active', true);

            if (!empty(optional($ojt)->hte_admin_fname)) {
                $query->orWhere('name', optional($ojt)->hte_admin_fname);
            }
        })
        ->orderBy('name')
        ->get();

        // Get supervisors scoped to the current HTE admin (or all if super admin)
        $supervisors = \App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'supervisor'))
            ->where('is_active', true)
            ->when($currentUser->isHteAdmin(), fn($q) => $q->where('created_by_hte_admin_id', $currentUser->id))
            ->orderBy('name')
            ->get();

        return view('students.personal_edit', compact('personal', 'school', 'ojt', 'hteAdmins', 'supervisors'));
    }

    public function update(Request $request, $perId)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $personal = PersonalInformation::findOrFail($perId);

        // HTE Admin can only update students assigned to them
        if ($currentUser && $currentUser->isHteAdmin()) {
            $isAssigned = DB::table('ojt_infomation')
                ->where('hte_admin_fname', $currentUser->name)
                ->where('student_id', $personal->student_id)
                ->exists();

            if (!$isAssigned) {
                abort(404, 'Student not found or you do not have permission to update this student');
            }
        }
        $validated = $request->validate([
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'age' => 'nullable|integer|min:0',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'email' => 'nullable|email|max:64',
            'contact_number' => 'nullable|string|max:64',
            'address' => 'nullable|string|max:64',
            'person_contact' => 'nullable|string|max:64',
            'person_contact_number' => 'nullable|string|max:25',

            // School (editable)
            'school_name' => 'nullable|string|max:64',
            'department' => 'nullable|string|max:64',
            'course' => 'nullable|string|max:64',
            'year_level' => 'nullable|string|in:4th Year',
            'semester' => 'nullable|string|in:1st Sem,2nd Sem',
            'section' => 'nullable|string|max:40',
            'student_type' => 'nullable|string|max:40',
            'academic_year' => 'nullable|string|max:40',

            // OJT (editable except hours_rendered)
            'assigned_office' => 'nullable|string|max:40',
            'assigned_office_other' => 'nullable|string|max:40|required_if:assigned_office,Other',
            'required_ojt_hours' => 'nullable|integer|min:0',
            'ojt_start_date' => 'nullable|date',
            'ojt_end_date' => 'nullable|date|after_or_equal:ojt_start_date',
            'ojt_status' => 'nullable|string|in:Pending,Ongoing,Completed',
            'hte_admin_fname' => 'nullable|string|max:100',
            'hte_name' => 'nullable|string|max:100',
            'supervisor_fname' => ['nullable','string','max:64','regex:/^[A-Za-z\s]{2,50}$/'],
            'coordinator_fname' => ['nullable','string','max:64','regex:/^[A-Za-z\s]{2,50}$/'],
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'skills_specialization' => 'nullable|string|max:40',
            'memo_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        // Custom validation for OJT dates
        if (!empty($validated['ojt_start_date']) && !empty($validated['ojt_end_date'])) {
            if (strtotime($validated['ojt_end_date']) < strtotime($validated['ojt_start_date'])) {
                return back()->withErrors(['ojt_end_date' => 'OJT End Date must be after or equal to OJT Start Date.'])->withInput();
            }
        }

        $assignedOfficeValue = $this->resolveAssignedOfficeValue($validated);
        $resolvedHteAdminName = $this->resolveHteAdminName($assignedOfficeValue, $validated['hte_admin_fname'] ?? null);

        $personal->fname = $validated['fname'];
        $personal->lname = $validated['lname'];
        $personal->age = array_key_exists('age', $validated) ? $validated['age'] : $personal->age;
        $personal->date_of_birth = array_key_exists('date_of_birth', $validated) ? $validated['date_of_birth'] : $personal->date_of_birth;
        $personal->gender = array_key_exists('gender', $validated) ? $validated['gender'] : $personal->gender;
        $personal->email = array_key_exists('email', $validated) ? $validated['email'] : $personal->email;
        $personal->contact_number = array_key_exists('contact_number', $validated) ? $validated['contact_number'] : $personal->contact_number;
        $personal->address = array_key_exists('address', $validated) ? $validated['address'] : $personal->address;
        // Username is not editable from this form
        $personal->person_contact = array_key_exists('person_contact', $validated) ? $validated['person_contact'] : $personal->person_contact;
        $personal->person_contact_number = array_key_exists('person_contact_number', $validated) ? $validated['person_contact_number'] : $personal->person_contact_number;
        $personal->save();

        // Update or create School
        $school = SchoolInformation::firstOrNew(['per_id' => $perId]);
        if (!$school->exists) {
            $school->school_id = ((int) SchoolInformation::max('school_id') ?? 0) + 1;
            $school->student_id = $personal->student_id;
            $school->per_id = $perId;
            $school->year_level = '4th Year';
        }

        $school->school_name = array_key_exists('school_name', $validated) ? $validated['school_name'] : $school->school_name;
        $school->department = array_key_exists('department', $validated) ? $validated['department'] : $school->department;
        $school->course = array_key_exists('course', $validated) ? $validated['course'] : $school->course;
        $school->year_level = array_key_exists('year_level', $validated) ? $validated['year_level'] : ($school->year_level ?: '4th Year');
        $school->semester = array_key_exists('semester', $validated) ? $validated['semester'] : $school->semester;
        $school->section = array_key_exists('section', $validated) ? $validated['section'] : $school->section;
        $school->student_type = array_key_exists('student_type', $validated) ? $validated['student_type'] : $school->student_type;
        $school->academic_year = array_key_exists('academic_year', $validated) ? $validated['academic_year'] : $school->academic_year;
        $school->save();

        // Update latest OJT (if exists) or create new one
        $ojt = OjtInfomation::where('school_id', $school->school_id)
            ->orderByDesc('ojt_start_date')
            ->first();
        
        // If no OJT record exists and HTE admin is being assigned, create one
        if (!$ojt && !empty($resolvedHteAdminName)) {
            $nextOjtId = ((int) OjtInfomation::max('ojt_id') ?? 0) + 1;
            $ojt = new OjtInfomation();
            $ojt->ojt_id = $nextOjtId;
            $ojt->student_id = $personal->student_id;
            $ojt->school_id = $school->school_id;
            // Only Admin and HTE Admin can set assigned_office
            $ojt->assigned_office = ($currentUser->isAdmin() || $currentUser->isHteAdmin())
                ? ($assignedOfficeValue ?? 'Not Assigned')
                : 'Not Assigned';
            $ojt->required_ojt_hours = $validated['required_ojt_hours'] ?? 486;
            $ojt->hours_rendered = 0;
            $ojt->ojt_start_date = $validated['ojt_start_date'] ?? now();
            $ojt->ojt_end_date = $validated['ojt_end_date'] ?? now()->addMonths(3);
            $ojt->hte_admin_fname = $resolvedHteAdminName;
            $ojt->hte_name = $validated['hte_name'] ?? $resolvedHteAdminName;
            $ojt->supervisor_fname = $validated['supervisor_fname'] ?? 'Not Assigned';
            $ojt->coordinator_fname = $validated['coordinator_fname'] ?? 'Not Assigned';
            $ojt->coordinator_contact_number = $validated['coordinator_contact_number'] ?? null;
            $ojt->skills_specialization = $validated['skills_specialization'] ?? null;
            $ojt->ojt_status = $validated['ojt_status'] ?? 'Pending';
            $memoAttachment = $this->storeMemoAttachment($request->file('memo_attachment'));
            $ojt->memo_attachment_path = $memoAttachment['path'];
            $ojt->memo_attachment_name = $memoAttachment['name'];
            $ojt->register_at = now();
            $ojt->save();
            
            Log::info('Created new OJT record for student', [
                'student_id' => $personal->student_id,
                'ojt_id' => $ojt->ojt_id,
                'hte_admin' => $resolvedHteAdminName
            ]);
        } elseif ($ojt) {
            // Update existing OJT record
            // Only Admin and HTE Admin can modify assigned_office
            if (array_key_exists('assigned_office', $validated) && ($currentUser->isAdmin() || $currentUser->isHteAdmin())) {
                $ojt->assigned_office = $assignedOfficeValue ?: $ojt->assigned_office;
            }
            if (array_key_exists('required_ojt_hours', $validated) && $validated['required_ojt_hours'] !== null) {
                $ojt->required_ojt_hours = $validated['required_ojt_hours'];
            }
            if (array_key_exists('ojt_start_date', $validated)) {
                $ojt->ojt_start_date = !empty($validated['ojt_start_date']) ? $validated['ojt_start_date'] : $ojt->ojt_start_date;
            }
            if (array_key_exists('ojt_end_date', $validated)) {
                $ojt->ojt_end_date = !empty($validated['ojt_end_date']) ? $validated['ojt_end_date'] : $ojt->ojt_end_date;
            }
            if (array_key_exists('hte_admin_fname', $validated)) {
                $ojt->hte_admin_fname = $resolvedHteAdminName ?? $ojt->hte_admin_fname;
            }
            if (array_key_exists('hte_name', $validated)) {
                $ojt->hte_name = !empty($validated['hte_name']) ? $validated['hte_name'] : $ojt->hte_name;
            }
            if (array_key_exists('supervisor_fname', $validated)) {
                $ojt->supervisor_fname = !empty($validated['supervisor_fname']) ? $validated['supervisor_fname'] : $ojt->supervisor_fname;
            }
            if (array_key_exists('coordinator_fname', $validated)) {
                $ojt->coordinator_fname = !empty($validated['coordinator_fname']) ? $validated['coordinator_fname'] : $ojt->coordinator_fname;
            }
            if (array_key_exists('coordinator_contact_number', $validated)) {
                $ojt->coordinator_contact_number = !empty($validated['coordinator_contact_number']) ? $validated['coordinator_contact_number'] : $ojt->coordinator_contact_number;
            }
            if (array_key_exists('skills_specialization', $validated)) {
                $ojt->skills_specialization = !empty($validated['skills_specialization']) ? $validated['skills_specialization'] : $ojt->skills_specialization;
            }
            if (array_key_exists('ojt_status', $validated)) {
                $ojt->ojt_status = !empty($validated['ojt_status']) ? $validated['ojt_status'] : $ojt->ojt_status;
            }
            if ($request->hasFile('memo_attachment')) {
                $memoAttachment = $this->storeMemoAttachment($request->file('memo_attachment'), $ojt->memo_attachment_path);
                $ojt->memo_attachment_path = $memoAttachment['path'];
                $ojt->memo_attachment_name = $memoAttachment['name'];
            }
            // Remarks are no longer editable from this form
            // Do not touch hours_rendered (auto-managed)
            $ojt->save();
        }

        return redirect()->route('students.personal.index')->with('status', 'Student updated.');
    }

    public function destroy($perId)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $personal = PersonalInformation::findOrFail($perId);

        // Only Coordinators and Super Admins can delete students
        // HTE Admins and Supervisors are NOT allowed to delete students
        if ($currentUser && ($currentUser->isHteAdmin() || $currentUser->isSupervisor())) {
            return redirect()->route('students.personal.index')
                ->with('error', 'You do not have permission to delete students. Only coordinators and super admins can delete students.');
        }

        $this->deleteStudentRecord($personal);
        return redirect()->route('students.personal.index')->with('status', 'Student and associated account deleted successfully.');
    }

    /**
     * Update OJT status
     */
    public function updateOJTStatus(Request $request, $ojtId)
    {
        try {
            /** @var User|null $currentUser */
            $currentUser = Auth::user();
            Log::info('OJT Status Update Request', [
                'ojt_id' => $ojtId,
                'request_data' => $request->all(),
                'user_id' => Auth::id(),
                'user_role' => $currentUser?->role?->slug ?? 'unknown'
            ]);

            $request->validate([
                'status' => 'required|in:Pending,Ongoing,Completed'
            ]);

            $ojt = OjtInfomation::where('ojt_id', $ojtId)->first();

            if (!$ojt) {
                Log::warning('OJT record not found', ['ojt_id' => $ojtId]);
                return response()->json(['success' => false, 'message' => 'OJT record not found'], 404);
            }

            $requestedStatus = $request->status;
            $oldStatus = $ojt->ojt_status;

            Log::info('OJT Status Change', [
                'ojt_id' => $ojtId,
                'old_status' => $oldStatus,
                'new_status' => $requestedStatus
            ]);

            // Update the status using Eloquent model with manual override flag
            $ojt->ojt_status = $requestedStatus;
            $ojt->manual_status_override = true;
            $ojt->status_last_modified = now();
            $ojt->status_modified_by = Auth::id();
            $ojt->updated_at = now();
            $saved = $ojt->save();

            if (!$saved) {
                Log::error('Failed to save OJT status', ['ojt_id' => $ojtId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update OJT status'
                ], 500);
            }

            // Verify the update by re-fetching the record
            $updatedOjt = OjtInfomation::where('ojt_id', $ojtId)->first();

            Log::info('OJT Status Update Success', [
                'ojt_id' => $ojtId,
                'old_status' => $oldStatus,
                'requested_status' => $requestedStatus,
                'current_status' => $updatedOjt->ojt_status,
                'updated_at' => $updatedOjt->updated_at
            ]);

            if ($request->expectsJson()) {
                // Notify coordinator when status changes
                if ($oldStatus !== $requestedStatus && !empty($ojt->coordinator_fname)) {
                    $coordinator = User::where('name', $ojt->coordinator_fname)->first();
                    if ($coordinator) {
                        $coordinator->notify(new \App\Notifications\OjtNotification(
                            'OJT Status Updated',
                            "Student OJT status changed from {$oldStatus} to {$requestedStatus}.",
                            'info'
                        ));
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'OJT status updated successfully!',
                    'status' => $requestedStatus,
                    'old_status' => $oldStatus,
                    'current_status' => $updatedOjt->ojt_status
                ]);
            }

            return redirect()->route('students.ojt.index')->with('success', 'OJT status updated successfully!');

        } catch (\Exception $e) {
            Log::error('OJT Status Update Error', [
                'ojt_id' => $ojtId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not update the OJT status. Please try again.'
            ], 500);
        }
    }

    /**
     * Get suggested OJT status for a student
     */
    public function getSuggestedOJTStatus($ojtId)
    {
        $ojt = OjtInfomation::where('ojt_id', $ojtId)->first();

        if (!$ojt) {
            return response()->json(['error' => 'OJT record not found'], 404);
        }

        return response()->json([
            'current_status' => $ojt->ojt_status,
            'suggested_status' => $ojt->suggested_status,
            'needs_review' => $ojt->status_needs_review,
            'start_date' => $ojt->ojt_start_date?->format('Y-m-d'),
            'end_date' => $ojt->ojt_end_date?->format('Y-m-d'),
            'required_hours' => $ojt->required_ojt_hours,
            'rendered_hours' => $ojt->hours_rendered
        ]);
    }

    /**
     * Display DTR (Daily Time Record) for a student
     */
    public function dtrIndex($perId)
    {
        $personal = PersonalInformation::findOrFail($perId);

        // Get DTR records for the student
        $records = DB::table('daily_time_records')
            ->where('student_id', $personal->student_id)
            ->orderByDesc('date')
            ->paginate(20);

        return view('students.dtr', compact('personal', 'records'));
    }

    /**
     * Record quick time in/out for DTR
     */
    public function dtrRecord(Request $request, $perId)
    {
        $request->validate([
            'session' => 'required|in:AM,PM',
            'action' => 'required|in:time_in,time_out',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i'
        ]);

        $personal = PersonalInformation::findOrFail($perId);

        // Get OJT information
        $ojtInfo = OjtInfomation::where('student_id', $personal->student_id)
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        if (!$ojtInfo) {
            return redirect()->back()->withErrors(['ojt' => 'No OJT record found for this student.']);
        }

        // Use the same DTR recording method
        $dtr = $this->recordToDTR(
            $personal->student_id,
            $ojtInfo->ojt_id,
            $request->date,
            $request->session,
            $request->action,
            $request->time
        );

        // Also update legacy attendance for backward compatibility
        $this->createOrUpdateAttendance(
            $personal->student_id,
            $ojtInfo->ojt_id,
            $request->date,
            $request->session,
            $request->action,
            $request->time
        );

        $actionText = $request->session . ' ' . ucfirst(str_replace('_', ' ', $request->action));
        return redirect()->back()->with('status', $actionText . ' recorded successfully at ' . \Carbon\Carbon::parse($request->time)->format('g:i A'));
    }

    /**
     * Manual DTR entry
     */
    public function dtrManual(Request $request, $perId)
    {
        $request->validate([
            'date' => 'required|date',
            'am_time_in' => 'nullable|date_format:H:i',
            'am_time_out' => 'nullable|date_format:H:i|after:am_time_in',
            'pm_time_in' => 'nullable|date_format:H:i',
            'pm_time_out' => 'nullable|date_format:H:i|after:pm_time_in'
        ]);

        $personal = PersonalInformation::findOrFail($perId);
        $date = $request->date;

        // Check if record already exists
        $existingRecord = DailyTimeRecord::where('student_id', $personal->student_id)
            ->where('date', $date)
            ->first();

        if ($existingRecord) {
            return redirect()->back()->withErrors(['date' => 'DTR record for this date already exists. Use the edit function to modify it.']);
        }

        // Get OJT information
        $ojtInfo = OjtInfomation::where('student_id', $personal->student_id)
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        if (!$ojtInfo) {
            return redirect()->back()->withErrors(['ojt' => 'No OJT record found for this student.']);
        }

        // Prepare DTR data
        $dtrData = [
            'student_id' => $personal->student_id,
            'ojt_id' => $ojtInfo->ojt_id,
            'date' => $date,
        ];

        // Add time fields if provided
        if ($request->am_time_in) {
            $dtrData['am_time_in'] = $date . ' ' . $request->am_time_in . ':00';
        }
        if ($request->am_time_out) {
            $dtrData['am_time_out'] = $date . ' ' . $request->am_time_out . ':00';
        }
        if ($request->pm_time_in) {
            $dtrData['pm_time_in'] = $date . ' ' . $request->pm_time_in . ':00';
        }
        if ($request->pm_time_out) {
            $dtrData['pm_time_out'] = $date . ' ' . $request->pm_time_out . ':00';
        }

        // Create DTR record using the model (will auto-calculate statuses and hours)
        DailyTimeRecord::create($dtrData);

        return redirect()->back()->with('status', 'DTR record for ' . \Carbon\Carbon::parse($date)->format('M d, Y') . ' has been added successfully.');
    }

    /**
     * Print DTR report
     */
    public function dtrPrint($perId)
    {
        $personal = PersonalInformation::findOrFail($perId);

        // Get DTR records for the student
        $records = DB::table('daily_time_records')
            ->where('student_id', $personal->student_id)
            ->orderBy('date')
            ->get();

        // Get OJT information
        $ojtInfo = DB::table('ojt_infomation')
            ->where('student_id', $personal->student_id)
            ->first();

        // Group records by month and year
        $recordsByMonth = $records->groupBy(function($record) {
            return \Carbon\Carbon::parse($record->date)->format('Y-m');
        })->sortKeys();

        return view('students.dtr_print', compact('personal', 'recordsByMonth', 'ojtInfo'));
    }

    /**
     * Student Dashboard - Shows tasks and basic info
     */
    public function studentDashboard()
    {
        /** @var User|null $user */
        $user = Auth::user();
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            // Show debug information instead of logging out
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get student's tasks
        $tasks = Task::forStudent($student->student_id)
            ->orderBy('deadline', 'asc')
            ->limit(5)
            ->get();

        // Get task statistics
        $taskStats = [
            'total' => Task::forStudent($student->student_id)->count(),
            'assigned' => Task::forStudent($student->student_id)->where('status', 'Assigned')->count(),
            'in_progress' => Task::forStudent($student->student_id)->where('status', 'In Progress')->count(),
            'submitted' => Task::forStudent($student->student_id)->where('status', 'Submitted')->count(),
            'completed' => Task::forStudent($student->student_id)->where('status', 'Completed')->count(),
            'overdue' => Task::forStudent($student->student_id)->overdue()->count()
        ];

        // Get OJT information - prioritize Ongoing status, then most recent
        $ojt = OjtInfomation::where('student_id', $student->student_id)
            ->orderByRaw("CASE
                WHEN ojt_status = 'Ongoing' THEN 1
                WHEN ojt_status = 'Pending' THEN 2
                WHEN ojt_status = 'Completed' THEN 3
                ELSE 4
            END")
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        // Get today's attendance record
        $todayAttendance = DailyTimeRecord::where('student_id', $student->student_id)
            ->whereDate('date', today())
            ->first();

        // Get attendance statistics
        $attendanceSummary = DailyTimeRecord::getAttendanceSummary($student->student_id);
        $attendanceStats = [
            'present' => $attendanceSummary['present_days'] ?? 0,
            'late' => $attendanceSummary['late_days'] ?? 0,
            'absent' => $attendanceSummary['absent_days'] ?? 0,
            'total_hours' => $attendanceSummary['total_hours'] ?? 0,
            'average_hours' => $attendanceSummary['average_hours'] ?? 0,
            'attendance_rate' => $attendanceSummary['attendance_rate'] ?? 0
        ];

        // Get weekly hours data (last 4 weeks)
        $weeklyHours = [];
        for ($i = 3; $i >= 0; $i--) {
            $startOfWeek = now()->subWeeks($i)->startOfWeek();
            $endOfWeek = now()->subWeeks($i)->endOfWeek();

            $hours = DailyTimeRecord::where('student_id', $student->student_id)
                ->whereBetween('date', [$startOfWeek, $endOfWeek])
                ->sum('total_hours') ?? 0;

            $weeklyHours[] = round($hours, 1);
        }

        return view('ojt.dashboard', compact('student', 'tasks', 'taskStats', 'ojt', 'todayAttendance', 'attendanceStats', 'weeklyHours'));
    }

    /**
     * Student Tasks - Shows all tasks assigned to the student
     */
    public function studentTasks()
    {
        /** @var User|null $user */
        $user = Auth::user();
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. Please contact your administrator to link your account.'
            ]);
        }

        // Get all student's tasks
        $tasks = Task::forStudent($student->student_id)
            ->orderBy('deadline', 'asc')
            ->paginate(15);

        return view('ojt.tasks', compact('student', 'tasks'));
    }

    /**
     * Student Evaluation - View personal evaluation (READ ONLY)
     */
    public function studentEvaluation()
    {
        /** @var User|null $user */
        $user = Auth::user();
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. Please contact your administrator to link your account.'
            ]);
        }

        // Get OJT information
        $ojtInfo = OjtInfomation::where('student_id', $student->student_id)->first();

        // Get the latest submitted or approved evaluation
        $evaluation = null;
        if ($ojtInfo) {
            $evaluation = \App\Models\Evaluation::with('evaluator')
                ->where('student_id', $student->student_id)
                ->whereIn('status', ['submitted', 'approved'])
                ->orderBy('evaluation_date', 'desc')
                ->first();
        }

        return view('ojt.evaluation', compact('student', 'ojtInfo', 'evaluation'));
    }

    /**
     * Update Student Task - Allows students to update their task status and add notes
     */
    public function updateStudentTask(Request $request, $taskId)
    {
        /** @var User|null $user */
        $user = Auth::user();
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. Please contact your administrator to link your account.'
            ]);
        }

        $validated = $request->validate([
            'status' => 'required|in:Assigned,In Progress,Submitted',
            'student_notes' => 'nullable|string'
        ]);

        // Find the task and ensure it belongs to this student
        $task = Task::forStudent($student->student_id)->findOrFail($taskId);

        // Block status updates once deadline has passed
        if ($task->deadline && now()->gt(\Carbon\Carbon::parse($task->deadline))) {
            return redirect()->back()->with('error', 'Task can no longer be updated because the deadline has passed.');
        }

        $updateData = ['status' => $validated['status']];

        if (!empty($validated['student_notes'])) {
            $updateData['student_notes'] = $validated['student_notes'];
        }

        if ($validated['status'] === 'Submitted') {
            $updateData['submitted_at'] = now();
        }

        $task->update($updateData);

        return redirect()->back()->with('success', 'Task updated successfully.');
    }

    /**
     * Show student profile page
     */
    public function showProfile()
    {
        /** @var User|null $user */
        $user = Auth::user();
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. Please contact your administrator to link your account.'
            ]);
        }

        // Get school and OJT information
        $schoolInfo = SchoolInformation::where('per_id', $student->per_id)->first();
        $ojtInfo = OjtInfomation::whereHas('schoolInformation.personalInformation', function($query) use ($student) {
            $query->where('per_id', $student->per_id);
        })->first();

        return view('students.profile', compact('student', 'schoolInfo', 'ojtInfo', 'user'));
    }

    /**
     * Update student profile
     */
    public function updateProfile(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using the same shared lookup logic
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. Please contact your administrator to link your account.'
            ]);
        }

        $validated = $request->validate([
            'email' => ['required', 'email', Rule::unique('personal_information')->ignore($student->per_id, 'per_id')],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $student->update($validated);

        // Update user email if changed
        if ($user->email !== $validated['email']) {
            $user->update(['email' => $validated['email']]);
        }

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Change student password
     */
    public function changePassword(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Validate new password and confirmation only
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Update password
        $user->update([
            'password' => bcrypt($request->password),
        ]);

        // Mark password as changed
        $user->markPasswordChanged();

        return redirect()->route('ojt.dashboard')->with('success', 'Password changed successfully! You can now access all features.');
    }

    /**
     * Create user account for student with default credentials
     */
    private function createStudentUserAccount(PersonalInformation $student)
    {
        // Get student role
        $studentRole = Role::where('slug', 'ojt_student')->first();

        if (!$studentRole) {
            // Create student role if it doesn't exist
            $studentRole = Role::create([
                'name' => 'OJT Student',
                'slug' => 'ojt_student',
                'hierarchy_level' => 1, // Lowest level in hierarchy
                'permissions' => json_encode([
                    'view_own_profile',
                    'update_own_profile',
                    'view_own_tasks',
                    'update_own_tasks',
                    'view_own_attendance',
                    'record_attendance'
                ])
            ]);
        }

        // Username format: fname+lname (e.g., juandelacruz)
        $username = $this->buildStudentUsername($student->fname, $student->lname);

        // Email format: firstname.lastname@gmail.com (all lowercase)
        $defaultEmail = strtolower(trim($student->fname)) . '.' . strtolower(trim($student->lname)) . '@gmail.com';
        $defaultEmail = preg_replace('/\s+/', '', $defaultEmail);

        // Create user account
        $user = User::create([
            'name' => $student->fname . ' ' . $student->lname, // Display name
            'email' => $student->email ?: $defaultEmail,
            'password' => bcrypt('12345678'), // Default password
            'role_id' => $studentRole->id,
            'is_active' => true,
            'must_change_password' => true,
            'is_default_password' => true,
        ]);

        // Update student record with username for linking
        $student->update(['username' => $username]);

        return $user;
    }

    /**
     * Get authenticated student's personal information
     */
    private function getAuthenticatedStudent()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information based on email (primary)
        $student = PersonalInformation::where('email', $user->email)->first();

        // If not found by email, try by username (generated from name)
        if (!$student) {
            $nameParts = explode(' ', $user->name);
            if (count($nameParts) >= 2) {
                $firstName = $nameParts[0];
                $lastName = $nameParts[count($nameParts) - 1];
                $username = $this->buildStudentUsername($firstName, $lastName);
                $legacyUsername = strtolower(preg_replace('/[^a-z0-9]/', '-', trim($firstName))) . '.' . strtolower(preg_replace('/[^a-z0-9]/', '-', trim($lastName)));

                $student = PersonalInformation::where('username', $username)
                    ->orWhere('username', $legacyUsername)
                    ->first();
            }
        }

        // If still not found, try by name match
        if (!$student) {
            $student = PersonalInformation::where('fname', 'like', '%' . explode(' ', $user->name)[0] . '%')
                ->first();
        }

        return $student;
    }

    // ==========================================
    // STUDENT ATTENDANCE MANAGEMENT
    // ==========================================

    /**
     * Student Attendance - View personal attendance history
     */
    public function studentAttendance(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get OJT information - prioritize Ongoing status
        $ojtInfo = OjtInfomation::where('student_id', $student->student_id)
            ->orderByRaw("CASE
                WHEN ojt_status = 'Ongoing' THEN 1
                WHEN ojt_status = 'Pending' THEN 2
                WHEN ojt_status = 'Completed' THEN 3
                ELSE 4
            END")
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        // Build query with same structure as admin
        $query = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->select(
                'dtr.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'oi.assigned_office',
                'oi.company_institution as supervisor_fname',
                'oi.coordinator_fname',
                'oi.ojt_status'
            )
            ->where('dtr.student_id', $student->student_id);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('dtr.daily_status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('dtr.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('dtr.date', '<=', $request->date_to);
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'date');
        $sortOrder = $request->get('order', 'desc');

        switch ($sortBy) {
            case 'status':
                $query->orderBy('dtr.daily_status', $sortOrder);
                break;
            case 'hours':
                $query->orderBy('dtr.total_hours', $sortOrder);
                break;
            default:
                $query->orderBy('dtr.date', $sortOrder);
        }

        $attendanceRecords = $query->paginate(25)->appends($request->query());

        // Get filter options
        $statuses = ['Present', 'Late', 'Absent', 'Excused'];

        // Calculate summary statistics
        $totalRecords = DailyTimeRecord::where('student_id', $student->student_id)->count();
        $presentCount = DailyTimeRecord::where('student_id', $student->student_id)->where('daily_status', 'Present')->count();
        $lateCount = DailyTimeRecord::where('student_id', $student->student_id)->where('daily_status', 'Late')->count();
        $absentCount = DailyTimeRecord::where('student_id', $student->student_id)->where('daily_status', 'Absent')->count();
        $excusedCount = DailyTimeRecord::where('student_id', $student->student_id)->where('daily_status', 'Excused')->count();

        $stats = [
            'total' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        // Legacy compatibility
        $attendanceStats = [
            'total_records' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'attendance_rate' => $stats['attendance_rate']
        ];

        return view('ojt.attendance.index', compact('attendanceRecords', 'statuses', 'stats', 'student', 'ojtInfo', 'attendanceStats'));
    }

    /**
     * Student Attendance Detail - Weekly view like admin
     */
    public function studentAttendanceDetail(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get attendance records for the student
        $records = DailyTimeRecord::where('student_id', $student->student_id)
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Calculate summary statistics
        $allRecords = DailyTimeRecord::where('student_id', $student->student_id)->get();

        $summary = [
            'total_days' => $allRecords->count(),
            'present_days' => $allRecords->where('daily_status', 'Present')->count(),
            'late_days' => $allRecords->where('daily_status', 'Late')->count(),
            'absent_days' => $allRecords->where('daily_status', 'Absent')->count(),
            'excused_days' => $allRecords->where('daily_status', 'Excused')->count(),
            'total_hours' => $allRecords->sum('total_hours') ?? 0,
            'attendance_rate' => $allRecords->count() > 0
                ? round(($allRecords->whereIn('daily_status', ['Present', 'Late'])->count() / $allRecords->count()) * 100, 1)
                : 0
        ];

        // Calculate weekly attendance data
        $weeklyData = DailyTimeRecord::where('student_id', $student->student_id)
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy(function($record) {
                return \Carbon\Carbon::parse($record->date)->startOfWeek()->format('Y-m-d');
            })
            ->map(function($weekRecords, $weekStart) {
                $present = $weekRecords->where('daily_status', 'Present')->count();
                $late = $weekRecords->where('daily_status', 'Late')->count();
                $absent = $weekRecords->where('daily_status', 'Absent')->count();

                // Count undertime (less than expected hours OR missing afternoon session)
                $undertime = $weekRecords->filter(function($record) {
                    $hasAmSession = $record->am_time_in && $record->am_time_out;
                    $hasPmSession = $record->pm_time_in && $record->pm_time_out;

                    return ($record->total_hours < 8 && $record->total_hours > 0) ||
                           ($hasAmSession && !$hasPmSession);
                })->count();

                // Count missed time in
                $missedTimeIn = $weekRecords->filter(function($record) {
                    $missingAmIn = !$record->am_time_in;
                    $missingPmIn = !$record->pm_time_in;
                    $hasAnyAttendance = $record->am_time_in || $record->am_time_out || $record->pm_time_in || $record->pm_time_out;

                    return ($missingAmIn || $missingPmIn) && $hasAnyAttendance;
                })->count();

                // Count missed time out
                $missedTimeOut = $weekRecords->filter(function($record) {
                    $missingAmOut = $record->am_time_in && !$record->am_time_out;
                    $missingPmOut = $record->pm_time_in && !$record->pm_time_out;

                    return $missingAmOut || $missingPmOut;
                })->count();

                $totalHours = $weekRecords->sum('total_hours');

                return [
                    'week_start' => $weekStart,
                    'week_end' => \Carbon\Carbon::parse($weekStart)->endOfWeek()->format('Y-m-d'),
                    'present' => $present,
                    'late' => $late,
                    'absent' => $absent,
                    'undertime' => $undertime,
                    'missed_time_in' => $missedTimeIn,
                    'missed_time_out' => $missedTimeOut,
                    'total_hours' => round($totalHours, 2),
                    'total_days' => $weekRecords->count()
                ];
            })
            ->values()
            ->map(function($week, $index) {
                $week['week_number'] = $index + 1;
                return $week;
            });

        return view('ojt.attendance.detail', compact('student', 'summary', 'weeklyData', 'records'));
    }

    /**
     * Print DTR for OJT Student
     */
    public function studentDtrPrint()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $personal = $this->getAuthenticatedStudent();

        if (!$personal) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get DTR records for the student
        $records = DB::table('daily_time_records')
            ->where('student_id', $personal->student_id)
            ->orderBy('date')
            ->get();

        // Get OJT information - prioritize Ongoing status
        $ojtInfo = OjtInfomation::where('student_id', $personal->student_id)
            ->orderByRaw("CASE
                WHEN ojt_status = 'Ongoing' THEN 1
                WHEN ojt_status = 'Pending' THEN 2
                WHEN ojt_status = 'Completed' THEN 3
            END")
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        // Group records by month for the multi-page printing
        $recordsByMonth = $records->groupBy(function($record) {
            return \Carbon\Carbon::parse($record->date)->format('Y-m');
        });

        return view('students.dtr_print', compact('personal', 'records', 'ojtInfo', 'recordsByMonth'));
    }

    /**
     * Print Attendance (Alias for studentDtrPrint for ojt.attendance.print route)
     */
    public function printAttendance()
    {
        return $this->studentDtrPrint();
    }

    /**
     * Student Check-in/Check-out page
     */
    public function studentCheckin()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get today's attendance record
        $todayRecord = DailyTimeRecord::where('student_id', $student->student_id)
            ->whereDate('date', today())
            ->first();

        // Get OJT information - prioritize Ongoing status
        $ojtInfo = OjtInfomation::where('student_id', $student->student_id)
            ->orderByRaw("CASE
                WHEN ojt_status = 'Ongoing' THEN 1
                WHEN ojt_status = 'Pending' THEN 2
                WHEN ojt_status = 'Completed' THEN 3
                ELSE 4
            END")
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        return view('ojt.attendance.checkin', compact('student', 'todayRecord', 'ojtInfo'));
    }

    /**
     * Store check-in
     */
    public function storeCheckin(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        $now = now();
        $session = $now->hour < 12 ? 'AM' : 'PM';

        // Check if already checked in for this session today
        $todayRecord = DailyTimeRecord::where('student_id', $student->student_id)
            ->whereDate('date', today())
            ->first();

        if ($todayRecord) {
            $alreadyCheckedIn = $session === 'AM' ? !empty($todayRecord->am_time_in) : !empty($todayRecord->pm_time_in);
            if ($alreadyCheckedIn) {
                return redirect()->back()->with('error', 'You have already checked in for the ' . $session . ' session today.');
            }
        }

        $ojtInfo = OjtInfomation::where('student_id', $student->student_id)
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        if (!$ojtInfo) {
            return redirect()->back()->with('error', 'No OJT record found for this student.');
        }

        $this->recordToDTR(
            $student->student_id,
            $ojtInfo->ojt_id,
            $now->toDateString(),
            $session,
            'time_in',
            $now->format('H:i')
        );

        return redirect()->back()->with('success', 'Checked in for the ' . $session . ' session at ' . $now->format('h:i A'));
    }

    /**
     * Store check-out
     */
    public function storeCheckout(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        $now = now();
        $session = $now->hour < 12 ? 'AM' : 'PM';

        // Get today's record
        $todayRecord = DailyTimeRecord::where('student_id', $student->student_id)
            ->whereDate('date', today())
            ->first();

        if (!$todayRecord) {
            return redirect()->back()->with('error', 'You must check in first before checking out.');
        }

        $sessionTimeIn = $session === 'AM' ? $todayRecord->am_time_in : $todayRecord->pm_time_in;
        $sessionTimeOut = $session === 'AM' ? $todayRecord->am_time_out : $todayRecord->pm_time_out;

        if (!$sessionTimeIn) {
            return redirect()->back()->with('error', 'You must check in for the ' . $session . ' session before checking out.');
        }

        if ($sessionTimeOut) {
            return redirect()->back()->with('error', 'You have already checked out for the ' . $session . ' session today.');
        }

        $this->recordToDTR(
            $student->student_id,
            $todayRecord->ojt_id,
            $now->toDateString(),
            $session,
            'time_out',
            $now->format('H:i')
        );

        return redirect()->back()->with('success', 'Checked out for the ' . $session . ' session at ' . $now->format('h:i A'));
    }

    /**
     * Submit attendance request/correction
     */
    public function submitAttendanceRequest(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        $validated = $request->validate([
            'request_type' => 'required|in:absence_justification,attendance_correction,leave_request',
            'date' => 'required|date',
            'reason' => 'required|string|max:500',
            'supporting_documents' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        // Create a request record (you might want to create a separate table for this)
        // For now, we'll use the DailyTimeRecord with special remarks
        $existingRecord = DailyTimeRecord::where('student_id', $student->student_id)
            ->whereDate('date', $validated['date'])
            ->first();

        $requestText = "REQUEST: " . strtoupper(str_replace('_', ' ', $validated['request_type'])) .
                      " - " . $validated['reason'];

        if ($existingRecord) {
            $existingRecord->update([
                'remarks' => $existingRecord->remarks ? $existingRecord->remarks . "\n\n" . $requestText : $requestText,
                'daily_status' => $validated['request_type'] === 'leave_request' ? 'Excused' : $existingRecord->daily_status,
            ]);
        } else {
            DailyTimeRecord::create([
                'student_id' => $student->student_id,
                'date' => $validated['date'],
                'daily_status' => $validated['request_type'] === 'leave_request' ? 'Excused' : 'Absent',
                'remarks' => $requestText,
            ]);
        }

        return redirect()->back()->with('success', 'Request submitted successfully. Your supervisor will review it.');
    }

    /**
     * Complete a task
     */
    public function completeTask(Request $request, $taskId)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        $validated = $request->validate([
            'submission_text' => 'required|string|max:1000',
        ]);

        // Find the task and ensure it belongs to this student
        $task = Task::forStudent($student->student_id)->findOrFail($taskId);

        // Block completion once deadline has passed
        if ($task->deadline && now()->gt(\Carbon\Carbon::parse($task->deadline))) {
            return redirect()->back()->with('error', 'Task can no longer be submitted because the deadline has passed.');
        }

        $task->update([
            'status' => 'Submitted',
            'student_notes' => $validated['submission_text'],
            'submitted_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Task marked as completed and submitted for review.');
    }

    // ==========================================
    // STUDENT COMMUNICATION & REQUESTS
    // ==========================================

    /**
     * Student Requests - View and manage requests
     */
    public function studentRequests()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return redirect()->route('login')->with('error', 'Student profile not found.');
        }

        // Get requests from attendance records with remarks
        $requests = DailyTimeRecord::where('student_id', $student->student_id)
            ->whereNotNull('remarks')
            ->where('remarks', 'LIKE', 'REQUEST:%')
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('ojt.requests.index', compact('requests', 'student'));
    }

    /**
     * Submit a new request
     */
    public function submitRequest(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information using consistent method
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return redirect()->route('login')->with('error', 'Student profile not found.');
        }

        $validated = $request->validate([
            'request_type' => 'required|in:attendance_correction,leave_request,task_clarification,general_inquiry',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:1000',
            'related_date' => 'nullable|date',
        ]);

        // Create a request record using DailyTimeRecord
        $requestText = "REQUEST: " . strtoupper(str_replace('_', ' ', $validated['request_type'])) .
                      "\nSubject: " . $validated['subject'] .
                      "\nMessage: " . $validated['message'];

        if ($validated['related_date']) {
            $date = $validated['related_date'];
            $existingRecord = DailyTimeRecord::where('student_id', $student->student_id)
                ->whereDate('date', $date)
                ->first();

            if ($existingRecord) {
                $existingRecord->update([
                    'remarks' => $existingRecord->remarks ? $existingRecord->remarks . "\n\n" . $requestText : $requestText,
                ]);
            } else {
                DailyTimeRecord::create([
                    'student_id' => $student->student_id,
                    'date' => $date,
                    'daily_status' => 'Pending',
                    'remarks' => $requestText,
                ]);
            }
        } else {
            // Create a general request for today
            DailyTimeRecord::create([
                'student_id' => $student->student_id,
                'date' => today(),
                'daily_status' => 'Present',
                'remarks' => $requestText,
            ]);
        }

        return redirect()->back()->with('success', 'Request submitted successfully.');
    }

    /**
     * Show a specific request
     */
    public function showRequest($requestId)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student information
        $student = PersonalInformation::where('username', $user->name)
            ->orWhere('email', $user->email)
            ->first();

        if (!$student) {
            return redirect()->route('login')->with('error', 'Student profile not found.');
        }

        $request = DailyTimeRecord::where('student_id', $student->student_id)
            ->where('id', $requestId)
            ->whereNotNull('remarks')
            ->firstOrFail();

        return view('ojt.requests.show', compact('request', 'student'));
    }

    /**
     * Show OJT student profile summary
     */
    public function showOjtProfile()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Use the same authentication logic as dashboard
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            Log::error('Student profile not found', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email
            ]);
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get school information
        $school = $student->schoolInformation;

        // Get the most relevant OJT information directly by student_id
        // Priority: 1) Ongoing status, 2) Most recent start date
        $ojt = OjtInfomation::where('student_id', $student->student_id)
            ->orderByRaw("CASE
                WHEN ojt_status = 'Ongoing' THEN 1
                WHEN ojt_status = 'Pending' THEN 2
                WHEN ojt_status = 'Completed' THEN 3
                ELSE 4
            END")
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        // Recalculate hours to ensure sync with DTR
        if ($ojt) {
            // Try to match by OJT ID first
            $dtrHours = \App\Models\DailyTimeRecord::where('ojt_id', $ojt->ojt_id)->sum('total_hours');

            // If 0, maybe DTRs don't have OJT ID, so sum by student ID
            if ($dtrHours == 0) {
                $dtrHours = \App\Models\DailyTimeRecord::where('student_id', $student->student_id)->sum('total_hours');
            }

            // Update if different
            if (abs($ojt->hours_rendered - $dtrHours) > 0.01) {
                $ojt->hours_rendered = round($dtrHours, 2);
                $ojt->save();
            }
        }

        // Debug: Check all OJT records for this student
        $allOjtRecords = OjtInfomation::where('student_id', $student->student_id)->get();

        // Check if profile is incomplete
        $isIncomplete = empty($student->fname) || empty($student->lname) || empty($student->email);

        Log::info('OJT Profile View', [
            'student_id' => $student->student_id,
            'student_email' => $student->email,
            'student_name' => $student->fname . ' ' . $student->lname,
            'has_school' => $school !== null,
            'school_id' => $school ? $school->school_id : null,
            'has_ojt' => $ojt !== null,
            'ojt_id' => $ojt ? $ojt->ojt_id : null,
            'ojt_school_id' => $ojt ? $ojt->school_id : null,
            'all_ojt_count' => $allOjtRecords->count(),
            'all_ojt_ids' => $allOjtRecords->pluck('ojt_id')->toArray(),
            'is_incomplete' => $isIncomplete
        ]);

        return view('ojt.profile.show', compact('student', 'school', 'ojt'));
    }

    /**
     * Show OJT student profile edit form
     */
    public function editOjtProfile()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Use the same authentication logic as dashboard
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            Log::error('Student profile not found for edit', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email
            ]);
            return view('errors.student-not-found', [
                'user' => $user,
                'message' => 'Your student profile could not be found. We tried to match by email (' . $user->email . ') and name (' . $user->name . '). Please contact your administrator to link your account.'
            ]);
        }

        // Get school information
        $school = $student->schoolInformation;

        // Create school information if it doesn't exist
        if (!$school) {
            $school = new SchoolInformation();
            $school->school_id = ((int) SchoolInformation::max('school_id') ?? 0) + 1;
            $school->per_id = $student->per_id;
            $school->student_id = $student->student_id;
            $school->school_name = '';
            $school->department = '';
            $school->course = '';
            $school->year_level = '4th Year';
            $school->semester = '1st Sem';
            $school->section = '';
            $school->student_type = 'Regular';
            $school->academic_year = '';
            $school->save();

            // Refresh the relationship
            $student->load('schoolInformation');
            $school = $student->schoolInformation;
        }

        // Get the most relevant OJT information directly by student_id
        // Priority: 1) Ongoing status, 2) Most recent start date
        $ojt = OjtInfomation::where('student_id', $student->student_id)
            ->orderByRaw("CASE
                WHEN ojt_status = 'Ongoing' THEN 1
                WHEN ojt_status = 'Pending' THEN 2
                WHEN ojt_status = 'Completed' THEN 3
                ELSE 4
            END")
            ->orderBy('ojt_start_date', 'desc')
            ->first();

        Log::info('OJT Profile Edit', [
            'student_id' => $student->student_id,
            'has_school' => $school !== null,
            'school_id' => $school ? $school->school_id : null,
            'has_ojt' => $ojt !== null,
            'ojt_id' => $ojt ? $ojt->ojt_id : null,
            'ojt_school_id' => $ojt ? $ojt->school_id : null
        ]);

        return view('ojt.profile.edit', compact('student', 'school', 'ojt'));
    }

    /**
     * Update OJT student profile
     */
    public function updateOjtProfile(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Use the same authentication logic as dashboard
        $student = $this->getAuthenticatedStudent();

        if (!$student) {
            return redirect()->route('ojt.dashboard')->with('error', 'Student profile not found. Please contact your coordinator.');
        }

        $validated = $request->validate([
            // Personal Information
            'fname' => 'required|string|max:64',
            'lname' => 'required|string|max:64',
            'age' => 'required|integer|min:16|max:65',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:Male,Female,Other',
            'address' => 'nullable|string|max:64',
            'contact_number' => 'nullable|string|max:64',
            'email' => 'nullable|email|max:64',
            'person_contact' => 'nullable|string|max:64',
            'person_contact_number' => 'nullable|string|max:25',

            // School Information
            'school_name' => 'required|string|max:64',
            'department' => 'required|string|max:64',
            'course' => 'required|string|max:64',
            'year_level' => 'required|string|in:4th Year',
            'semester' => 'required|string|in:1st Sem,2nd Sem',
            'section' => 'required|string|max:40',
            'student_type' => 'required|string|in:Regular,Irregular',
            'academic_year' => 'required|string|max:40',

            // OJT Information (limited fields students can edit)
            'skills_specialization' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($student, $validated, $user) {
            // Update Personal Information
            $student->fname = $validated['fname'];
            $student->lname = $validated['lname'];
            $student->age = $validated['age'];
            $student->date_of_birth = $validated['date_of_birth'];
            $student->gender = $validated['gender'];
            $student->address = $validated['address'] ?? null;
            $student->contact_number = $validated['contact_number'] ?? null;
            $student->email = $validated['email'] ?? null;
            $student->person_contact = $validated['person_contact'] ?? null;
            $student->person_contact_number = $validated['person_contact_number'] ?? null;
            $student->save();

            // Update the user's name in the users table for display in logout dropdown
            $fullName = trim($validated['fname'] . ' ' . $validated['lname']);
            Log::info('Updating user name', [
                'user_id' => $user->id,
                'old_name' => $user->name,
                'new_name' => $fullName
            ]);
            $user->name = $fullName;
            $user->save();
            Log::info('User name updated', ['current_name' => $user->fresh()->name]);

            // Update or Create School Information
            $school = $student->schoolInformation;
            if (!$school) {
                $school = new SchoolInformation();
                $school->school_id = ((int) SchoolInformation::max('school_id') ?? 0) + 1;
                $school->per_id = $student->per_id;
                $school->student_id = $student->student_id;
            }

            $school->school_name = $validated['school_name'];
            $school->department = $validated['department'];
            $school->course = $validated['course'];
            $school->year_level = $validated['year_level'];
            $school->semester = $validated['semester'];
            $school->section = $validated['section'];
            $school->student_type = $validated['student_type'];
            $school->academic_year = $validated['academic_year'];
            $school->save();

            // Update OJT Information (limited fields) if it exists
            // Get OJT directly by student_id for reliability
            $ojt = OjtInfomation::where('student_id', $student->student_id)
                ->orderByRaw("CASE
                    WHEN ojt_status = 'Ongoing' THEN 1
                    WHEN ojt_status = 'Pending' THEN 2
                    WHEN ojt_status = 'Completed' THEN 3
                    ELSE 4
                END")
                ->orderBy('ojt_start_date', 'desc')
                ->first();

            if ($ojt) {
                if (isset($validated['skills_specialization'])) {
                    $ojt->skills_specialization = $validated['skills_specialization'];
                }
                $ojt->save();
            }
        });

        // Refresh the authenticated user to reflect the name change immediately
        Auth::setUser($user->fresh());

        return redirect()->route('ojt.profile.show')->with('success', 'Profile updated successfully!');
    }

    /**
     * View student personal information (read-only)
     * Accessible by all roles (superadmin, supervisor, coordinator)
     */
    public function view($perId)
    {
        /** @var User|null $user */
        $user = Auth::user();
        $person = PersonalInformation::with(['schoolInformation.ojtInfomation'])->findOrFail($perId);

        // Check access permissions based on role
        if ($user->role->slug === 'supervisor') {
            // Supervisor can only view their assigned students
            $supervisorName = $user->name;
            $hasAccess = false;

            if ($person->schoolInformation && $person->schoolInformation->ojtInfomation) {
                foreach ($person->schoolInformation->ojtInfomation as $ojt) {
                    if ($ojt->supervisor_fname === $supervisorName) {
                        $hasAccess = true;
                        break;
                    }
                }
            }

            if (!$hasAccess) {
                abort(403, 'You do not have permission to view this student.');
            }
        } elseif ($user->role->slug === 'coordinator') {
            // Coordinator can only view their assigned students
            $coordinatorName = $user->name;
            $hasAccess = false;

            if ($person->schoolInformation && $person->schoolInformation->ojtInfomation) {
                foreach ($person->schoolInformation->ojtInfomation as $ojt) {
                    if ($ojt->coordinator_fname === $coordinatorName) {
                        $hasAccess = true;
                        break;
                    }
                }
            }

            if (!$hasAccess) {
                abort(403, 'You do not have permission to view this student.');
            }
        }
        // Super admin has access to all students

        // Fetch the linked user account so the view can show login credentials
        $linkedUser = \App\Models\User::where('email', $person->email)->first();

        return view('students.personal_view', compact('person', 'linkedUser'));
    }

    /**
     * OJT Student Feedback - View and manage own feedback
     */
    public function ojtStudentFeedback(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student's personal information
        $personal = PersonalInformation::where('student_id', $user->username)->first();

        if (!$personal) {
            return redirect()->route('ojt.dashboard')->with('error', 'Student profile not found.');
        }

        // Get student's OJT information
        $ojt = null;
        if ($personal->schoolInformation && $personal->schoolInformation->ojtInfomation) {
            $ojt = $personal->schoolInformation->ojtInfomation->sortByDesc('ojt_start_date')->first();
        }

        // Build query for student's own feedback
        $query = DB::table('ojt_feedback as of')
            ->leftJoin('offices as o', 'of.office_id', '=', 'o.id')
            ->leftJoin('users as u', 'of.reviewed_by', '=', 'u.id')
            ->select(
                'of.*',
                'o.office_name',
                'u.name as reviewer_name'
            )
            ->where('of.student_id', $personal->student_id);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('of.feedback', 'like', "%$search%")
                  ->orWhere('o.office_name', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('of.status', $request->status);
        }

        if ($request->filled('rating')) {
            $query->where('of.rating', $request->rating);
        }

        if ($request->filled('type')) {
            $query->where('of.feedback_type', $request->type);
        }

        $feedbacks = $query->orderByDesc('of.created_at')->paginate(10);

        // Calculate statistics for student's feedback
        $stats = [
            'total' => DB::table('ojt_feedback')->where('student_id', $personal->student_id)->count(),
            'pending' => DB::table('ojt_feedback')->where('student_id', $personal->student_id)->where('status', 'pending')->count(),
            'reviewed' => DB::table('ojt_feedback')->where('student_id', $personal->student_id)->where('status', 'reviewed')->count(),
            'resolved' => DB::table('ojt_feedback')->where('student_id', $personal->student_id)->where('status', 'resolved')->count(),
            'avg_rating' => DB::table('ojt_feedback')->where('student_id', $personal->student_id)->whereNotNull('rating')->avg('rating')
        ];

        if ($stats['avg_rating']) {
            $stats['avg_rating'] = number_format($stats['avg_rating'], 1);
        }

        // Get offices for dropdown
        $offices = DB::table('offices')->orderBy('office_name')->get();

        return view('ojt.feedback', compact('feedbacks', 'stats', 'offices', 'personal', 'ojt'));
    }

    /**
     * Store new feedback from OJT student
     */
    public function storeOjtFeedback(Request $request)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student's personal information
        $personal = PersonalInformation::where('student_id', $user->username)->first();

        if (!$personal) {
            return back()->with('error', 'Student profile not found.');
        }

        $request->validate([
            'office_id' => 'nullable|exists:offices,id',
            'feedback' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
            'feedback_type' => 'required|in:company,supervisor,experience,general'
        ]);

        DB::table('ojt_feedback')->insert([
            'student_id' => $personal->student_id,
            'office_id' => $request->office_id,
            'feedback' => $request->feedback,
            'rating' => $request->rating,
            'feedback_type' => $request->feedback_type,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('ojt.feedback')->with('success', 'Feedback submitted successfully!');
    }

    /**
     * View single feedback detail for OJT student
     */
    public function viewOjtFeedback($id)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student's personal information
        $personal = PersonalInformation::where('student_id', $user->username)->first();

        if (!$personal) {
            return redirect()->route('ojt.dashboard')->with('error', 'Student profile not found.');
        }

        $feedback = DB::table('ojt_feedback as of')
            ->leftJoin('offices as o', 'of.office_id', '=', 'o.id')
            ->leftJoin('users as u', 'of.reviewed_by', '=', 'u.id')
            ->select(
                'of.*',
                'o.office_name',
                'o.office_address',
                'u.name as reviewer_name'
            )
            ->where('of.id', $id)
            ->where('of.student_id', $personal->student_id) // Ensure student can only view their own feedback
            ->first();

        if (!$feedback) {
            return redirect()->route('ojt.feedback')->with('error', 'Feedback not found or access denied.');
        }

        // Get offices for dropdown
        $offices = DB::table('offices')->orderBy('office_name')->get();

        return view('ojt.feedback_view', compact('feedback', 'offices', 'personal'));
    }

    /**
     * Update feedback (OJT student can only edit pending feedback)
     */
    public function updateOjtFeedback(Request $request, $id)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student's personal information
        $personal = PersonalInformation::where('student_id', $user->username)->first();

        if (!$personal) {
            return back()->with('error', 'Student profile not found.');
        }

        // Check if feedback exists and belongs to student
        $feedback = DB::table('ojt_feedback')
            ->where('id', $id)
            ->where('student_id', $personal->student_id)
            ->first();

        if (!$feedback) {
            return back()->with('error', 'Feedback not found or access denied.');
        }

        // Students can only edit pending feedback
        if ($feedback->status !== 'pending') {
            return back()->with('error', 'You can only edit pending feedback.');
        }

        $request->validate([
            'office_id' => 'nullable|exists:offices,id',
            'feedback' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
            'feedback_type' => 'required|in:company,supervisor,experience,general'
        ]);

        DB::table('ojt_feedback')
            ->where('id', $id)
            ->update([
                'office_id' => $request->office_id,
                'feedback' => $request->feedback,
                'rating' => $request->rating,
                'feedback_type' => $request->feedback_type,
                'updated_at' => now()
            ]);

        return redirect()->route('ojt.feedback')->with('success', 'Feedback updated successfully!');
    }

    /**
     * Delete feedback (OJT student can only delete pending feedback)
     */
    public function deleteOjtFeedback($id)
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student's personal information
        $personal = PersonalInformation::where('student_id', $user->username)->first();

        if (!$personal) {
            return back()->with('error', 'Student profile not found.');
        }

        // Check if feedback exists and belongs to student
        $feedback = DB::table('ojt_feedback')
            ->where('id', $id)
            ->where('student_id', $personal->student_id)
            ->first();

        if (!$feedback) {
            return back()->with('error', 'Feedback not found or access denied.');
        }

        // Students can only delete pending feedback
        if ($feedback->status !== 'pending') {
            return back()->with('error', 'You can only delete pending feedback.');
        }

        DB::table('ojt_feedback')->where('id', $id)->delete();

        return redirect()->route('ojt.feedback')->with('success', 'Feedback deleted successfully!');
    }

    /**
     * Create OJT Feedback Form - Redirect to evaluation create with student ID
     */
    public function createOjtFeedbackForm()
    {
        /** @var User|null $user */
        $user = Auth::user();

        // Get student's personal information
        $personal = PersonalInformation::where('student_id', $user->username)->first();

        if (!$personal) {
            return redirect()->route('ojt.dashboard')->with('error', 'Student profile not found.');
        }

        // Redirect to evaluation create form with student ID
        return redirect()->route('evaluations.create', ['student_id' => $personal->student_id]);
    }
}
