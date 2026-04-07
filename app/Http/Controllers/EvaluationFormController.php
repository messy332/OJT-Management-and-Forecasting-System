<?php

namespace App\Http\Controllers;

use App\Models\OjtInfomation;
use App\Models\PersonalInformation;
use App\Models\StudentSupervisorEvaluation;
use App\Models\SupervisorStudentEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationFormController extends Controller
{
    private function currentUser()
    {
        return Auth::user();
    }

    private function currentStudentProfile()
    {
        $user = $this->currentUser();

        $profile = PersonalInformation::where('email', $user->email)->first();
        if (!$profile && !empty($user->username)) {
            $profile = PersonalInformation::where('student_id', $user->username)->first();
        }

        return $profile;
    }

    private function canViewStudentSupervisor(): bool
    {
        $user = $this->currentUser();
        return $user->isOjtStudent() || $user->isSupervisor() || $user->isHteAdmin() || $user->isCoordinator() || $user->isSuperAdmin();
    }

    private function canManageStudentSupervisor(): bool
    {
        $user = $this->currentUser();
        return $user->isOjtStudent() || $user->isSuperAdmin();
    }

    private function canViewSupervisorStudent(): bool
    {
        $user = $this->currentUser();
        return $user->isSupervisor() || $user->isOjtStudent() || $user->isHteAdmin() || $user->isCoordinator() || $user->isSuperAdmin();
    }

    private function canManageSupervisorStudent(): bool
    {
        $user = $this->currentUser();
        return $user->isSupervisor() || $user->isSuperAdmin();
    }

    private function ensureCanViewStudentSupervisor(): void
    {
        abort_unless($this->canViewStudentSupervisor(), 403);
    }

    private function ensureCanManageStudentSupervisor(): void
    {
        abort_unless($this->canManageStudentSupervisor(), 403);
    }

    private function ensureCanViewSupervisorStudent(): void
    {
        abort_unless($this->canViewSupervisorStudent(), 403);
    }

    private function ensureCanManageSupervisorStudent(): void
    {
        abort_unless($this->canManageSupervisorStudent(), 403);
    }

    private function studentFeedbackCriteria(): array
    {
        return [
            1 => 'My training is aligned with my field of specialization',
            2 => 'My training is challenging',
            3 => 'I have opportunities of learning',
            4 => 'I am aware with the policies of the company',
            5 => 'I have positive working relationship with my supervisor and other employees of the company',
            6 => 'I am aware of the risk and hazards of my working environment',
            7 => 'My department is committed to ensuring the health and safety of student-trainees',
        ];
    }

    private function performanceCriteria(): array
    {
        return [
            'attendance_1' => 'Reports on time',
            'attendance_2' => 'Reports regularly',
            'attendance_3' => 'Requests permission before being absent',
            'performance_1' => 'Knows his/her work well',
            'performance_2' => 'Completes assignments on time',
            'performance_3' => 'Works with speed and accuracy',
            'performance_4' => 'Exhibits honesty and dependability',
            'performance_5' => 'Follows instruction',
            'performance_6' => 'Observes safety rules and regulations',
            'performance_7' => 'Accepts responsibility',
            'performance_8' => 'Respects superiors',
            'performance_9' => 'Shows friendliness and pleasant attitude',
        ];
    }

    // ================= Student -> Supervisor =================

    public function studentSupervisorIndex()
    {
        $this->ensureCanViewStudentSupervisor();
        $user = $this->currentUser();

        $query = StudentSupervisorEvaluation::query()->latest();

        if ($user->isOjtStudent()) {
            $query->where('submitted_by_user_id', $user->id);
        }

        if ($user->isSupervisor()) {
            $assignedStudentIds = OjtInfomation::where('company_institution', $user->name)->pluck('student_id');
            $query->whereIn('student_id', $assignedStudentIds);
        }

        $forms = $query->paginate(15);

        return view('evaluations.student_supervisor.index', [
            'forms' => $forms,
            'canCreate' => $this->canManageStudentSupervisor(),
        ]);
    }

    public function studentSupervisorCreate()
    {
        $this->ensureCanManageStudentSupervisor();
        $user = $this->currentUser();

        $profile = null;
        $ojt = null;
        $students = collect();

        if ($user->isSuperAdmin()) {
            $students = PersonalInformation::orderBy('lname')->limit(250)->get();
        } else {
            $profile = $this->currentStudentProfile();
            abort_unless($profile, 404, 'Student profile not found');

            $ojt = OjtInfomation::where('student_id', $profile->student_id)
                ->orderByRaw("CASE WHEN ojt_status='Ongoing' THEN 1 WHEN ojt_status='Pending' THEN 2 ELSE 3 END")
                ->orderByDesc('ojt_start_date')
                ->first();
        }

        return view('evaluations.student_supervisor.form', [
            'mode' => 'create',
            'form' => new StudentSupervisorEvaluation(),
            'criteria' => $this->studentFeedbackCriteria(),
            'profile' => $profile,
            'ojt' => $ojt,
            'students' => $students,
        ]);
    }

    public function studentSupervisorStore(Request $request)
    {
        $this->ensureCanManageStudentSupervisor();
        $user = $this->currentUser();

        $validated = $request->validate([
            'student_id' => 'nullable|string|max:50',
            'student_name' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'year_level' => 'nullable|string|max:100',
            'company_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'monitoring_date' => 'nullable|date',
            'ratings' => 'required|array',
            'ratings.*' => 'nullable|in:1,2,3,4,5',
            'problems_met' => 'nullable|string|max:3000',
            'other_concerns' => 'nullable|string|max:3000',
            'signature_name' => 'nullable|string|max:255',
        ]);

        if ($user->isSuperAdmin()) {
            abort_unless(!empty($validated['student_id']), 422, 'Student ID is required.');
            $studentProfile = PersonalInformation::where('student_id', $validated['student_id'])->first();
            abort_unless($studentProfile, 404, 'Selected student was not found.');
            $studentId = $studentProfile->student_id;
            $studentName = !empty($validated['student_name'])
                ? $validated['student_name']
                : trim(($studentProfile->fname ?? '') . ' ' . ($studentProfile->lname ?? ''));
        } else {
            $profile = $this->currentStudentProfile();
            abort_unless($profile, 404, 'Student profile not found');
            $studentId = $profile->student_id;
            $studentName = trim(($profile->fname ?? '') . ' ' . ($profile->lname ?? ''));
        }

        StudentSupervisorEvaluation::create([
            'student_id' => $studentId,
            'student_name' => $studentName,
            'course' => $validated['course'] ?? null,
            'year_level' => $validated['year_level'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'department' => $validated['department'] ?? null,
            'monitoring_date' => $validated['monitoring_date'] ?? now()->toDateString(),
            'ratings' => $validated['ratings'],
            'problems_met' => $validated['problems_met'] ?? null,
            'other_concerns' => $validated['other_concerns'] ?? null,
            'signature_name' => $validated['signature_name'] ?? $user->name,
            'submitted_by_user_id' => $user->id,
            'status' => 'submitted',
        ]);

        return redirect()->route('evaluations.student-supervisor.index')->with('success', 'Student-to-supervisor evaluation submitted.');
    }

    public function studentSupervisorShow(StudentSupervisorEvaluation $evaluation)
    {
        $this->ensureCanViewStudentSupervisor();
        $user = $this->currentUser();

        if ($user->isOjtStudent()) {
            abort_unless($evaluation->submitted_by_user_id === $user->id, 403);
        }

        if ($user->isSupervisor()) {
            $assignedStudentIds = OjtInfomation::where('company_institution', $user->name)->pluck('student_id');
            abort_unless($assignedStudentIds->contains($evaluation->student_id), 403);
        }

        return view('evaluations.student_supervisor.show', [
            'form' => $evaluation,
            'criteria' => $this->studentFeedbackCriteria(),
        ]);
    }

    public function studentSupervisorEdit(StudentSupervisorEvaluation $evaluation)
    {
        $this->ensureCanManageStudentSupervisor();
        $user = $this->currentUser();

        if (!$user->isSuperAdmin()) {
            abort_unless($evaluation->submitted_by_user_id === $user->id, 403);
        }

        return view('evaluations.student_supervisor.form', [
            'mode' => 'edit',
            'form' => $evaluation,
            'criteria' => $this->studentFeedbackCriteria(),
            'profile' => null,
            'ojt' => null,
            'students' => collect(),
        ]);
    }

    public function studentSupervisorUpdate(Request $request, StudentSupervisorEvaluation $evaluation)
    {
        $this->ensureCanManageStudentSupervisor();
        $user = $this->currentUser();

        if (!$user->isSuperAdmin()) {
            abort_unless($evaluation->submitted_by_user_id === $user->id, 403);
        }

        $validated = $request->validate([
            'student_name' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'year_level' => 'nullable|string|max:100',
            'company_name' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'monitoring_date' => 'nullable|date',
            'ratings' => 'required|array',
            'ratings.*' => 'nullable|in:1,2,3,4,5',
            'problems_met' => 'nullable|string|max:3000',
            'other_concerns' => 'nullable|string|max:3000',
            'signature_name' => 'nullable|string|max:255',
        ]);

        if (!empty($validated['student_name'])) {
            $evaluation->student_name = $validated['student_name'];
        }
        $evaluation->update($validated);

        return redirect()->route('evaluations.student-supervisor.index')->with('success', 'Evaluation updated.');
    }

    public function studentSupervisorDestroy(StudentSupervisorEvaluation $evaluation)
    {
        $this->ensureCanManageStudentSupervisor();
        $user = $this->currentUser();

        if (!$user->isSuperAdmin()) {
            abort_unless($evaluation->submitted_by_user_id === $user->id, 403);
        }

        $evaluation->delete();
        return redirect()->route('evaluations.student-supervisor.index')->with('success', 'Evaluation deleted.');
    }

    // ================= Supervisor -> Student =================

    public function supervisorStudentIndex()
    {
        $this->ensureCanViewSupervisorStudent();
        $user = $this->currentUser();

        $query = SupervisorStudentEvaluation::query()->latest();

        if ($user->isSupervisor()) {
            $query->where('evaluator_user_id', $user->id);
        }

        if ($user->isOjtStudent()) {
            $profile = $this->currentStudentProfile();
            abort_unless($profile, 404, 'Student profile not found');
            $query->where('student_id', $profile->student_id);
        }

        return view('evaluations.supervisor_student.index', [
            'forms' => $query->paginate(15),
            'canCreate' => $this->canManageSupervisorStudent(),
        ]);
    }

    public function supervisorStudentCreate()
    {
        $this->ensureCanManageSupervisorStudent();
        $user = $this->currentUser();

        $students = collect();
        if ($user->isSuperAdmin()) {
            $students = PersonalInformation::orderBy('lname')->limit(200)->get();
        } else {
            $studentIds = OjtInfomation::where('company_institution', $user->name)->pluck('student_id');
            $students = PersonalInformation::whereIn('student_id', $studentIds)->orderBy('lname')->get();
        }

        return view('evaluations.supervisor_student.form', [
            'mode' => 'create',
            'form' => new SupervisorStudentEvaluation(),
            'criteria' => $this->performanceCriteria(),
            'students' => $students,
        ]);
    }

    public function supervisorStudentStore(Request $request)
    {
        $this->ensureCanManageSupervisorStudent();
        $user = $this->currentUser();

        $validated = $request->validate([
            'student_id' => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'course_year' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:100',
            'training_hours' => 'nullable|string|max:100',
            'evaluation_date' => 'nullable|date',
            'ratings' => 'required|array',
            'ratings.*' => 'nullable|in:1,2,3,4,5',
            'strengths' => 'nullable|string|max:3000',
            'weaknesses' => 'nullable|string|max:3000',
            'comments_suggestions' => 'nullable|string|max:5000',
            'rated_by_name' => 'nullable|string|max:255',
        ]);

        if ($user->isSupervisor()) {
            $assigned = OjtInfomation::where('company_institution', $user->name)
                ->where('student_id', $validated['student_id'])
                ->exists();
            abort_unless($assigned, 403, 'You can only evaluate your assigned students.');
        }

        $total = collect($validated['ratings'])->map(fn($v) => (int) $v)->sum();

        SupervisorStudentEvaluation::create([
            ...$validated,
            'evaluation_date' => $validated['evaluation_date'] ?? now()->toDateString(),
            'total_points' => $total,
            'rated_by_name' => $validated['rated_by_name'] ?? $user->name,
            'evaluator_user_id' => $user->id,
            'status' => 'submitted',
        ]);

        return redirect()->route('evaluations.supervisor-student.index')->with('success', 'Supervisor-to-student performance appraisal saved.');
    }

    public function supervisorStudentShow(SupervisorStudentEvaluation $evaluation)
    {
        $this->ensureCanViewSupervisorStudent();
        $user = $this->currentUser();

        if ($user->isSupervisor()) {
            abort_unless($evaluation->evaluator_user_id === $user->id, 403);
        }

        if ($user->isOjtStudent()) {
            $profile = $this->currentStudentProfile();
            abort_unless($profile && $profile->student_id === $evaluation->student_id, 403);
        }

        return view('evaluations.supervisor_student.show', [
            'form' => $evaluation,
            'criteria' => $this->performanceCriteria(),
        ]);
    }

    public function supervisorStudentEdit(SupervisorStudentEvaluation $evaluation)
    {
        $this->ensureCanManageSupervisorStudent();
        $user = $this->currentUser();

        if (!$user->isSuperAdmin()) {
            abort_unless($evaluation->evaluator_user_id === $user->id, 403);
        }

        return view('evaluations.supervisor_student.form', [
            'mode' => 'edit',
            'form' => $evaluation,
            'criteria' => $this->performanceCriteria(),
            'students' => collect(),
        ]);
    }

    public function supervisorStudentUpdate(Request $request, SupervisorStudentEvaluation $evaluation)
    {
        $this->ensureCanManageSupervisorStudent();
        $user = $this->currentUser();

        if (!$user->isSuperAdmin()) {
            abort_unless($evaluation->evaluator_user_id === $user->id, 403);
        }

        $validated = $request->validate([
            'student_id' => 'nullable|string|max:50',
            'student_name' => 'required|string|max:255',
            'course_year' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:100',
            'training_hours' => 'nullable|string|max:100',
            'evaluation_date' => 'nullable|date',
            'ratings' => 'required|array',
            'ratings.*' => 'nullable|in:1,2,3,4,5',
            'strengths' => 'nullable|string|max:3000',
            'weaknesses' => 'nullable|string|max:3000',
            'comments_suggestions' => 'nullable|string|max:5000',
            'rated_by_name' => 'nullable|string|max:255',
        ]);

        $validated['total_points'] = collect($validated['ratings'])->map(fn($v) => (int) $v)->sum();
        $evaluation->update($validated);

        return redirect()->route('evaluations.supervisor-student.index')->with('success', 'Performance appraisal updated.');
    }

    public function supervisorStudentDestroy(SupervisorStudentEvaluation $evaluation)
    {
        $this->ensureCanManageSupervisorStudent();
        $user = $this->currentUser();

        if (!$user->isSuperAdmin()) {
            abort_unless($evaluation->evaluator_user_id === $user->id, 403);
        }

        $evaluation->delete();
        return redirect()->route('evaluations.supervisor-student.index')->with('success', 'Performance appraisal deleted.');
    }
}
