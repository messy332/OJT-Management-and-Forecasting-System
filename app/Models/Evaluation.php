<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'ojt_id',
        'student_id',
        'evaluator_id',
        'evaluator_type',
        'evaluation_date',
        'technical_skills',
        'work_quality',
        'punctuality',
        'communication',
        'teamwork',
        'initiative',
        'professionalism',
        'overall_rating',
        'comments',
        'recommendations',
        'status',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'technical_skills' => 'integer',
        'work_quality' => 'integer',
        'punctuality' => 'integer',
        'communication' => 'integer',
        'teamwork' => 'integer',
        'initiative' => 'integer',
        'professionalism' => 'integer',
        'overall_rating' => 'decimal:2',
    ];

    /**
     * Get the OJT information for this evaluation
     */
    public function ojtInformation()
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }

    /**
     * Get the student for this evaluation
     */
    public function student()
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }

    /**
     * Get the evaluator (user who created the evaluation)
     */
    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    /**
     * Calculate overall rating from individual scores
     */
    public function calculateOverallRating()
    {
        $scores = [
            $this->technical_skills,
            $this->work_quality,
            $this->punctuality,
            $this->communication,
            $this->teamwork,
            $this->initiative,
            $this->professionalism,
        ];

        $validScores = array_filter($scores, function($score) {
            return $score !== null && $score > 0;
        });

        if (empty($validScores)) {
            return 0;
        }

        return round(array_sum($validScores) / count($validScores), 2);
    }

    /**
     * Scope for pending evaluations
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed evaluations
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for evaluations by a specific evaluator
     */
    public function scopeByEvaluator($query, $evaluatorId)
    {
        return $query->where('evaluator_id', $evaluatorId);
    }

    /**
     * Scope for evaluations of a specific student
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }
}
