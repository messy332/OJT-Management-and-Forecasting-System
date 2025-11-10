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
    public function index()
    {
        $evaluations = Evaluation::with(['personalInformation', 'ojtInformation', 'evaluator'])
            ->latest()
            ->paginate(15);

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

        // Fetch OJT information with related data
        $student = OjtInfomation::with(['schoolInformation.personalInformation'])
            ->where('student_id', $studentId)
            ->first();
        
        if (!$student) {
            \Log::warning('Student not found', ['student_id' => $studentId]);
            return redirect()->back()->with('error', "Student with ID {$studentId} not found");
        }
        
        \Log::info('Student found', [
            'student_id' => $student->student_id,
            'ojt_id' => $student->ojt_id
        ]);

        return view('admin.student_evaluation_create', compact('student'));
    }

    /**
     * Store a newly created evaluation
     */
    public function store(Request $request, $studentId)
    {
        $validated = $request->validate([
            'evaluation_period' => 'required|string|max:255',
            'technical_skills' => 'required|integer|min:1|max:5',
            'work_quality' => 'required|integer|min:1|max:5',
            'communication' => 'required|integer|min:1|max:5',
            'teamwork' => 'required|integer|min:1|max:5',
            'punctuality' => 'required|integer|min:1|max:5',
            'initiative' => 'required|integer|min:1|max:5',
            'overall_performance' => 'required|integer|min:1|max:5',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'comments' => 'nullable|string',
        ]);

        // Get OJT information
        $ojtInfo = OjtInfomation::where('student_id', $studentId)->first();
        
        if (!$ojtInfo) {
            return redirect()->back()->with('error', 'Student OJT information not found');
        }

        $evaluation = Evaluation::create([
            'student_id' => $studentId,
            'ojt_id' => $ojtInfo->ojt_id,
            'evaluator_id' => Auth::id(),
            'evaluation_date' => now(),
            'evaluation_period' => $validated['evaluation_period'],
            'technical_skills_rating' => $validated['technical_skills'],
            'work_quality_rating' => $validated['work_quality'],
            'communication_rating' => $validated['communication'],
            'teamwork_rating' => $validated['teamwork'],
            'punctuality_rating' => $validated['punctuality'],
            'initiative_rating' => $validated['initiative'],
            'professionalism_rating' => $validated['overall_performance'],
            'strengths' => $validated['strengths'],
            'areas_for_improvement' => $validated['areas_for_improvement'],
            'recommendations' => $validated['recommendations'],
            'comments' => $validated['comments'],
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Calculate overall rating
        $evaluation->overall_rating = $evaluation->calculateOverallRating();
        $evaluation->save();

        return redirect()->route('admin.student.evaluation.view', $studentId)
            ->with('success', 'Evaluation submitted successfully!');
    }

    /**
     * Display the specified evaluation
     */
    public function show(Evaluation $evaluation)
    {
        $evaluation->load(['personalInformation', 'ojtInformation', 'evaluator']);
        
        return view('evaluations.show', compact('evaluation'));
    }

    /**
     * Show the form for editing the specified evaluation
     */
    public function edit(Evaluation $evaluation)
    {
        if (!$evaluation->isEditable()) {
            return redirect()->back()->with('error', 'This evaluation cannot be edited');
        }

        $student = $evaluation->personalInformation;
        $ojtInfo = $evaluation->ojtInformation;

        return view('evaluations.edit', compact('evaluation', 'student', 'ojtInfo'));
    }

    /**
     * Update the specified evaluation
     */
    public function update(Request $request, Evaluation $evaluation)
    {
        if (!$evaluation->isEditable()) {
            return redirect()->back()->with('error', 'This evaluation cannot be edited');
        }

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

    public function viewEvaluation($student_id)
    {
        $evaluation = Evaluation::where('student_id', $student_id)->first();

        if (!$evaluation) {
            return redirect()->back()->with('error', 'Evaluation not found for this student.');
        }

        $evaluation->load(['personalInformation', 'ojtInformation', 'evaluator']);
        
        return view('evaluations.show', compact('evaluation'));
    }

    /**
     * Remove the specified evaluation
     */
    public function destroy(Evaluation $evaluation)
    {
        if (!$evaluation->isEditable()) {
            return redirect()->back()->with('error', 'This evaluation cannot be deleted');
        }

        $evaluation->delete();

        return redirect()->route('evaluations.index')
            ->with('success', 'Evaluation deleted successfully');
    }
}
