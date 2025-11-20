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
        $validated = $request->validate([
            'student_id' => 'required|string|exists:personal_information,student_id',
            'ojt_id' => 'nullable|exists:ojt_infomation,ojt_id',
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

        $evaluation = Evaluation::create([
            'student_id' => $validated['student_id'],
            'ojt_id' => $validated['ojt_id'] ?? null,
            'evaluator_id' => Auth::id(),
            'evaluation_date' => $validated['evaluation_date'],
            'technical_skills_rating' => $validated['technical_skills_rating'],
            'communication_rating' => $validated['communication_rating'],
            'teamwork_rating' => $validated['teamwork_rating'],
            'punctuality_rating' => $validated['punctuality_rating'],
            'initiative_rating' => $validated['initiative_rating'],
            'professionalism_rating' => $validated['overall_rating'],
            'comments' => $validated['comments'] ?? null,
            'recommendations' => $validated['recommendations'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Calculate overall rating
        $evaluation->overall_rating = $evaluation->calculateOverallRating();
        $evaluation->save();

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
