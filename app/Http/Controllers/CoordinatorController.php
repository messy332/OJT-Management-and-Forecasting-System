<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Role;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;
use App\Models\Office;
use App\Models\SupervisorStudentEvaluation;
use Carbon\Carbon;

class CoordinatorController extends Controller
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

    /**
     * Coordinator Dashboard - Overview of all OJT placements and student performance
     * COORDINATOR FUNCTIONALITY:
     * 1. Student Management (CRUD) - Full control
     * 2. Task Management (VIEW ONLY) - See supervisor assignments
     * 3. Attendance Monitoring (VIEW ONLY) - See supervisor records
     * 4. Leave/Absence Requests (APPROVE/REJECT) - Authority to process
     * 5. Reports/Summary - Generate documentation
     */
    public function dashboard()
    {
        $user = Auth::user();
        $coordinatorName = $user->name;

        // Cache dashboard metrics for 5 minutes per coordinator
        $metrics = \Illuminate\Support\Facades\Cache::remember(
            'coordinator_metrics_' . md5($coordinatorName),
            300,
            function () use ($coordinatorName) {
                // Single query for all OJT status counts for this coordinator
                $ojtCounts = DB::table('ojt_infomation')
                    ->where('coordinator_fname', $coordinatorName)
                    ->selectRaw("
                        COUNT(*) as total,
                        SUM(CASE WHEN ojt_status = 'Ongoing'   THEN 1 ELSE 0 END) as ongoing,
                        SUM(CASE WHEN ojt_status = 'Pending'   THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN ojt_status = 'Completed' THEN 1 ELSE 0 END) as completed,
                        COUNT(DISTINCT CASE
                            WHEN company_institution IS NOT NULL
                             AND company_institution != ''
                             AND company_institution != 'To be assigned by HTE'
                            THEN company_institution END) as active_supervisors
                    ")
                    ->first();

                return [
                    'total_students'     => (int) ($ojtCounts->total ?? 0),
                    'ongoing_students'   => (int) ($ojtCounts->ongoing ?? 0),
                    'pending_students'   => (int) ($ojtCounts->pending ?? 0),
                    'completed_students' => (int) ($ojtCounts->completed ?? 0),
                    'active_supervisors' => (int) ($ojtCounts->active_supervisors ?? 0),
                    'partner_companies'  => Office::where('status', 'active')->count(),
                ];
            }
        );

        // Recent activities - Students recently assigned/distributed
        $recentStudents = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->with(['schoolInformation.personalInformation'])
            ->where(function($query) {
                $query->whereNotNull('assigned_office')
                      ->orWhereNotNull('company_institution');
            })
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        // Pending leave requests (we'll create this table later)
        $pendingLeaveRequests = 0; // Placeholder

        // Recent attendance summary
        $attendanceSummary = $this->getAttendanceSummary($coordinatorName);

        // Get skills statistics for bar graph
        $skillsData = $this->getSkillsStatistics($coordinatorName);

        // Get office distribution data
        $officeData = $this->getOfficeDistribution($coordinatorName);

        // Get OJT status distribution data
        $statusData = $this->getStatusDistribution($coordinatorName);

        // Task statistics for coordinator's students
        // Use completed internship records so this reflects post-internship outcomes.
        $studentIds = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->where('ojt_status', 'Completed')
            ->whereNotNull('student_id')
            ->pluck('student_id')
            ->filter()
            ->unique();
        
        // Only query tasks if there are students — single aggregate query
        if ($studentIds->isNotEmpty()) {
            $taskRow = DB::table('tasks')
                ->whereIn('student_id', $studentIds)
                ->whereNotNull('student_id')
                ->selectRaw("
                    SUM(CASE WHEN status = 'Assigned'    THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
                    SUM(CASE WHEN status = 'Completed'   THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'Assigned' AND deadline < CURRENT_TIMESTAMP THEN 1 ELSE 0 END) as overdue
                ")
                ->first();

            $taskStats = [
                'pending'     => (int) ($taskRow->pending ?? 0),
                'in_progress' => (int) ($taskRow->in_progress ?? 0),
                'completed'   => (int) ($taskRow->completed ?? 0),
                'overdue'     => (int) ($taskRow->overdue ?? 0),
            ];
        } else {
            $taskStats = [
                'pending' => 0,
                'in_progress' => 0,
                'completed' => 0,
                'overdue' => 0,
            ];
        }

        // Reuse already-fetched OJT counts
        $evaluationStats = [
            'pending'        => $metrics['pending_students'],
            'ongoing'        => $metrics['ongoing_students'],
            'completed'      => $metrics['completed_students'],
            'total_students' => $metrics['total_students'],
        ];

        // Cache the expensive forecast computation per coordinator for 30 minutes
        $evaluationForecast = \Illuminate\Support\Facades\Cache::remember(
            'coordinator_forecast_' . md5($coordinatorName),
            now()->addMinutes(30),
            fn () => $this->getEvaluationForecast($coordinatorName)
        );

        return view('coordinator.dashboard', compact(
            'metrics', 
            'recentStudents', 
            'pendingLeaveRequests',
            'attendanceSummary',
            'skillsData',
            'officeData',
            'statusData',
            'taskStats',
            'evaluationStats',
            'evaluationForecast'
        ));
    }

    /**
     * Build simple forecasting metrics from evaluation outcomes.
     */
    private function getEvaluationForecast(string $coordinatorName): array
    {
        $studentIds = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->whereNotNull('student_id')
            ->pluck('student_id')
            ->filter()
            ->unique()
            ->values();

        if ($studentIds->isEmpty()) {
            return [
                'evaluated_students' => 0,
                'company_helpfulness' => [],
                'company_skill_signals' => [],
                'company_deployment_forecast' => [],
            ];
        }

        $allEvaluations = SupervisorStudentEvaluation::whereIn('student_id', $studentIds)
            ->whereNotNull('ratings')
            ->get();

        if ($allEvaluations->isEmpty()) {
            return [
                'evaluated_students' => 0,
                'company_helpfulness' => [],
                'company_skill_signals' => [],
                'company_deployment_forecast' => [],
            ];
        }

        // Build company profiles from historical evaluation performance.
        $companyHelpfulness = [];
        $companySkillSignals = [];
        $companyDeploymentForecast = [];
        $groupedByCompany = $allEvaluations
            ->filter(fn ($row) => !empty($row->company_name))
            ->groupBy(fn ($row) => trim((string) $row->company_name));

        foreach ($groupedByCompany as $company => $rows) {
            $dims = $rows->map(fn ($r) => $this->extractRatingDimensions((array) ($r->ratings ?? [])));
            $avgAttendance = round((float) $dims->avg('attendance'), 2);
            $avgPerformance = round((float) $dims->avg('performance'), 2);
            $avgOverall = round((float) $dims->avg('overall'), 2);

            $percentScores = $rows->map(function ($r) {
                if ($r->coord_total_percentage !== null) {
                    return (float) $r->coord_total_percentage;
                }
                return $r->total_points !== null ? (((float) $r->total_points / 60) * 100) : null;
            })->filter(fn ($score) => $score !== null)->values();

            $avgPercent = round((float) $percentScores->avg(), 1);

            $successRate = $rows->filter(function ($r) {
                $percent = $r->coord_total_percentage !== null
                    ? (float) $r->coord_total_percentage
                    : ($r->total_points !== null ? (((float) $r->total_points / 60) * 100) : 0);
                return $percent >= 85;
            })->count() / max(1, $rows->count());

            $helpfulnessScore = round(($avgPercent * 0.7) + (($successRate * 100) * 0.3), 1);

            $companyHelpfulness[] = [
                'company' => $company,
                'score' => $helpfulnessScore,
                'avg_percent' => $avgPercent,
                'students_evaluated' => $rows->count(),
                'attendance' => $avgAttendance,
                'performance' => $avgPerformance,
                'overall' => $avgOverall,
            ];

            $tagCounts = [];
            foreach ($rows as $row) {
                $profile = $this->extractRatingDimensions((array) ($row->ratings ?? []));
                $tags = $this->deriveStrengthTags($row, $profile);
                foreach ($tags as $tag) {
                    if (!isset($tagCounts[$tag])) {
                        $tagCounts[$tag] = 0;
                    }
                    $tagCounts[$tag]++;
                }
            }
            arsort($tagCounts);
            $companySkillSignals[] = [
                'company' => $company,
                'top_skills' => array_slice(array_keys($tagCounts), 0, 4),
                'evaluations' => $rows->count(),
            ];

            // Forecast next deployment fit using historical quality + reliability + confidence + momentum.
            $evaluationCount = $rows->count();
            $confidence = round((1 - exp(-($evaluationCount / 3))) * 100, 1); // saturates near 100 as sample size grows

            // Compare recent performance against earlier performance to infer direction (+/-).
            $orderedScores = $rows
                ->sortBy(fn ($r) => $r->evaluation_date ?? $r->created_at)
                ->map(function ($r) {
                    if ($r->coord_total_percentage !== null) {
                        return (float) $r->coord_total_percentage;
                    }
                    return $r->total_points !== null ? (((float) $r->total_points / 60) * 100) : null;
                })
                ->filter(fn ($score) => $score !== null)
                ->values();

            $momentumDelta = 0.0;
            if ($orderedScores->count() >= 4) {
                $split = (int) floor($orderedScores->count() / 2);
                $earlyAvg = (float) $orderedScores->slice(0, $split)->avg();
                $recentAvg = (float) $orderedScores->slice($split)->avg();
                $momentumDelta = round($recentAvg - $earlyAvg, 1);
            }

            $qualityScore = ($avgPercent * 0.60) + (($successRate * 100) * 0.25) + (($avgPerformance * 20) * 0.15);
            $confidenceFactor = 0.65 + (0.35 * ($confidence / 100)); // reduce volatility for low-sample companies
            $deploymentScore = round(min(100, max(0, ($qualityScore * $confidenceFactor) + ($momentumDelta * 0.40))), 1);

            $companyDeploymentForecast[] = [
                'company' => $company,
                'deployment_score' => $deploymentScore,
                'historical_avg' => $avgPercent,
                'confidence' => $confidence,
                'momentum_delta' => $momentumDelta,
                'evaluations' => $evaluationCount,
            ];
        }

        usort($companyHelpfulness, fn ($a, $b) => $b['score'] <=> $a['score']);
        usort($companyDeploymentForecast, fn ($a, $b) => $b['deployment_score'] <=> $a['deployment_score']);
        usort($companySkillSignals, function ($a, $b) use ($companyHelpfulness) {
            $scoreA = collect($companyHelpfulness)->firstWhere('company', $a['company'])['score'] ?? 0;
            $scoreB = collect($companyHelpfulness)->firstWhere('company', $b['company'])['score'] ?? 0;
            return $scoreB <=> $scoreA;
        });

        // Keep output compact for dashboard card.
        $companyHelpfulness = array_slice($companyHelpfulness, 0, 10);
        $companyDeploymentForecast = array_slice($companyDeploymentForecast, 0, 10);
        $companySkillSignals = array_values(array_filter($companySkillSignals, function ($item) use ($companyDeploymentForecast) {
            $topCompanies = array_map(fn ($r) => $r['company'], $companyDeploymentForecast);
            return in_array($item['company'], $topCompanies, true);
        }));
        $companySkillSignals = array_slice($companySkillSignals, 0, 10);

        return [
            'evaluated_students' => $allEvaluations->pluck('student_id')->filter()->unique()->count(),
            'company_helpfulness' => $companyHelpfulness,
            'company_skill_signals' => $companySkillSignals,
            'company_deployment_forecast' => $companyDeploymentForecast,
        ];
    }

    private function extractRatingDimensions(array $ratings): array
    {
        $attendance = [];
        $performance = [];
        $all = [];

        foreach ($ratings as $key => $value) {
            if (!is_numeric($value)) {
                continue;
            }
            $num = (float) $value;
            $all[] = $num;
            if (str_starts_with((string) $key, 'attendance_')) {
                $attendance[] = $num;
            } elseif (str_starts_with((string) $key, 'performance_')) {
                $performance[] = $num;
            }
        }

        return [
            'attendance' => count($attendance) ? round(array_sum($attendance) / count($attendance), 2) : 0,
            'performance' => count($performance) ? round(array_sum($performance) / count($performance), 2) : 0,
            'overall' => count($all) ? round(array_sum($all) / count($all), 2) : 0,
        ];
    }

    private function deriveStrengthTags(SupervisorStudentEvaluation $row, array $dims): array
    {
        $tags = [];
        if (($dims['attendance'] ?? 0) >= 4.2) {
            $tags[] = 'Punctuality & Reliability';
        }
        if (($dims['performance'] ?? 0) >= 4.2) {
            $tags[] = 'Task Execution';
        }
        if (($dims['overall'] ?? 0) >= 4.0) {
            $tags[] = 'Work Quality';
        }

        $text = strtolower(trim(($row->strengths ?? '') . ' ' . ($row->comments_suggestions ?? '')));
        if (str_contains($text, 'team')) {
            $tags[] = 'Teamwork';
        }
        if (str_contains($text, 'communic')) {
            $tags[] = 'Communication';
        }
        if (str_contains($text, 'initiative')) {
            $tags[] = 'Initiative';
        }
        if (str_contains($text, 'honest')) {
            $tags[] = 'Integrity';
        }
        if (str_contains($text, 'safety')) {
            $tags[] = 'Safety Awareness';
        }

        if (empty($tags)) {
            $tags[] = 'General Adaptability';
        }

        return array_values(array_unique($tags));
    }

    /**
     * Get coordinator's students query
     */
    private function getCoordinatorStudentsQuery($coordinatorName)
    {
        return OjtInfomation::where('coordinator_fname', $coordinatorName);
    }

    /**
     * Get attendance summary for coordinator's students — 2 queries total.
     */
    private function getAttendanceSummary($coordinatorName)
    {
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        if ($studentIds->isEmpty()) {
            return ['today_present' => 0, 'today_total' => 0, 'week_attendance_rate' => 0];
        }

        $today     = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd   = Carbon::now()->endOfWeek();

        // Single query covers today stats + week stats
        $agg = DB::table('daily_time_records')
            ->whereIn('student_id', $studentIds)
            ->where(function ($q) use ($today, $weekStart, $weekEnd) {
                $q->whereDate('date', $today)
                  ->orWhereBetween('date', [$weekStart, $weekEnd]);
            })
            ->selectRaw("
                SUM(CASE WHEN date = ? AND daily_status = 'Present' THEN 1 ELSE 0 END) as today_present,
                SUM(CASE WHEN date = ?                               THEN 1 ELSE 0 END) as today_total,
                SUM(CASE WHEN date BETWEEN ? AND ?                         THEN 1 ELSE 0 END) as week_total,
                SUM(CASE WHEN date BETWEEN ? AND ? AND daily_status IN ('Present','Late') THEN 1 ELSE 0 END) as week_present
            ", [$today, $today, $weekStart, $weekEnd, $weekStart, $weekEnd])
            ->first();

        $weekRate = ($agg->week_total > 0)
            ? round(($agg->week_present / $agg->week_total) * 100, 1)
            : 0;

        return [
            'today_present'       => (int) ($agg->today_present ?? 0),
            'today_total'         => (int) ($agg->today_total ?? 0),
            'week_attendance_rate' => $weekRate,
        ];
    }

    /**
     * Get skills statistics from student profiles — only pulls the one column needed.
     */
    private function getSkillsStatistics($coordinatorName)
    {
        $skills = DB::table('ojt_infomation')
            ->where('coordinator_fname', $coordinatorName)
            ->whereNotNull('skills_specialization')
            ->where('skills_specialization', '!=', '')
            ->pluck('skills_specialization');

        if ($skills->isEmpty()) {
            return [];
        }

        $skillCounts = [];
        foreach ($skills as $raw) {
            foreach (preg_split('/[,;\|\n]+/', $raw) as $skill) {
                $skill = trim($skill);
                if ($skill !== '') {
                    $skillCounts[ucwords(strtolower($skill))] = ($skillCounts[ucwords(strtolower($skill))] ?? 0) + 1;
                }
            }
        }

        arsort($skillCounts);

        return [
            'skills'         => array_slice($skillCounts, 0, 10, true),
            'total_students' => $skills->count(),
        ];
    }

    /**
     * Get office distribution data
     */
    private function getOfficeDistribution($coordinatorName)
    {
        $officeData = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->where('assigned_office', '!=', '')
            ->select('assigned_office', DB::raw('count(*) as student_count'))
            ->groupBy('assigned_office')
            ->orderByDesc('student_count')
            ->get();
        
        if ($officeData->isEmpty()) {
            return [];
        }
        
        $offices = [];
        $counts = [];
        
        foreach ($officeData as $office) {
            $offices[] = $office->assigned_office;
            $counts[] = $office->student_count;
        }
        
        return [
            'offices' => $offices,
            'counts' => $counts,
            'total' => array_sum($counts)
        ];
    }

    /**
     * Get OJT status distribution data
     */
    private function getStatusDistribution($coordinatorName)
    {
        $statusData = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->select('ojt_status', DB::raw('count(*) as student_count'))
            ->groupBy('ojt_status')
            ->get();
        
        if ($statusData->isEmpty()) {
            return [];
        }
        
        $statuses = [];
        $counts = [];
        
        foreach ($statusData as $status) {
            $statuses[] = $status->ojt_status;
            $counts[] = $status->student_count;
        }
        
        return [
            'statuses' => $statuses,
            'counts' => $counts,
            'total' => array_sum($counts)
        ];
    }

    // ==========================================
    // 1. STUDENT MANAGEMENT (CRUD)
    // ==========================================

    /**
     * Redirect to student personal information page
     */
    public function students(Request $request)
    {
        return redirect()->route('coordinator.students.personal.index');
    }

    /**
     * Show form to create a new student
     */
    public function createStudent()
    {
        // Get HTE Admins for assignment
        $hteAdmins = User::whereHas('role', function($q) {
            $q->where('slug', 'hte_admin');
        })->where('is_active', true)->get();
        
        return view('coordinator.students.create', compact('hteAdmins'));
    }

    /**
     * Store a new student
     */
    public function storeStudent(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        
        // Log the incoming request for debugging
        \Log::info('=== COORDINATOR ADD STUDENT START ===');
        \Log::info('Coordinator attempting to add student', [
            'coordinator' => $coordinatorName,
            'all_request_data' => $request->all()
        ]);
        
        // Check if HTE Admin field is present
        if (!$request->has('hte_admin_fname')) {
            \Log::error('HTE Admin field is missing from request!');
        } else {
            \Log::info('HTE Admin field value: ' . $request->input('hte_admin_fname'));
        }
        
        // Validate the request
        $validated = $request->validate([
            // Personal Information
            'student_id' => 'required|string|unique:personal_information,student_id',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'age' => 'required|integer|min:16|max:65',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'person_contact' => 'nullable|string',
            'person_contact_number' => 'nullable|string',
            
            // School Information
            'school_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string',
            'semester' => 'nullable|string',
            'section' => 'nullable|string',
            'student_type' => 'nullable|string',
            'academic_year' => 'nullable|string',
            
            // OJT Information
            'assigned_office' => 'nullable|string|max:255',
            'assigned_office_other' => 'nullable|string|max:255',
            'hte_name' => 'required|string|max:100',
            'hte_admin_fname' => 'required|string|max:255',
            'coordinator_fname' => 'nullable|string|max:255',
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'ojt_status' => 'required|in:Pending,Ongoing,Completed',
            'ojt_start_date' => 'nullable|date',
            'ojt_end_date' => 'nullable|date',
            'required_ojt_hours' => 'nullable|integer|min:0',
            'skills_specialization' => 'nullable|string',
            'memo_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ], [
            'student_id.unique' => 'This student ID already exists. Please use a different student ID.',
            'email.unique' => 'This email address is already in use.',
        ]);
        
        \Log::info('Validation passed, creating student', [
            'student_id' => $validated['student_id'],
            'coordinator' => $coordinatorName
        ]);
        
        try {
            DB::beginTransaction();
            
            // Coordinators cannot assign offices - only Admin can
            // Set default value for new students
            $validated['assigned_office'] = 'To be assigned by Admin';
            
            // Coordinators now assign students to HTE Admin
            // HTE Admin will then assign to supervisors
            // Set supervisor as "To be assigned by HTE Admin" by default
            $validated['supervisor_fname'] = 'To be assigned by HTE Admin';
            
            // Generate IDs for the records
            $nextPerId = (int) (PersonalInformation::max('per_id') ?? 0) + 1;
            $nextSchoolId = (int) (SchoolInformation::max('school_id') ?? 0) + 1;
            $nextOjtId = (int) (OjtInfomation::max('ojt_id') ?? 0) + 1;
            
            // Generate username: fname+lname (no spaces, no dots)
            $firstName = strtolower(trim($validated['fname']));
            $lastName = strtolower(trim($validated['lname']));
            $firstName = preg_replace('/[^a-z0-9]/', '', $firstName);
            $lastName = preg_replace('/[^a-z0-9]/', '', $lastName);
            $username = $firstName . $lastName;
            
            // Create Personal Information
            $personal = PersonalInformation::create([
                'per_id' => $nextPerId,
                'student_id' => $validated['student_id'],
                'fname' => $validated['fname'],
                'lname' => $validated['lname'],
                'date_of_birth' => $validated['date_of_birth'],
                'age' => $validated['age'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'contact_number' => $validated['contact_number'],
                'email' => $validated['email'] ?? null,
                'person_contact' => $validated['person_contact'] ?? null,
                'person_contact_number' => $validated['person_contact_number'] ?? null,
                'username' => $username,
                'password' => '', // Password stored in users table
            ]);
            
            // Create School Information
            $school = SchoolInformation::create([
                'school_id' => $nextSchoolId,
                'student_id' => $validated['student_id'],
                'per_id' => $nextPerId,
                'school_name' => $validated['school_name'],
                'department' => $validated['department'],
                'course' => $validated['course'],
                'year_level' => $validated['year_level'],
                'semester' => $validated['semester'] ?? null,
                'section' => $validated['section'] ?? null,
                'student_type' => $validated['student_type'] ?? null,
                'academic_year' => $validated['academic_year'] ?? null,
            ]);
            
            // Create OJT Information
            // Coordinator assigns student to HTE Admin
            // HTE Admin will later assign to supervisor
            $memoAttachment = $this->storeMemoAttachment($request->file('memo_attachment'));
            $ojt = OjtInfomation::create([
                'ojt_id' => $nextOjtId,
                'student_id' => $validated['student_id'],
                'school_id' => $nextSchoolId,
                'coordinator_fname' => $coordinatorName, // Always use the authenticated coordinator's name
                'coordinator_contact_number' => $validated['coordinator_contact_number'] ?? null,
                'hte_admin_fname' => $validated['hte_admin_fname'],
                'assigned_office' => $validated['assigned_office'] ?? null,
                'hte_name' => $validated['hte_name'],
                'supervisor_fname' => $validated['supervisor_fname'], // Will be "To be assigned by HTE Admin"
                'ojt_status' => $validated['ojt_status'],
                'required_ojt_hours' => $validated['required_ojt_hours'] ?? 486,
                'skills_specialization' => $validated['skills_specialization'] ?? null,
                'memo_attachment_path' => $memoAttachment['path'],
                'memo_attachment_name' => $memoAttachment['name'],
                'ojt_start_date' => $validated['ojt_start_date'] ?? now(),
                'ojt_end_date' => $validated['ojt_end_date'] ?? null,
            ]);
            
            // Create User Account for student
            $studentRole = Role::where('slug', 'ojt_student')->first();
            if ($studentRole) {
                // Email format: firstname.lastname@gmail.com (all lowercase)
                $defaultEmail = strtolower($firstName . '.' . $lastName . '@gmail.com');
                
                User::create([
                    'name' => $validated['fname'] . ' ' . $validated['lname'],
                    'email' => $validated['email'] ?: $defaultEmail,
                    'password' => Hash::make('12345678'), // Default password
                    'role_id' => $studentRole->id,
                    'is_active' => true,
                    'must_change_password' => true,
                    'email_verified_at' => now(),
                ]);
            }
            
            DB::commit();
            
            \Log::info('=== STUDENT CREATED SUCCESSFULLY ===', [
                'student_id' => $validated['student_id'],
                'name' => $validated['fname'] . ' ' . $validated['lname'],
                'coordinator' => $coordinatorName
            ]);
            
            return redirect()->route('coordinator.students.personal.index')
                ->with('status', 'Student added successfully! Default password: 12345678');
                
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            \Log::error('Failed to create student', [
                'coordinator' => $coordinatorName,
                'student_id' => $validated['student_id'] ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withInput()->with('error', 'We could not create the student. Please try again.');
        }
    }

    /**
     * Edit student by OJT ID
     */
    public function editStudentByOjt($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $ojt = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('ojt_id', $ojtId)
            ->where('coordinator_fname', $coordinatorName)
            ->firstOrFail();
        
        $offices = Office::orderBy('name')->get();
        
        // Get HTE Admins for assignment
        $hteAdmins = User::whereHas('role', function($q) {
            $q->where('slug', 'hte_admin');
        })->get();
        
        // Pass as 'student' to match the view
        $student = $ojt;
        
        return view('coordinator.students.edit', compact('student', 'offices', 'hteAdmins'));
    }

    /**
     * Update student by OJT ID
     */
    public function updateStudentByOjt(Request $request, $ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $ojt = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('ojt_id', $ojtId)
            ->where('coordinator_fname', $coordinatorName)
            ->firstOrFail();
        
        // Validate all form fields
        $validated = $request->validate([
            // Personal Information
            'student_id' => 'required|string|max:20',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'age' => 'required|integer|min:16|max:65',
            'gender' => 'required|in:Male,Female,Other',
            'address' => 'required|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'person_contact' => 'nullable|string',
            'person_contact_number' => 'nullable|string',
            
            // School Information
            'school_name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string',
            'semester' => 'required|string',
            'section' => 'required|string',
            'student_type' => 'required|string',
            'academic_year' => 'required|string',
            
            // OJT Information
            'assigned_office' => 'nullable|string|max:255',
            'assigned_office_other' => 'nullable|string|max:50',
            'required_ojt_hours' => 'nullable|integer|min:0',
            'ojt_start_date' => 'required|date',
            'ojt_end_date' => 'nullable|date|after:ojt_start_date',
            'hte_name' => 'nullable|string|max:100',
            'hte_admin_fname' => 'required|string|max:255',
            'supervisor_fname' => 'nullable|string|max:50',
            'coordinator_fname' => 'nullable|string|max:50',
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'skills_specialization' => 'nullable|string|max:100',
            'ojt_status' => 'required|in:Pending,Ongoing,Completed',
            'memo_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Coordinators cannot modify assigned_office - only Admin can
            // Keep the existing value from database
            $validated['assigned_office'] = $ojt->assigned_office;
            
            // Update Personal Information
            $personal = $ojt->schoolInformation->personalInformation;
            $personal->update([
                'student_id' => $validated['student_id'],
                'fname' => $validated['fname'],
                'lname' => $validated['lname'],
                'date_of_birth' => $validated['date_of_birth'],
                'age' => $validated['age'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'contact_number' => $validated['contact_number'],
                'email' => $validated['email'] ?? null,
                'person_contact' => $validated['person_contact'] ?? null,
                'person_contact_number' => $validated['person_contact_number'] ?? null,
            ]);
            
            // Update School Information
            $school = $ojt->schoolInformation;
            $school->update([
                'student_id' => $validated['student_id'],
                'school_name' => $validated['school_name'],
                'department' => $validated['department'],
                'course' => $validated['course'],
                'year_level' => $validated['year_level'],
                'semester' => $validated['semester'],
                'section' => $validated['section'],
                'student_type' => $validated['student_type'],
                'academic_year' => $validated['academic_year'],
            ]);
            
            // Update OJT Information
            $ojtUpdateData = [
                'student_id' => $validated['student_id'],
                'assigned_office' => $validated['assigned_office'] ?? null,
                'required_ojt_hours' => $validated['required_ojt_hours'] ?? 486,
                'ojt_start_date' => $validated['ojt_start_date'],
                'ojt_end_date' => $validated['ojt_end_date'] ?? null,
                'hte_name' => $validated['hte_name'] ?? null,
                'hte_admin_fname' => $validated['hte_admin_fname'],
                'supervisor_fname' => $validated['supervisor_fname'] ?? null,
                'coordinator_fname' => $validated['coordinator_fname'] ?? $coordinatorName,
                'coordinator_contact_number' => $validated['coordinator_contact_number'] ?? null,
                'skills_specialization' => $validated['skills_specialization'] ?? null,
                'ojt_status' => $validated['ojt_status'],
            ];

            if ($request->hasFile('memo_attachment')) {
                $memoAttachment = $this->storeMemoAttachment($request->file('memo_attachment'), $ojt->memo_attachment_path);
                $ojtUpdateData['memo_attachment_path'] = $memoAttachment['path'];
                $ojtUpdateData['memo_attachment_name'] = $memoAttachment['name'];
            }

            $ojt->update($ojtUpdateData);
            
            // Update User record name and email if they changed
            $fullName = $validated['fname'] . ' ' . $validated['lname'];
            $user = User::where('email', $personal->email)->first();
            if ($user) {
                $user->update([
                    'name' => $fullName,
                    'email' => $validated['email'] ?? $personal->email,
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('coordinator.students')
                ->with('success', 'Student information updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return back()->withInput()->with('error', 'We could not update the student. Please try again.');
        }
    }

    /**
     * Delete student by OJT ID
     */
    public function destroyStudentByOjt($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $ojt = OjtInfomation::where('ojt_id', $ojtId)
            ->where('coordinator_fname', $coordinatorName)
            ->firstOrFail();
        
        // Get student's personal information to find associated user account
        $personal = PersonalInformation::where('student_id', $ojt->student_id)->first();
        
        // Delete associated user account first (if exists)
        if ($personal && $personal->email) {
            $studentRole = \App\Models\Role::where('slug', 'ojt_student')->first();
            if ($studentRole) {
                \App\Models\User::where('email', $personal->email)
                    ->where('role_id', $studentRole->id)
                    ->delete();
            }
        }
        
        // Delete personal information (which cascades to school, ojt, etc.)
        if ($personal) {
            $personal->delete();
        } else {
            // If no personal info, just delete the OJT record
            $ojt->delete();
        }
        
        return redirect()->route('coordinator.students')
            ->with('success', 'Student and associated account removed successfully.');
    }

    /**
     * Personal Information Index - Same as Admin but restricted data
     * Only shows students under this coordinator's management
     */
    public function personalIndex(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $q = trim((string) request('q', ''));
        
        // Debug: Log the coordinator name for troubleshooting
        \Log::info('Coordinator viewing students', [
            'coordinator_name' => $coordinatorName,
            'user_id' => Auth::id()
        ]);
        
        // Get students under this coordinator (added by coordinator or supervisors under coordination)
        // Use case-insensitive and trimmed comparison
        $people = PersonalInformation::with(['schoolInformation.ojtInfomation'])
            ->whereHas('schoolInformation.ojtInfomation', function($query) use ($coordinatorName) {
                $query->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_id', 'like', "%$q%")
                      ->orWhere('fname', 'like', "%$q%")
                      ->orWhere('lname', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->appends(['q' => $q]);

        // Calculate statistics for coordinator's students only
        $totalStudents = PersonalInformation::whereHas('schoolInformation.ojtInfomation', function($query) use ($coordinatorName) {
            $query->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);
        })->count();

        // Calculate statistics to match admin view expectations
        $completeProfiles = 0;
        $pendingOJT = 0;
        $ongoingOJT = 0;
        $completedOJT = 0;

        // Get all coordinator's students with OJT info
        $allStudents = PersonalInformation::with(['schoolInformation.ojtInfomation'])
            ->whereHas('schoolInformation.ojtInfomation', function($query) use ($coordinatorName) {
                $query->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);
            })->get();

        foreach ($allStudents as $student) {
            // Check if profile is complete
            if ($student->fname && $student->lname && $student->email && $student->phone && $student->address) {
                $completeProfiles++;
            }

            // Count OJT statuses
            foreach ($student->schoolInformation->ojtInfomation as $ojt) {
                // Case-insensitive and trimmed comparison
                if (strtolower(trim($ojt->coordinator_fname)) === strtolower(trim($coordinatorName))) {
                    switch ($ojt->ojt_status) {
                        case 'Pending':
                            $pendingOJT++;
                            break;
                        case 'Ongoing':
                            $ongoingOJT++;
                            break;
                        case 'Completed':
                            $completedOJT++;
                            break;
                    }
                }
            }
        }

        $statistics = [
            'total' => $allStudents->count(),
            'completeProfiles' => $completeProfiles,
            'pendingOJT' => $pendingOJT,
            'ongoingOJT' => $ongoingOJT,
            'completedOJT' => $completedOJT
        ];

        // Build filter options scoped to coordinator's students
        $coordinatorStudentIds = $allStudents->pluck('student_id');

        $filterOptions = [
            'genders'       => collect(['Male', 'Female']),
            'year_levels'   => \App\Models\SchoolInformation::whereIn('student_id', $coordinatorStudentIds)
                                ->select('year_level')->distinct()->orderBy('year_level')
                                ->pluck('year_level')->filter()->values(),
            'student_types' => \App\Models\SchoolInformation::whereIn('student_id', $coordinatorStudentIds)
                                ->select('student_type')->distinct()->orderBy('student_type')
                                ->pluck('student_type')->filter()->values(),
            'ojt_statuses'  => \App\Models\OjtInfomation::whereIn('student_id', $coordinatorStudentIds)
                                ->select('ojt_status')->distinct()->orderBy('ojt_status')
                                ->pluck('ojt_status')->filter()->values(),
        ];

        // Apply gender/student_type/ojt_status filters to the paginated query
        $people = PersonalInformation::with(['schoolInformation.ojtInfomation'])
            ->whereHas('schoolInformation.ojtInfomation', function($query) use ($coordinatorName) {
                $query->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_id', 'like', "%$q%")
                      ->orWhere('fname', 'like', "%$q%")
                      ->orWhere('lname', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
                });
            })
            ->when(request('gender'), fn($q, $v) => $q->where('gender', $v))
            ->when(request('student_type'), fn($q, $v) => $q->whereHas('schoolInformation', fn($s) => $s->where('student_type', $v)))
            ->when(request('ojt_status'), fn($q, $v) => $q->whereHas('schoolInformation.ojtInfomation', fn($o) => $o->where('ojt_status', $v)))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->appends(request()->query());

        // Use the same admin view but with coordinator data
        return view('students.personal', compact('people', 'statistics', 'filterOptions'));
    }

    /**
     * School Information Index - Same as Admin but restricted data
     */
    public function schoolIndex(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $q = trim((string) request('q', ''));
        
        $schools = SchoolInformation::with(['personalInformation', 'ojtInfomation'])
            ->whereHas('ojtInfomation', function($query) use ($coordinatorName) {
                $query->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('school_name', 'like', "%$q%")
                      ->orWhere('course', 'like', "%$q%")
                      ->orWhere('department', 'like', "%$q%")
                      ->orWhereHas('personalInformation', function ($p) use ($q) {
                          $p->where('student_id', 'like', "%$q%")
                            ->orWhere('fname', 'like', "%$q%")
                            ->orWhere('lname', 'like', "%$q%");
                      });
                });
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->appends(['q' => $q]);

        $totalStudents = SchoolInformation::whereHas('ojtInfomation', function($query) use ($coordinatorName) {
            $query->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);
        })->count();

        // Use the same admin view but with coordinator data
        return view('students.school', compact('schools', 'totalStudents'));
    }

    /**
     * OJT Information Index - Same as Admin but restricted data
     */
    public function ojtIndex(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $q = trim((string) request('q', ''));
        
        $ojts = OjtInfomation::with(['schoolInformation.personalInformation', 'dailyTimeRecords'])
            ->whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]) // Case-insensitive comparison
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

        $totalStudents = OjtInfomation::whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))])->count();

        // Use the same admin view but with coordinator data
        return view('students.ojt', compact('ojts', 'totalStudents'));
    }



    // ==========================================
    // 2. TASK MANAGEMENT (VIEW ONLY)
    // ==========================================

    /**
     * View all tasks assigned to coordinator's students
     * Uses SAME admin layout but with data restrictions (VIEW ONLY)
     */
    public function tasks(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        
        // Get all students with their latest OJT information (coordinator's students only)
        // Use a subquery to get the latest OJT record for each student
        $latestOjtSubquery = DB::table('ojt_infomation as oi2')
            ->select('oi2.student_id', DB::raw('MAX(oi2.ojt_start_date) as max_date'))
            ->where('oi2.coordinator_fname', $coordinatorName)
            ->groupBy('oi2.student_id');

        $query = DB::table('personal_information as pi')
            ->joinSub($latestOjtSubquery, 'latest_ojt', function($join) {
                $join->on('pi.student_id', '=', 'latest_ojt.student_id');
            })
            ->join('ojt_infomation as oi', function($join) use ($coordinatorName) {
                $join->on('pi.student_id', '=', 'oi.student_id')
                     ->on('oi.ojt_start_date', '=', 'latest_ojt.max_date')
                     ->where('oi.coordinator_fname', '=', $coordinatorName);
            })
            ->select(
                'pi.per_id',
                'pi.fname',
                'pi.lname',
                'pi.student_id',
                'pi.email',
                'oi.ojt_status',
                'oi.assigned_office',
                'oi.company_institution as supervisor_fname'
            )
            ->whereNotNull('oi.ojt_status');

        // Apply filters (same as admin)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('pi.email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $query->where('oi.ojt_status', $status);
        }

        if ($request->filled('office')) {
            $query->where('oi.assigned_office', $request->office);
        }

        $students = $query->orderBy('pi.lname')->orderBy('pi.fname')->paginate(25)->appends($request->query());

        // Get filter options (coordinator's data only)
        $offices = DB::table('ojt_infomation')
            ->where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->distinct()
            ->pluck('assigned_office');

        $statuses = ['Pending', 'Ongoing', 'Completed'];

        // Use coordinator-specific view (VIEW ONLY)
        return view('coordinator.tasks', compact('students', 'offices', 'statuses'));
    }

    /**
     * View tasks for a specific student (VIEW ONLY for coordinator)
     * Uses same admin layout but coordinator cannot add/edit/delete tasks
     */
    public function viewStudentTasks($studentId)
    {
        $coordinatorName = Auth::user()->name;

        // Verify student belongs to this coordinator
        $student = PersonalInformation::where('student_id', $studentId)
            ->whereHas('schoolInformation.ojtInfomation', function($q) use ($coordinatorName) {
                $q->where('coordinator_fname', $coordinatorName);
            })
            ->firstOrFail();

        // Get tasks for this student
        $tasks = Task::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        // AJAX request (from modal) — return JSON
        if (request()->ajax()) {
            return response()->json([
                'tasks' => $tasks->map(function ($task) {
                    return [
                        'id'         => $task->id,
                        'title'      => $task->title,
                        'description' => $task->description,
                        'deadline'   => $task->deadline
                            ? \Carbon\Carbon::parse($task->deadline)->timezone('Asia/Manila')->format('F j, Y g:i A')
                            : 'No deadline',
                        'priority'   => $task->priority,
                        'status'     => $task->status,
                        'created_at' => $task->created_at->format('Y-m-d'),
                    ];
                })
            ]);
        }

        // Direct browser request — render the view
        return view('admin.student_tasks_view', compact('student', 'tasks'));
    }

    // ==========================================
    // EVALUATIONS MANAGEMENT (VIEW ONLY)
    // ==========================================

    /**
     * View all evaluations for coordinator's students
     * Shows evaluations from both supervisors and coordinators
     */
    public function evaluations(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        
        // Get students under this coordinator (same as admin but filtered)
        $query = PersonalInformation::with(['schoolInformation.ojtInfomation'])
            ->whereHas('schoolInformation.ojtInfomation', function($q) use ($coordinatorName) {
                $q->where('coordinator_fname', $coordinatorName);
            });

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%")
                  ->orWhere('fname', 'like', "%{$search}%")
                  ->orWhere('lname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->whereHas('schoolInformation.ojtInfomation', function($q) use ($request) {
                $q->where('ojt_status', $request->status);
            });
        }

        if ($request->filled('supervisor')) {
            $query->whereHas('schoolInformation.ojtInfomation', function($q) use ($request) {
                $q->where('company_institution', $request->supervisor);
            });
        }

        if ($request->filled('office')) {
            $query->whereHas('schoolInformation.ojtInfomation', function($q) use ($request) {
                $q->where('assigned_office', $request->office);
            });
        }

        // Filter by evaluator type (supervisor or coordinator)
        if ($request->filled('evaluator_type')) {
            $evaluatorType = $request->evaluator_type;
            $query->whereHas('schoolInformation.ojtInfomation', function($q) use ($evaluatorType) {
                $q->whereHas('evaluations', function($evalQuery) use ($evaluatorType) {
                    $evalQuery->whereHas('evaluator.role', function($roleQuery) use ($evaluatorType) {
                        $roleQuery->where('slug', $evaluatorType);
                    });
                });
            });
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(15)->appends($request->query());

        // Get filter options (coordinator's data only)
        $supervisors = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->whereNotNull('company_institution')
            ->where('company_institution', '!=', 'Not Assigned')
            ->distinct('company_institution')
            ->pluck('company_institution');

        $offices = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->distinct('assigned_office')
            ->pluck('assigned_office');

        $statuses = ['Pending', 'Ongoing', 'Completed'];

        // Use coordinator-specific view (VIEW ONLY)
        return view('coordinator.evaluations', compact('students', 'supervisors', 'offices', 'statuses'));
    }

    /**
     * View individual student evaluation (VIEW ONLY for coordinator)
     * Shows evaluation details in read-only mode
     */
    public function viewStudentEvaluation($evaluationId)
    {
        $coordinatorName = Auth::user()->name;
        
        // Get the evaluation and verify student belongs to this coordinator
        $evaluation = \App\Models\Evaluation::with([
            'personalInformation',
            'ojtInformation',
            'evaluator.role'  // Load evaluator with their role
        ])
        ->whereHas('personalInformation.schoolInformation.ojtInfomation', function($q) use ($coordinatorName) {
            $q->where('coordinator_fname', $coordinatorName);
        })
        ->findOrFail($evaluationId);

        // Get student information
        $student = $evaluation->personalInformation;
        $ojtInfo = $evaluation->ojtInformation;

        // Use coordinator-specific view (VIEW ONLY)
        return view('coordinator.evaluation_show', compact('evaluation', 'student', 'ojtInfo'));
    }

    /**
     * Get all evaluations for a specific student (AJAX endpoint)
     * Returns JSON data for coordinator to view supervisor and coordinator evaluations
     */
    public function getStudentEvaluations($studentId)
    {
        $coordinatorName = Auth::user()->name;
        
        // Verify student belongs to this coordinator
        $belongsToCoordinator = OjtInfomation::where('student_id', $studentId)
            ->where('coordinator_fname', $coordinatorName)
            ->exists();
            
        if (!$belongsToCoordinator) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }
        
        // Get all evaluations for this student (from supervisors and coordinators)
        $evaluations = \App\Models\Evaluation::where('student_id', $studentId)
            ->with(['evaluator.role'])  // Load evaluator with their role
            ->orderBy('evaluation_date', 'desc')
            ->get()
            ->map(function($evaluation) {
                return [
                    'id' => $evaluation->id,
                    'evaluator_name' => $evaluation->evaluator ? $evaluation->evaluator->name : 'Unknown',
                    'evaluator_role' => $evaluation->evaluator && $evaluation->evaluator->role ? $evaluation->evaluator->role->name : 'N/A',
                    'evaluation_date' => $evaluation->evaluation_date ? $evaluation->evaluation_date->format('M d, Y') : null,
                    'evaluation_period' => $evaluation->evaluation_period,
                    'evaluation_type' => $evaluation->evaluation_type,
                    'overall_rating' => $evaluation->overall_rating,
                    'status' => $evaluation->status,
                    'submitted_at' => $evaluation->submitted_at ? $evaluation->submitted_at->format('M d, Y h:i A') : null,
                ];
            });
        
        return response()->json(['evaluations' => $evaluations]);
    }

    // ==========================================
    // 3. ATTENDANCE MONITORING (VIEW ONLY)
    // ==========================================

    /**
     * View attendance records for all coordinator's students
     */
    public function attendanceRecords(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $latestRecordConstraint = "dtr.id = (
            SELECT dtr_latest.id
            FROM daily_time_records as dtr_latest
            WHERE dtr_latest.student_id = dtr.student_id
            ORDER BY dtr_latest.date DESC, dtr_latest.id DESC
            LIMIT 1
        )";

        // Use the EXACT same query structure as admin, but filter by coordinator
        $query = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->leftJoin('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName) // ONLY DIFFERENCE: Filter by coordinator
            ->select(
                'dtr.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'oi.assigned_office',
                'oi.company_institution as supervisor_fname',
                'oi.coordinator_fname',
                'oi.ojt_status'
            );

        $query->whereRaw($latestRecordConstraint);

        // Apply filters (same as admin)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('office')) {
            $query->where('oi.assigned_office', $request->office);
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

        if ($request->filled('week')) {
            $weekStart = \Carbon\Carbon::parse($request->week)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            $query->whereBetween('dtr.date', [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')]);
        }

        // Apply sorting (same as admin)
        $sortBy = $request->get('sort', 'date');
        $sortOrder = $request->get('order', 'desc');

        switch ($sortBy) {
            case 'name':
                $query->orderBy('pi.lname', $sortOrder)->orderBy('pi.fname', $sortOrder);
                break;
            case 'office':
                $query->orderBy('oi.assigned_office', $sortOrder);
                break;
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

        // Get filter options (only for coordinator's students)
        $offices = DB::table('ojt_infomation')
            ->select('assigned_office')
            ->distinct()
            ->where('coordinator_fname', $coordinatorName)
            ->whereNotNull('assigned_office')
            ->orderBy('assigned_office')
            ->pluck('assigned_office');

        $statuses = ['Present', 'Late', 'Absent', 'Excused'];

        // Calculate summary statistics (only for coordinator's students)
        $statsQuery = DB::table('daily_time_records as dtr')
            ->join('personal_information as pi', 'dtr.student_id', '=', 'pi.student_id')
            ->join('ojt_infomation as oi', 'dtr.student_id', '=', 'oi.student_id')
            ->where('oi.coordinator_fname', $coordinatorName)
            ->whereRaw($latestRecordConstraint);

        if ($request->filled('search')) {
            $search = $request->search;
            $statsQuery->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('oi.assigned_office', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('office')) {
            $statsQuery->where('oi.assigned_office', $request->office);
        }

        if ($request->filled('status')) {
            $statsQuery->where('dtr.daily_status', $request->status);
        }

        if ($request->filled('date_from')) {
            $statsQuery->where('dtr.date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $statsQuery->where('dtr.date', '<=', $request->date_to);
        }

        if ($request->filled('week')) {
            $weekStart = \Carbon\Carbon::parse($request->week)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            $statsQuery->whereBetween('dtr.date', [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')]);
        }

        $totalRecords = $attendanceRecords->total();
        $presentCount = (clone $statsQuery)->where('dtr.daily_status', 'Present')->count();
        $lateCount = (clone $statsQuery)->where('dtr.daily_status', 'Late')->count();
        $absentCount = (clone $statsQuery)->where('dtr.daily_status', 'Absent')->count();
        $excusedCount = (clone $statsQuery)->where('dtr.daily_status', 'Excused')->count();

        $attendanceStats = [
            'total_records' => $totalRecords,
            'present' => $presentCount,
            'late' => $lateCount,
            'absent' => $absentCount,
            'excused' => $excusedCount,
            'attendance_rate' => $totalRecords > 0 ? round(($presentCount + $lateCount) / $totalRecords * 100, 1) : 0
        ];

        return view('coordinator.attendance.index', compact('attendanceRecords', 'offices', 'statuses', 'attendanceStats'));
    }

    /**
     * View individual student's attendance details
     */
    public function studentAttendance($studentId, Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');
        
        if (!$studentIds->contains($studentId)) {
            abort(403, 'Unauthorized access to student records.');
        }

        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('student_id', $studentId)
            ->firstOrFail();

        // Handle sorting
        $sort = $request->get('sort', 'date_desc');
        $query = DailyTimeRecord::where('student_id', $studentId);
        
        switch ($sort) {
            case 'date_asc':
                $query->orderBy('date', 'asc');
                break;
            case 'hours_desc':
                $query->orderBy('total_hours', 'desc');
                break;
            case 'hours_asc':
                $query->orderBy('total_hours', 'asc');
                break;
            case 'status':
                $query->orderBy('daily_status', 'asc')->orderBy('date', 'desc');
                break;
            case 'date_desc':
            default:
                $query->orderBy('date', 'desc');
                break;
        }
        
        $attendanceRecords = $query->paginate(30)->appends(['sort' => $sort]);

        $attendanceStats = DailyTimeRecord::getAttendanceSummary($studentId);

        // Calculate weekly attendance data with undertime tracking
        $weeklyData = DailyTimeRecord::where('student_id', $studentId)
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

        return view('coordinator.attendance.student', compact('student', 'attendanceRecords', 'attendanceStats', 'weeklyData'));
    }

    // ==========================================
    // 4. LEAVE / ABSENCE REQUESTS
    // ==========================================

    /**
     * View all leave/absence requests from coordinator's students
     */
    public function leaveRequests(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        // For now, we'll create a simple leave request system using DailyTimeRecord remarks
        // In a full implementation, you'd create a separate leave_requests table
        
        $query = DailyTimeRecord::with(['ojtInformation.schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks');

        // Apply filters
        if ($request->filled('status')) {
            // We'll use supervisor_approved field to track approval status
            if ($request->status === 'pending') {
                $query->where('supervisor_approved', false);
            } elseif ($request->status === 'approved') {
                $query->where('supervisor_approved', true);
            }
        }

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $leaveRequests = $query->orderBy('date', 'desc')->paginate(20);

        // Statistics
        $leaveStats = [
            'total' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->count(),
            'pending' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->where('supervisor_approved', false)
                ->count(),
            'approved' => DailyTimeRecord::whereIn('student_id', $studentIds)
                ->where('daily_status', 'Excused')
                ->whereNotNull('remarks')
                ->where('supervisor_approved', true)
                ->count(),
        ];

        return view('coordinator.leave.index', compact('leaveRequests', 'leaveStats'));
    }

    /**
     * Approve or reject leave request
     */
    public function processLeaveRequest(Request $request, $recordId)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        $leaveRequest = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->where('id', $recordId)
            ->where('daily_status', 'Excused')
            ->firstOrFail();

        $request->validate([
            'action' => 'required|in:approve,reject',
            'coordinator_remarks' => 'nullable|string|max:500',
        ]);

        $approved = $request->action === 'approve';
        
        $leaveRequest->update([
            'supervisor_approved' => $approved,
            'approved_at' => now(),
            'approved_by' => $coordinatorName,
            'remarks' => $leaveRequest->remarks . "\n\nCoordinator Decision: " . 
                        ($approved ? 'APPROVED' : 'REJECTED') . 
                        ($request->coordinator_remarks ? " - " . $request->coordinator_remarks : ''),
        ]);

        $action = $approved ? 'approved' : 'rejected';
        return redirect()->back()->with('success', "Leave request {$action} successfully!");
    }

    // ==========================================
    // 5. REPORTS / SUMMARY
    // ==========================================

    /**
     * Generate comprehensive reports
     */
    public function reports(Request $request)
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        // Date range for reports
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $reportData = [
            // Student Status Distribution
            'student_status' => $this->getCoordinatorStudentsQuery($coordinatorName)
                ->selectRaw('ojt_status, COUNT(*) as count')
                ->groupBy('ojt_status')
                ->get(),

            // Office Distribution
            'office_distribution' => $this->getCoordinatorStudentsQuery($coordinatorName)
                ->whereNotNull('assigned_office')
                ->selectRaw('assigned_office, COUNT(*) as count')
                ->groupBy('assigned_office')
                ->get(),

            // Attendance Summary
            'attendance_summary' => [
                'total_records' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->count(),
                'present' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Present')
                    ->count(),
                'late' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Late')
                    ->count(),
                'absent' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Absent')
                    ->count(),
                'excused' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->count(),
            ],

            // Task Performance
            'task_performance' => [
                'total_tasks' => Task::whereIn('student_id', $studentIds)->count(),
                'completed_tasks' => Task::whereIn('student_id', $studentIds)
                    ->where('status', 'Completed')
                    ->count(),
                'overdue_tasks' => Task::whereIn('student_id', $studentIds)
                    ->where('deadline', '<', now())
                    ->whereNotIn('status', ['Completed'])
                    ->count(),
            ],

            // Leave Requests Summary
            'leave_summary' => [
                'total_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->whereNotNull('remarks')
                    ->count(),
                'approved_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->where('supervisor_approved', true)
                    ->count(),
                'pending_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereBetween('date', [$startDate, $endDate])
                    ->where('daily_status', 'Excused')
                    ->where('supervisor_approved', false)
                    ->count(),
            ],

            // Top Performing Students
            'top_students' => $this->getTopPerformingStudents($studentIds, $startDate, $endDate),

            // Students Needing Attention
            'attention_students' => $this->getStudentsNeedingAttention($studentIds),
        ];

        return view('coordinator.reports.index', compact('reportData', 'startDate', 'endDate'));
    }

    /**
     * Get top performing students based on attendance and task completion
     */
    private function getTopPerformingStudents($studentIds, $startDate, $endDate)
    {
        return OjtInfomation::with(['schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->get()
            ->map(function($student) use ($startDate, $endDate) {
                $attendanceStats = DailyTimeRecord::getAttendanceSummary($student->student_id, $startDate, $endDate);
                $taskStats = [
                    'total' => Task::where('student_id', $student->student_id)->count(),
                    'completed' => Task::where('student_id', $student->student_id)
                        ->where('status', 'Completed')
                        ->count(),
                ];
                
                $student->performance_score = ($attendanceStats['attendance_rate'] * 0.6) + 
                    (($taskStats['total'] > 0 ? ($taskStats['completed'] / $taskStats['total']) * 100 : 0) * 0.4);
                
                return $student;
            })
            ->sortByDesc('performance_score')
            ->take(10);
    }

    /**
     * Get students that need attention (low attendance, overdue tasks, etc.)
     */
    private function getStudentsNeedingAttention($studentIds)
    {
        return OjtInfomation::with(['schoolInformation.personalInformation'])
            ->whereIn('student_id', $studentIds)
            ->get()
            ->filter(function($student) {
                $attendanceStats = DailyTimeRecord::getAttendanceSummary($student->student_id);
                $overdueTasks = Task::where('student_id', $student->student_id)
                    ->where('deadline', '<', now())
                    ->whereNotIn('status', ['Completed'])
                    ->count();
                
                return $attendanceStats['attendance_rate'] < 80 || $overdueTasks > 0;
            })
            ->take(10);
    }

    /**
     * Export reports to Excel/PDF
     */
    public function exportReports(Request $request)
    {
        // Implementation for export functionality
        // This would typically use packages like Laravel Excel or DomPDF
        return redirect()->back()->with('info', 'Export functionality will be implemented soon.');
    }



    // ==========================================
    // ADDITIONAL COORDINATOR FUNCTIONS
    // ==========================================

    /**
     * Manage OJT Assignments - Assign students to supervisors/companies
     */
    public function assignments(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $query = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('coordinator_fname', $coordinatorName);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('ojt_status', $request->status);
        }

        if ($request->filled('office')) {
            $query->where('assigned_office', $request->office);
        }

        $assignments = $query->orderBy('updated_at', 'desc')->paginate(15);

        $availableSupervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        $availableOffices = Office::where('status', 'active')->get();

        return view('coordinator.assignments.index', compact('assignments', 'availableSupervisors', 'availableOffices'));
    }

    /**
     * Assign student to supervisor and office
     */
    public function assignStudent(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $request->validate([
            'ojt_id' => 'required|exists:ojt_infomation,ojt_id',
            'supervisor_name' => 'required|string',
            'assigned_office' => 'required|string',
            'ojt_start_date' => 'nullable|date|after_or_equal:today',
            'ojt_end_date' => 'nullable|date|after:ojt_start_date',
        ]);

        // Verify the student belongs to this coordinator
        $student = OjtInfomation::where('ojt_id', $request->ojt_id)
            ->where('coordinator_fname', $coordinatorName)
            ->firstOrFail();

        $student->update([
            'supervisor_fname' => $request->supervisor_name,
            'assigned_office' => $request->assigned_office,
            'ojt_start_date' => $request->ojt_start_date ?? $student->ojt_start_date,
            'ojt_end_date' => $request->ojt_end_date ?? $student->ojt_end_date,
            'ojt_status' => 'Ongoing',
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Student assignment updated successfully.');
    }

    /**
     * Bulk assign multiple students
     */
    public function bulkAssign(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:ojt_infomation,ojt_id',
            'supervisor_name' => 'required|string',
            'assigned_office' => 'required|string',
        ]);

        // Verify all students belong to this coordinator
        $students = OjtInfomation::whereIn('ojt_id', $request->student_ids)
            ->where('coordinator_fname', $coordinatorName)
            ->get();

        if ($students->count() !== count($request->student_ids)) {
            return redirect()->back()->with('error', 'Some students do not belong to your coordination.');
        }

        // Update all selected students
        OjtInfomation::whereIn('ojt_id', $request->student_ids)
            ->where('coordinator_fname', $coordinatorName)
            ->update([
                'supervisor_fname' => $request->supervisor_name,
                'assigned_office' => $request->assigned_office,
                'ojt_status' => 'Ongoing',
                'updated_at' => now(),
            ]);

        return redirect()->back()->with('success', count($request->student_ids) . ' students assigned successfully.');
    }

    /**
     * Company/Office Management
     */
    public function companies()
    {
        $coordinatorName = Auth::user()->name;

        $companies = $this->getCoordinatorStudentsQuery($coordinatorName)
            ->whereNotNull('assigned_office')
            ->selectRaw('assigned_office, COUNT(*) as student_count, 
                        SUM(CASE WHEN ojt_status = "Ongoing" THEN 1 ELSE 0 END) as active_students,
                        SUM(CASE WHEN ojt_status = "Completed" THEN 1 ELSE 0 END) as completed_students')
            ->groupBy('assigned_office')
            ->get();

        return view('coordinator.companies.index', compact('companies'));
    }

    /**
     * Get coordinator dashboard data for API/AJAX calls
     */
    public function getDashboardData()
    {
        $coordinatorName = Auth::user()->name;
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        return response()->json([
            'metrics' => [
                'total_students' => $studentIds->count(),
                'active_students' => $this->getCoordinatorStudentsQuery($coordinatorName)->where('ojt_status', 'Ongoing')->count(),
                'today_attendance' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->whereDate('date', today())
                    ->where('daily_status', 'Present')
                    ->count(),
                'pending_leave_requests' => DailyTimeRecord::whereIn('student_id', $studentIds)
                    ->where('daily_status', 'Excused')
                    ->where('supervisor_approved', false)
                    ->count(),
            ],
            'recent_activities' => $this->getRecentActivities($coordinatorName),
        ]);
    }

    /**
     * Get recent activities for dashboard
     */
    private function getRecentActivities($coordinatorName)
    {
        $studentIds = $this->getCoordinatorStudentsQuery($coordinatorName)->pluck('student_id');

        $activities = collect();

        // Recent task submissions
        $recentTasks = Task::whereIn('student_id', $studentIds)
            ->where('status', 'Submitted')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentTasks as $task) {
            $activities->push([
                'type' => 'task_submitted',
                'message' => "Task '{$task->title}' submitted",
                'student_id' => $task->student_id,
                'date' => $task->updated_at,
            ]);
        }

        // Recent leave requests
        $recentLeave = DailyTimeRecord::whereIn('student_id', $studentIds)
            ->where('daily_status', 'Excused')
            ->whereNotNull('remarks')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentLeave as $leave) {
            $activities->push([
                'type' => 'leave_request',
                'message' => "Leave request submitted",
                'student_id' => $leave->student_id,
                'date' => $leave->created_at,
            ]);
        }

        return $activities->sortByDesc('date')->take(10)->values();
    }

    // ==========================================
    // FULL CRUD ACCESS - Same as Admin
    // ==========================================



    /**
     * Edit student (Full edit like admin)
     */
    public function editStudent($perId)
    {
        $coordinatorName = Auth::user()->name;
        
        $personal = PersonalInformation::with('schoolInformation.ojtInfomation')
            ->whereHas('schoolInformation.ojtInfomation', function($q) use ($coordinatorName) {
                $q->where('coordinator_fname', $coordinatorName);
            })
            ->findOrFail($perId);
            
        $school = $personal->schoolInformation;
        $ojt = null;
        if ($school) {
            $ojt = OjtInfomation::where('school_id', $school->school_id)
                ->where('coordinator_fname', $coordinatorName)
                ->orderByDesc('ojt_start_date')
                ->first();
        }
        
        // Get HTE Admins for assignment
        $hteAdmins = User::whereHas('role', function($q) {
            $q->where('slug', 'hte_admin');
        })->where('is_active', true)->get();
        
        return view('students.personal_edit', compact('personal', 'school', 'ojt', 'hteAdmins'));
    }

    /**
     * Update student (Full update like admin)
     */
    public function updateStudent(Request $request, $perId)
    {
        $coordinatorName = Auth::user()->name;
        
        $personal = PersonalInformation::whereHas('schoolInformation.ojtInfomation', function($q) use ($coordinatorName) {
            $q->where('coordinator_fname', $coordinatorName);
        })->findOrFail($perId);
        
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

            // School
            'school_name' => 'nullable|string|max:64',
            'department' => 'nullable|string|max:64',
            'course' => 'nullable|string|max:64',
            'year_level' => 'nullable|string|max:40',
            'semester' => 'nullable|string|in:1st Sem,2nd Sem',
            'section' => 'nullable|string|max:40',
            'student_type' => 'nullable|string|max:40',
            'academic_year' => 'nullable|string|max:40',

            // OJT
            'assigned_office' => 'nullable|string|max:40',
            'assigned_office_other' => 'nullable|string|max:40|required_if:assigned_office,Other',
            'required_ojt_hours' => 'nullable|integer|min:0',
            'ojt_start_date' => 'nullable|date',
            'ojt_end_date' => 'nullable|date|after_or_equal:ojt_start_date',
            'ojt_status' => 'nullable|string|in:Pending,Ongoing,Completed',
            'supervisor_fname' => 'nullable|string|max:64',
            'coordinator_fname' => 'nullable|string|max:64',
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'skills_specialization' => 'nullable|string|max:40',
            'memo_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'ojt_id' => 'nullable|integer',
        ]);

        // Update personal info
        $personal->update([
            'fname' => $validated['fname'],
            'lname' => $validated['lname'],
            'age' => $validated['age'] ?? $personal->age,
            'date_of_birth' => $validated['date_of_birth'] ?? $personal->date_of_birth,
            'gender' => $validated['gender'] ?? $personal->gender,
            'email' => $validated['email'] ?? $personal->email,
            'contact_number' => $validated['contact_number'] ?? $personal->contact_number,
            'address' => $validated['address'] ?? $personal->address,
            'person_contact' => $validated['person_contact'] ?? $personal->person_contact,
            'person_contact_number' => $validated['person_contact_number'] ?? $personal->person_contact_number,
        ]);

        // Update school info
        $school = SchoolInformation::where('per_id', $perId)->first();
        if ($school) {
            $school->update([
                'school_name' => $validated['school_name'] ?? $school->school_name,
                'department' => $validated['department'] ?? $school->department,
                'course' => $validated['course'] ?? $school->course,
                'year_level' => $validated['year_level'] ?? $school->year_level,
                'semester' => $validated['semester'] ?? $school->semester,
                'section' => $validated['section'] ?? $school->section,
                'student_type' => $validated['student_type'] ?? $school->student_type,
                'academic_year' => $validated['academic_year'] ?? $school->academic_year,
            ]);

            // Update OJT info
            $ojtQuery = OjtInfomation::where('school_id', $school->school_id)
                ->where('coordinator_fname', $coordinatorName)
                ->orderByDesc('ojt_start_date');

            if (!empty($validated['ojt_id'])) {
                $ojtQuery->where('ojt_id', $validated['ojt_id']);
            }

            $ojt = $ojtQuery->first();
                
            if ($ojt) {
                $ojtUpdateData = [
                    'assigned_office' => ($validated['assigned_office'] === 'Other')
                        ? ($validated['assigned_office_other'] ?? $ojt->assigned_office)
                        : ($validated['assigned_office'] ?? $ojt->assigned_office),
                    'required_ojt_hours' => $validated['required_ojt_hours'] ?? $ojt->required_ojt_hours,
                    'ojt_start_date' => $validated['ojt_start_date'] ?? $ojt->ojt_start_date,
                    'ojt_end_date' => $validated['ojt_end_date'] ?? $ojt->ojt_end_date,
                    'supervisor_fname' => $validated['supervisor_fname'] ?? $ojt->supervisor_fname,
                    'coordinator_fname' => $validated['coordinator_fname'] ?? $ojt->coordinator_fname,
                    'coordinator_contact_number' => $validated['coordinator_contact_number'] ?? $ojt->coordinator_contact_number,
                    'skills_specialization' => $validated['skills_specialization'] ?? $ojt->skills_specialization,
                    'ojt_status' => $validated['ojt_status'] ?? $ojt->ojt_status,
                ];

                if ($request->hasFile('memo_attachment')) {
                    $memoAttachment = $this->storeMemoAttachment($request->file('memo_attachment'), $ojt->memo_attachment_path);
                    $ojtUpdateData['memo_attachment_path'] = $memoAttachment['path'];
                    $ojtUpdateData['memo_attachment_name'] = $memoAttachment['name'];
                }

                $ojt->update($ojtUpdateData);
            }
        }

        return redirect()->route('coordinator.students.personal.index')->with('status', 'Student updated successfully.');
    }

    /**
     * Delete student (Full delete like admin)
     */
    public function deleteStudent($perId)
    {
        $coordinatorName = Auth::user()->name;
        
        $personal = PersonalInformation::whereHas('schoolInformation.ojtInfomation', function($q) use ($coordinatorName) {
            $q->where('coordinator_fname', $coordinatorName);
        })->findOrFail($perId);
        
        $this->deleteStudentRecord($personal);
        
        return redirect()->route('coordinator.students.personal.index')->with('status', 'Student deleted successfully.');
    }

    /**
     * Delete school record
     */
    public function destroySchool($schoolId)
    {
        $coordinatorName = Auth::user()->name;
        
        $school = SchoolInformation::whereHas('ojtInfomation', function($q) use ($coordinatorName) {
            $q->where('coordinator_fname', $coordinatorName);
        })->where('school_id', $schoolId)->firstOrFail();
        
        $personal = PersonalInformation::findOrFail($school->per_id);
        $this->deleteStudentRecord($personal);
        
        return redirect()->route('coordinator.students.school.index')->with('status', 'Student and all related records deleted successfully.');
    }

    /**
     * Delete OJT record
     */
    public function destroyOjt($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $ojt = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();
            
        $school = SchoolInformation::where('school_id', $ojt->school_id)->firstOrFail();
        $personal = PersonalInformation::findOrFail($school->per_id);
        $this->deleteStudentRecord($personal);
        
        return redirect()->route('coordinator.students.ojt.index')->with('status', 'Student and all related records deleted successfully.');
    }

    /**
     * Create OJT for existing student
     */
    public function createOjt($perId)
    {
        $coordinatorName = Auth::user()->name;
        
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        
        return view('students.ojt', compact('personal'));
    }

    /**
     * Store OJT for existing student
     */
    public function storeOjt(Request $request, $perId)
    {
        $coordinatorName = Auth::user()->name;
        
        $personal = PersonalInformation::with('schoolInformation')->findOrFail($perId);
        $school = $personal->schoolInformation;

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
            'coordinator_contact_number' => ['nullable','string','regex:/^09\d{9}$/'],
            'skills_specialization' => 'nullable|string|max:40',
            'ojt_status' => 'required|string|max:40',
        ]);

        $nextId = ((int) (OjtInfomation::max('ojt_id') ?? 0)) + 1;

        OjtInfomation::create(array_merge($validated, [
            'ojt_id' => $nextId,
            'student_id' => $personal->student_id,
            'coordinator_fname' => $coordinatorName, // Force coordinator name
            'register_at' => now(),
            'school_id' => $school->school_id,
        ]));

        return redirect()->route('coordinator.students.ojt.index')->with('status', 'OJT added.');
    }

    /**
     * Update OJT Status
     */
    public function updateOJTStatus(Request $request, $ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $request->validate([
            'status' => 'required|in:Pending,Ongoing,Completed'
        ]);

        $ojt = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();

        $ojt->ojt_status = $request->status;
        $ojt->manual_status_override = true;
        $ojt->status_last_modified = now();
        $ojt->status_modified_by = auth()->id();
        $ojt->save();

        return response()->json([
            'success' => true,
            'message' => 'OJT status updated successfully',
            'new_status' => $request->status
        ]);
    }

    /**
     * Get suggested OJT status
     */
    public function getSuggestedOJTStatus($ojtId)
    {
        $coordinatorName = Auth::user()->name;
        
        $ojt = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->where('ojt_id', $ojtId)
            ->firstOrFail();

        $suggestedStatus = 'Pending';
        
        if ($ojt->hours_rendered >= $ojt->required_ojt_hours) {
            $suggestedStatus = 'Completed';
        } elseif ($ojt->hours_rendered > 0) {
            $suggestedStatus = 'Ongoing';
        }

        return response()->json([
            'suggested_status' => $suggestedStatus,
            'hours_rendered' => $ojt->hours_rendered,
            'required_hours' => $ojt->required_ojt_hours,
            'completion_percentage' => $ojt->required_ojt_hours > 0 
                ? round(($ojt->hours_rendered / $ojt->required_ojt_hours) * 100, 1) 
                : 0
        ]);
    }

    // ==========================================
    // OFFICES MANAGEMENT (FULL CRUD - Same as Admin)
    // ==========================================

    /**
     * Display offices management page (Only offices with coordinator's students)
     */
    public function manageOffices(Request $request)
    {
        $coordinatorName = Auth::user()->name;

        $coordinatorOjtQuery = OjtInfomation::whereRaw('LOWER(TRIM(coordinator_fname)) = ?', [strtolower(trim($coordinatorName))]);

        // 1) Direct office assignment on coordinator's students.
        $assignedOfficeNames = (clone $coordinatorOjtQuery)
            ->whereNotNull('assigned_office')
            ->where('assigned_office', '!=', '')
            ->pluck('assigned_office')
            ->map(fn ($office) => strtolower(trim((string) $office)))
            ->filter(fn ($office) => $office !== '' && !in_array($office, [
                'to be assigned by admin',
                'to be assigned by hte admin',
                'n/a',
                'na',
            ], true))
            ->unique()
            ->values();

        // 2) HTE Admins handling coordinator's students.
        $hteAdminNames = (clone $coordinatorOjtQuery)
            ->whereNotNull('hte_admin_fname')
            ->where('hte_admin_fname', '!=', '')
            ->pluck('hte_admin_fname')
            ->map(fn ($name) => strtolower(trim((string) $name)))
            ->filter()
            ->unique()
            ->values();

        // 3) Supervisors handling coordinator's students (stored in company_institution/supervisor field).
        $supervisorNames = (clone $coordinatorOjtQuery)
            ->whereNotNull('company_institution')
            ->where('company_institution', '!=', '')
            ->where('company_institution', '!=', 'To be assigned by HTE')
            ->pluck('company_institution')
            ->map(fn ($name) => strtolower(trim((string) $name)))
            ->filter()
            ->unique()
            ->values();

        $offices = Office::with('supervisor')
            ->withCount('students');

        // Scope coordinator office view to offices connected to their students:
        // by assigned office name, by HTE admin owner, or by supervisor assignment.
        if ($assignedOfficeNames->isNotEmpty() || $hteAdminNames->isNotEmpty() || $supervisorNames->isNotEmpty()) {
            $offices->where(function ($query) use ($assignedOfficeNames, $hteAdminNames, $supervisorNames) {
                if ($assignedOfficeNames->isNotEmpty()) {
                    $query->orWhereIn(DB::raw('LOWER(TRIM(name))'), $assignedOfficeNames->all());
                }

                if ($hteAdminNames->isNotEmpty()) {
                    $query->orWhereHas('createdByHteAdmin', function ($hteQuery) use ($hteAdminNames) {
                        $hteQuery->whereIn(DB::raw('LOWER(TRIM(name))'), $hteAdminNames->all());
                    });
                }

                if ($supervisorNames->isNotEmpty()) {
                    $query->orWhereIn(DB::raw('LOWER(TRIM(supervisor_name))'), $supervisorNames->all())
                        ->orWhereHas('supervisor', function ($supervisorQuery) use ($supervisorNames) {
                            $supervisorQuery->whereIn(DB::raw('LOWER(TRIM(name))'), $supervisorNames->all());
                        });
                }
            });
        }

        if ($request->filled('status')) {
            $offices->where('status', $request->status);
        }

        if ($request->filled('supervisor_filter')) {
            if ($request->supervisor_filter === 'assigned') {
                $offices->where(function ($q) {
                    $q->whereNotNull('supervisor_id')
                      ->orWhere(function ($supervisorQuery) {
                          $supervisorQuery->whereNotNull('supervisor_name')
                              ->where('supervisor_name', '!=', '');
                      });
                });
            }

            if ($request->supervisor_filter === 'unassigned') {
                $offices->whereNull('supervisor_id')
                    ->where(function ($q) {
                        $q->whereNull('supervisor_name')
                          ->orWhere('supervisor_name', '');
                    });
            }
        }

        if ($request->filled('capacity_filter')) {
            $subquery = '(select count(*) from "ojt_infomation" where "offices"."name" = "ojt_infomation"."assigned_office" and "ojt_infomation"."deleted_at" is null)';
            if ($request->capacity_filter === 'available') {
                $offices->whereRaw($subquery . ' < capacity');
            }

            if ($request->capacity_filter === 'full') {
                $offices->whereRaw($subquery . ' >= capacity');
            }
        }

        $offices = $offices->paginate(15)->appends($request->all());
        
        $supervisors = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->get();

        return view('coordinator.offices', compact('offices', 'supervisors'));
    }

    /**
     * Store a new office (DISABLED - Coordinators have view-only access)
     */
    public function createOffice(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Coordinators do not have permission to create offices.'
            ], 403);
        }

        return redirect()->route('coordinator.offices')
            ->with('error', 'Coordinators do not have permission to create offices.');
    }

    /**
     * Show office details (View-only for coordinators)
     */
    public function showOffice(Office $office)
    {
        $coordinatorName = Auth::user()->name;
        
        // Check if this office has any of the coordinator's students
        $hasCoordinatorStudents = OjtInfomation::where('coordinator_fname', $coordinatorName)
            ->where('assigned_office', $office->name)
            ->exists();
        
        if (!$hasCoordinatorStudents) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have access to view this office.'
                ], 403);
            }
            
            return redirect()->route('coordinator.offices')
                ->with('error', 'You do not have access to view this office.');
        }
        
        $office->load('supervisor', 'students');
        
        if (request()->expectsJson()) {
            return response()->json([
                'office' => $office,
                'students_count' => $office->students->count(),
                'available_slots' => $office->available_slots
            ]);
        }

        return view('coordinator.office_show', compact('office'));
    }

    /**
     * Show edit form for office (DISABLED - Coordinators have view-only access)
     */
    public function editOffice(Office $office)
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Coordinators do not have permission to edit offices.'
            ], 403);
        }

        return redirect()->route('coordinator.offices')
            ->with('error', 'Coordinators do not have permission to edit offices.');
    }

    /**
     * Update office (DISABLED - Coordinators have view-only access)
     */
    public function updateOffice(Request $request, Office $office)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Coordinators do not have permission to update offices.'
            ], 403);
        }

        return redirect()->route('coordinator.offices')
            ->with('error', 'Coordinators do not have permission to update offices.');
    }

    /**
     * Delete office (DISABLED - Coordinators have view-only access)
     */
    public function deleteOffice(Office $office)
    {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Coordinators do not have permission to delete offices.'
            ], 403);
        }

        return redirect()->route('coordinator.offices')
            ->with('error', 'Coordinators do not have permission to delete offices.');
    }

    /**
     * OJT Feedback - View Only (Coordinator sees all feedback)
     */
    public function ojtFeedback(Request $request)
    {
        $query = DB::table('ojt_feedback as of')
            ->join('personal_information as pi', 'of.student_id', '=', 'pi.student_id')
            ->leftJoin('offices as o', 'of.office_id', '=', 'o.id')
            ->leftJoin('users as u', 'of.reviewed_by', '=', 'u.id')
            ->select(
                'of.*',
                'pi.fname',
                'pi.lname',
                'pi.student_id as student_number',
                'o.name as office_name',
                'u.name as reviewer_name'
            );

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pi.fname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.lname', 'LIKE', "%{$search}%")
                  ->orWhere('pi.student_id', 'LIKE', "%{$search}%")
                  ->orWhere('o.name', 'LIKE', "%{$search}%")
                  ->orWhere('of.feedback', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('of.status', $request->status);
        }

        if ($request->filled('office')) {
            $query->where('of.office_id', $request->office);
        }

        if ($request->filled('rating')) {
            $query->where('of.rating', $request->rating);
        }

        if ($request->filled('type')) {
            $query->where('of.feedback_type', $request->type);
        }

        $feedbacks = $query->orderBy('of.created_at', 'desc')->paginate(20)->appends($request->query());

        // Get filter options
        $offices = Office::orderBy('name')->get();
        
        // Statistics
        $stats = [
            'total' => DB::table('ojt_feedback')->count(),
            'pending' => DB::table('ojt_feedback')->where('status', 'pending')->count(),
            'reviewed' => DB::table('ojt_feedback')->where('status', 'reviewed')->count(),
            'resolved' => DB::table('ojt_feedback')->where('status', 'resolved')->count(),
            'avg_rating' => round(DB::table('ojt_feedback')->whereNotNull('rating')->avg('rating'), 1)
        ];

        return view('coordinator.ojt_feedback', compact('feedbacks', 'offices', 'stats'));
    }

    /**
     * View single feedback detail (View Only)
     */
    public function viewFeedback($id)
    {
        $feedback = DB::table('ojt_feedback as of')
            ->join('personal_information as pi', 'of.student_id', '=', 'pi.student_id')
            ->leftJoin('offices as o', 'of.office_id', '=', 'o.id')
            ->leftJoin('ojt_infomation as oi', 'pi.student_id', '=', 'oi.student_id')
            ->leftJoin('users as u', 'of.reviewed_by', '=', 'u.id')
            ->select(
                'of.*',
                'pi.fname',
                'pi.lname',
                'pi.email',
                'pi.student_id as student_number',
                'o.name as office_name',
                'o.address as office_address',
                'oi.company_institution as supervisor_fname',
                'oi.ojt_status',
                'u.name as reviewer_name'
            )
            ->where('of.id', $id)
            ->first();

        if (!$feedback) {
            abort(404, 'Feedback not found');
        }

        return view('coordinator.feedback_view', compact('feedback'));
    }
}
