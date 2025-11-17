<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OjtFeedback extends Model
{
    protected $table = 'ojt_feedback';

    protected $fillable = [
        'student_id',
        'office_id',
        'feedback',
        'rating',
        'feedback_type',
        'status',
        'admin_response',
        'reviewed_at',
        'reviewed_by'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
