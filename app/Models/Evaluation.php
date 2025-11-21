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
        // Part I - Supervisor fields
        'part1_reports_on_time',
        'part1_reports_regularly',
        'part1_request_permission',
        'part1_knows_work_well',
        'part1_completes_assignment',
        'part1_works_with_speed',
        'part1_ensures_quality',
        'part1_produces_output',
        'part1_displays_resourcefulness',
        'part1_requires_less_supervision',
        'part1_has_initiative',
        'part1_shows_interest',
        'part1_accepts_suggestions',
        'part1_cooperates_well',
        'part1_exhibits_honesty',
        'part1_follows_instruction',
        'part1_observes_safety',
        'part1_accepts_responsibility',
        'part1_respects_superiors',
        'part1_shows_friendliness',
        'part1_total_points',
        'part1_strengths',
        'part1_weaknesses',
        'part1_comments',
        'part1_evaluator_id',
        'part1_submitted_at',
        // Part II - Coordinator fields
        'part2_in_plant_performance',
        'part2_coordinator_appraisal',
        'part2_final_grade',
        'part2_comments',
        'part2_evaluator_id',
        'part2_submitted_at',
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
     * Get the Part I evaluator (Supervisor)
     */
    public function part1Evaluator()
    {
        return $this->belongsTo(User::class, 'part1_evaluator_id');
    }

    /**
     * Get the Part II evaluator (Coordinator)
     */
    public function part2Evaluator()
    {
        return $this->belongsTo(User::class, 'part2_evaluator_id');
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

    /**
     * Calculate Part I total points (max 100 points, 20 criteria x 5 points each)
     */
    public function calculatePart1TotalPoints()
    {
        $criteria = [
            $this->part1_reports_on_time,
            $this->part1_reports_regularly,
            $this->part1_request_permission,
            $this->part1_knows_work_well,
            $this->part1_completes_assignment,
            $this->part1_works_with_speed,
            $this->part1_ensures_quality,
            $this->part1_produces_output,
            $this->part1_displays_resourcefulness,
            $this->part1_requires_less_supervision,
            $this->part1_has_initiative,
            $this->part1_shows_interest,
            $this->part1_accepts_suggestions,
            $this->part1_cooperates_well,
            $this->part1_exhibits_honesty,
            $this->part1_follows_instruction,
            $this->part1_observes_safety,
            $this->part1_accepts_responsibility,
            $this->part1_respects_superiors,
            $this->part1_shows_friendliness,
        ];

        $validCriteria = array_filter($criteria, function($rating) {
            return $rating !== null;
        });

        if (empty($validCriteria)) {
            return null;
        }

        return array_sum($validCriteria);
    }

    /**
     * Check if user can edit Part I (Supervisor section)
     * Super Admin: Full access (can edit)
     * Supervisor: Full access (can edit)
     * OJT Student: Full access (can edit)
     * Coordinator: View only (cannot edit)
     * HTE Admin: View only (cannot edit)
     */
    public function canEditPart1($user)
    {
        if (!$user) return false;
        
        $role = $user->role ? $user->role->slug : null;
        
        // Super admin can edit everything
        if ($role === 'super_admin') {
            return true;
        }
        
        // Supervisor can edit Part I
        if ($role === 'supervisor') {
            return true;
        }
        
        // OJT student can edit Part I (feedback form)
        if ($role === 'ojt_student') {
            return true;
        }
        
        // All others (coordinator, hte_admin) can only view Part I, not edit
        return false;
    }

    /**
     * Check if user can view Part I (Supervisor section)
     * All roles can view Part I
     */
    public function canViewPart1($user)
    {
        if (!$user) return false;
        
        $role = $user->role ? $user->role->slug : null;
        
        // Super admin, supervisor, coordinator, hte_admin, and ojt can all view Part I
        return in_array($role, ['super_admin', 'supervisor', 'coordinator', 'hte_admin', 'ojt']);
    }

    /**
     * Check if user can edit Part II (Coordinator section)
     * Super Admin: Full access (can edit)
     * Coordinator: Full access (can edit)
     * Supervisor: View only (cannot edit)
     * HTE Admin: View only (cannot edit)
     * OJT Student: View only (cannot edit)
     */
    public function canEditPart2($user)
    {
        if (!$user) return false;
        
        $role = $user->role ? $user->role->slug : null;
        
        // Super admin can edit everything
        if ($role === 'super_admin') {
            return true;
        }
        
        // Coordinator can edit Part II
        if ($role === 'coordinator') {
            return true;
        }
        
        // All others (supervisor, hte_admin, ojt) can only view Part II, not edit
        return false;
    }

    /**
     * Check if user can view Part II (Coordinator section)
     * All roles can view Part II
     */
    public function canViewPart2($user)
    {
        if (!$user) return false;
        
        $role = $user->role ? $user->role->slug : null;
        
        // Super admin, supervisor, coordinator, hte_admin, and ojt can all view Part II
        return in_array($role, ['super_admin', 'supervisor', 'coordinator', 'hte_admin', 'ojt']);
    }

    /**
     * Check if user can view this evaluation
     */
    public function canView($user)
    {
        if (!$user) return false;
        
        $role = $user->role ? $user->role->slug : null;
        
        // Super admin can view everything
        if ($role === 'super_admin') {
            return true;
        }
        
        // HTE admin can view everything
        if ($role === 'hte_admin') {
            return true;
        }
        
        // Supervisor can view evaluations
        if ($role === 'supervisor') {
            return true;
        }
        
        // Coordinator can view evaluations for their students
        if ($role === 'coordinator') {
            // Check if student belongs to this coordinator
            $belongsToCoordinator = OjtInfomation::where('student_id', $this->student_id)
                ->where('coordinator_fname', $user->name)
                ->exists();
                
            return $belongsToCoordinator;
        }
        
        // OJT student can view their own evaluation
        if ($role === 'ojt') {
            return $this->student_id === $user->student_id;
        }
        
        return false;
    }
}
