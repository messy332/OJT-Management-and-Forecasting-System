<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\PersonalInformation;
use App\Models\OjtInfomation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    /**
     * Display a listing of evaluations
     */
    public function index(Request $request)
    {
        $query = Evaluation::with(['personalInformation', 'ojtInformation', 'evaluator']);

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('student_id', 'LIKE', "%{$search}%")
                  ->orWhereHas('personalInformation', function($q) use ($search) {
                      $q->where('fname', 'LIKE', "%{$search}%")
                        ->orWhere('lname', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('evaluator', function($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $evaluations = $query->latest()->paginate(15)->appends($request->query());

        return view('evaluations.index', compact('evaluations'));
    }

    /**
     * Show the form for creating a new evaluation
     */
    public function create(Request $request, $studentId = null)
    {
        // Get student_id from route parameter or query string
        $studentId = $studentId ?? $request->query('student_id');
        
        \Log::info('EvaluationController::create called', [
            'studentId_param' => $studentId,
            'request_url' => $request->fullUrl(),
            'route_params' => $request->route()->parameters()
        ]);
        
        if (!$studentId) {
            \Log::warning('Student ID is missing');
            return redirect()->back()->with('error', 'Student ID is required');
        }

        $student = PersonalInformation::where('student_id', $studentId)->first();
        
        if (!$student) {
            \Log::warning('Student not found', ['student_id' => $studentId]);
            return redirect()->back()->with('error', "Student with ID {$studentId} not found");
        }
        
        \Log::info('Student found', [
            'student_id' => $student->student_id,
            'name' => $student->fname . ' ' . $student->lname
        ]);
        
        $ojtInfo = OjtInfomation::where('student_id', $studentId)->first();

        return view('evaluations.create', compact('student', 'ojtInfo'));
    }

    /**
     * Store a newly created evaluation
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role ? $user->role->slug : null;
        
        $validated = $request->validate([
            'student_id' => 'required|string|exists:personal_information,student_id',
            'ojt_id' => 'nullable|exists:ojt_infomation,ojt_id',
            'evaluation_date' => 'required|date',
            // Part I - Supervisor fields
            'part1_reports_on_time' => 'nullable|integer|min:1|max:5',
            'part1_reports_regularly' => 'nullable|integer|min:1|max:5',
            'part1_request_permission' => 'nullable|integer|min:1|max:5',
            'part1_knows_work_well' => 'nullable|integer|min:1|max:5',
            'part1_completes_assignment' => 'nullable|integer|min:1|max:5',
            'part1_works_with_speed' => 'nullable|integer|min:1|max:5',
            'part1_ensures_quality' => 'nullable|integer|min:1|max:5',
            'part1_produces_output' => 'nullable|integer|min:1|max:5',
            'part1_displays_resourcefulness' => 'nullable|integer|min:1|max:5',
            'part1_requires_less_supervision' => 'nullable|integer|min:1|max:5',
            'part1_has_initiative' => 'nullable|integer|min:1|max:5',
            'part1_shows_interest' => 'nullable|integer|min:1|max:5',
            'part1_accepts_suggestions' => 'nullable|integer|min:1|max:5',
            'part1_cooperates_well' => 'nullable|integer|min:1|max:5',
            'part1_exhibits_honesty' => 'nullable|integer|min:1|max:5',
            'part1_follows_instruction' => 'nullable|integer|min:1|max:5',
            'part1_observes_safety' => 'nullable|integer|min:1|max:5',
            'part1_accepts_responsibility' => 'nullable|integer|min:1|max:5',
            'part1_respects_superiors' => 'nullable|integer|min:1|max:5',
            'part1_shows_friendliness' => 'nullable|integer|min:1|max:5',
            'part1_total_points' => 'nullable|numeric',
            'part1_strengths' => 'nullable|string',
            'part1_weaknesses' => 'nullable|string',
            'part1_comments' => 'nullable|string',
            // Part II - Coordinator fields
            'part2_in_plant_performance' => 'nullable|numeric|min:0|max:100',
            'part2_coordinator_appraisal' => 'nullable|numeric|min:0|max:100',
            'part2_final_grade' => 'nullable|numeric|min:0|max:100',
            'part2_comments' => 'nullable|string',
        ]);

        $evaluationData = [
            'student_id' => $validated['student_id'],
            'ojt_id' => $validated['ojt_id'] ?? null,
            'evaluator_id' => Auth::id(),
            'evaluation_date' => $validated['evaluation_date'],
            'status' => 'draft',
        ];

        // Add Part I data if user can edit Part I
        if (in_array($userRole, ['super_admin', 'supervisor', 'ojt_student'])) {
            $evaluationData = array_merge($evaluationData, [
                'part1_reports_on_time' => $validated['part1_reports_on_time'] ?? null,
                'part1_reports_regularly' => $validated['part1_reports_regularly'] ?? null,
                'part1_request_permission' => $validated['part1_request_permission'] ?? null,
                'part1_knows_work_well' => $validated['part1_knows_work_well'] ?? null,
                'part1_completes_assignment' => $validated['part1_completes_assignment'] ?? null,
                'part1_works_with_speed' => $validated['part1_works_with_speed'] ?? null,
                'part1_ensures_quality' => $validated['part1_ensures_quality'] ?? null,
                'part1_produces_output' => $validated['part1_produces_output'] ?? null,
                'part1_displays_resourcefulness' => $validated['part1_displays_resourcefulness'] ?? null,
                'part1_requires_less_supervision' => $validated['part1_requires_less_supervision'] ?? null,
                'part1_has_initiative' => $validated['part1_has_initiative'] ?? null,
                'part1_shows_interest' => $validated['part1_shows_interest'] ?? null,
                'part1_accepts_suggestions' => $validated['part1_accepts_suggestions'] ?? null,
                'part1_cooperates_well' => $validated['part1_cooperates_well'] ?? null,
                'part1_exhibits_honesty' => $validated['part1_exhibits_honesty'] ?? null,
                'part1_follows_instruction' => $validated['part1_follows_instruction'] ?? null,
                'part1_observes_safety' => $validated['part1_observes_safety'] ?? null,
                'part1_accepts_responsibility' => $validated['part1_accepts_responsibility'] ?? null,
                'part1_respects_superiors' => $validated['part1_respects_superiors'] ?? null,
                'part1_shows_friendliness' => $validated['part1_shows_friendliness'] ?? null,
                'part1_total_points' => $validated['part1_total_points'] ?? null,
                'part1_strengths' => $validated['part1_strengths'] ?? null,
                'part1_weaknesses' => $validated['part1_weaknesses'] ?? null,
                'part1_comments' => $validated['part1_comments'] ?? null,
                'part1_evaluator_id' => Auth::id(),
                'part1_submitted_at' => now(),
            ]);
        }

        // Add Part II data if user can edit Part II
        if (in_array($userRole, ['super_admin', 'coordinator'])) {
            $evaluationData = array_merge($evaluationData, [
                'part2_in_plant_performance' => $validated['part2_in_plant_performance'] ?? null,
                'part2_coordinator_appraisal' => $validated['part2_coordinator_appraisal'] ?? null,
                'part2_final_grade' => $validated['part2_final_grade'] ?? null,
                'part2_comments' => $validated['part2_comments'] ?? null,
                'part2_evaluator_id' => Auth::id(),
                'part2_submitted_at' => now(),
            ]);
        }

        $evaluation = Evaluation::create($evaluationData);

        return redirect()->route('evaluations.show', $evaluation)
            ->with('success', 'Evaluation submitted successfully');
    }

    /**
     * Display the specified evaluation
     */
    public function show(Evaluation $evaluation)
    {
        $user = Auth::user();
        $evaluation->load(['personalInformation', 'ojtInformation', 'evaluator']);
        
        // Check if user is coordinator and verify access
        if ($user->role && $user->role->slug === 'coordinator') {
            $coordinatorName = $user->name;
            
            // Verify the student belongs to this coordinator
            $belongsToCoordinator = OjtInfomation::where('student_id', $evaluation->student_id)
                ->where('coordinator_fname', $coordinatorName)
                ->exists();
                
            if (!$belongsToCoordinator) {
                abort(403, 'Unauthorized access to this evaluation.');
            }
            
            // Use coordinator-specific view (VIEW ONLY)
            $student = $evaluation->personalInformation;
            $ojtInfo = $evaluation->ojtInformation;
            return view('coordinator.evaluation_show', compact('evaluation', 'student', 'ojtInfo'));
        }
        
        // For admin and supervisor, use the standard view
        return view('evaluations.show', compact('evaluation'));
    }

    /**
     * Show the form for editing the specified evaluation
     */
    public function edit(Evaluation $evaluation)
    {
        $student = $evaluation->personalInformation;
        $ojtInfo = $evaluation->ojtInformation;

        return view('evaluations.edit', compact('evaluation', 'student', 'ojtInfo'));
    }

    /**
     * Update the specified evaluation
     */
    public function update(Request $request, Evaluation $evaluation)
    {
        $validated = $request->validate([
            'evaluation_date' => 'required|date',
            'technical_skills_rating' => 'required|integer|min:1|max:5',
            'communication_rating' => 'required|integer|min:1|max:5',
            'teamwork_rating' => 'required|integer|min:1|max:5',
            'punctuality_rating' => 'required|integer|min:1|max:5',
            'initiative_rating' => 'required|integer|min:1|max:5',
            'overall_rating' => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string',
            'recommendations' => 'nullable|string',
        ]);

        $evaluation->update([
            'evaluation_date' => $validated['evaluation_date'],
            'technical_skills_rating' => $validated['technical_skills_rating'],
            'communication_rating' => $validated['communication_rating'],
            'teamwork_rating' => $validated['teamwork_rating'],
            'punctuality_rating' => $validated['punctuality_rating'],
            'initiative_rating' => $validated['initiative_rating'],
            'professionalism_rating' => $validated['overall_rating'],
            'comments' => $validated['comments'],
            'recommendations' => $validated['recommendations'],
        ]);

        // Recalculate overall rating
        $evaluation->overall_rating = $evaluation->calculateOverallRating();
        $evaluation->save();

        return redirect()->route('evaluations.show', $evaluation)
            ->with('success', 'Evaluation updated successfully');
    }

    /**
     * Remove the specified evaluation
     */
    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();

        return redirect()->route('evaluations.index')
            ->with('success', 'Evaluation deleted successfully');
    }
}
