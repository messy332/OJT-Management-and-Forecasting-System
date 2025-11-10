<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'ojt_id',
        'evaluator_id',
        'evaluation_type',
        'evaluation_date',
        'evaluation_period',
        'attendance_rating',
        'punctuality_rating',
        'work_quality_rating',
        'productivity_rating',
        'initiative_rating',
        'teamwork_rating',
        'communication_rating',
        'professionalism_rating',
        'technical_skills_rating',
        'problem_solving_rating',
        'overall_rating',
        'strengths',
        'areas_for_improvement',
        'comments',
        'recommendations',
        'status',
        'submitted_at',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'overall_rating' => 'decimal:2',
    ];

    /**
     * Get the student's personal information
     */
    public function personalInformation()
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }

    /**
     * Get the OJT information
     */
    public function ojtInformation()
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }

    /**
     * Get the student (alias for personalInformation)
     */
    public function student()
    {
        return $this->personalInformation();
    }

    /**
     * Get the evaluator (supervisor/coordinator)
     */
    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    /**
     * Get the approver
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Calculate overall rating from individual ratings
     */
    public function calculateOverallRating()
    {
        $ratings = [
            $this->attendance_rating,
            $this->punctuality_rating,
            $this->work_quality_rating,
            $this->productivity_rating,
            $this->initiative_rating,
            $this->teamwork_rating,
            $this->communication_rating,
            $this->professionalism_rating,
            $this->technical_skills_rating,
            $this->problem_solving_rating,
        ];

        // Filter out null values
        $validRatings = array_filter($ratings, function($rating) {
            return $rating !== null;
        });

        if (empty($validRatings)) {
            return null;
        }

        return round(array_sum($validRatings) / count($validRatings), 2);
    }

    /**
     * Get rating label
     */
    public function getRatingLabel()
    {
        if (!$this->overall_rating) {
            return 'Not Rated';
        }

        if ($this->overall_rating >= 4.5) {
            return 'Outstanding';
        } elseif ($this->overall_rating >= 3.5) {
            return 'Very Good';
        } elseif ($this->overall_rating >= 2.5) {
            return 'Good';
        } elseif ($this->overall_rating >= 1.5) {
            return 'Fair';
        } else {
            return 'Needs Improvement';
        }
    }

    /**
     * Scope for filtering by student
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope for filtering by evaluator
     */
    public function scopeByEvaluator($query, $evaluatorId)
    {
        return $query->where('evaluator_id', $evaluatorId);
    }

    /**
     * Scope for filtering by status
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Check if evaluation is editable
     */
    public function isEditable()
    {
        return $this->status === 'draft';
    }

    /**
     * Submit evaluation
     */
    public function submit()
    {
        $this->update([
            'status' => 'submitted',
            'submitted_at' => now(),
            'overall_rating' => $this->calculateOverallRating(),
        ]);
    }

    /**
     * Approve evaluation
     */
    public function approve($approverId)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approverId,
            'approved_at' => now(),
        ]);
    }
}
