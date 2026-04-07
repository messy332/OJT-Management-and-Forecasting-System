<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentSupervisorEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'student_name',
        'course',
        'year_level',
        'company_name',
        'department',
        'monitoring_date',
        'ratings',
        'problems_met',
        'other_concerns',
        'signature_name',
        'submitted_by_user_id',
        'status',
    ];

    protected $casts = [
        'monitoring_date' => 'date',
        'ratings' => 'array',
    ];
}
