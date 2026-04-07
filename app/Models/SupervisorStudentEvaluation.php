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
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'ratings' => 'array',
    ];
}
