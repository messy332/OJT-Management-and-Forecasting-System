<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupervisorStudentEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'student_name',
        'course_year',
        'company_name',
        'company_address',
        'semester',
        'training_hours',
        'evaluation_date',
        'ratings',
        'total_points',
        'strengths',
        'weaknesses',
        'comments_suggestions',
        'rated_by_name',
        'evaluator_user_id',
        'status',
        'coord_school_year',
        'coord_in_plant_percentage',
        'coord_requirements_percentage',
        'coord_total_percentage',
        'coord_final_grade',
        'coord_rater_name',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'ratings' => 'array',
        'coord_in_plant_percentage' => 'float',
        'coord_requirements_percentage' => 'float',
        'coord_total_percentage' => 'float',
    ];
}
