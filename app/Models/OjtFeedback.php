<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OjtFeedback extends Model
{
    use HasFactory;

    protected $table = 'ojt_feedback';

    protected $fillable = [
        'ojt_id',
        'student_id',
        'feedback_type',
        'feedback_from',
        'feedback_to',
        'subject',
        'message',
        'rating',
        'status',
        'response',
        'responded_at',
        'responded_by',
    ];

    protected $casts = [
        'rating' => 'integer',
        'responded_at' => 'datetime',
    ];

    /**
     * Get the OJT information for this feedback
     */
    public function ojtInformation()
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }

    /**
     * Get the student for this feedback
     */
    public function student()
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }

    /**
     * Get the user who responded to this feedback
     */
    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    /**
     * Scope for pending feedback
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for responded feedback
     */
    public function scopeResponded($query)
    {
        return $query->where('status', 'responded');
    }

    /**
     * Scope for feedback by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('feedback_type', $type);
    }

    /**
     * Scope for feedback from a specific user
     */
    public function scopeFrom($query, $from)
    {
        return $query->where('feedback_from', $from);
    }

    /**
     * Scope for feedback to a specific user
     */
    public function scopeTo($query, $to)
    {
        return $query->where('feedback_to', $to);
    }
}
