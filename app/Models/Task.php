<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Task extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'student_id',
        'ojt_id',
        'assigned_by',
        'title',
        'description',
        'deadline',
        'priority',
        'status',
        'student_notes',
        'supervisor_feedback',
        'submitted_at',
        'completed_at'
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Relationship to OJT Information
     */
    public function ojtInformation(): BelongsTo
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }

    /**
     * Relationship to Personal Information through student_id
     */
    public function personalInformation(): BelongsTo
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }

    /**
     * Check if task is overdue
     */
    public function getIsOverdueAttribute(): bool
    {
        return $this->deadline < now() && 
               !in_array($this->status, ['Completed', 'Submitted']);
    }

    /**
     * Get days until deadline
     */
    public function getDaysUntilDeadlineAttribute(): int
    {
        return Carbon::parse($this->deadline)->diffInDays(now(), false);
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Assigned' => 'blue',
            'In Progress' => 'yellow',
            'Submitted' => 'purple',
            'Completed' => 'green',
            'Overdue' => 'red',
            default => 'gray'
        };
    }

    /**
     * Get priority color for UI
     */
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'Low' => 'green',
            'Medium' => 'yellow',
            'High' => 'red',
            default => 'gray'
        };
    }

    /**
     * Scope for tasks assigned by a specific supervisor
     */
    public function scopeAssignedBy($query, $supervisorName)
    {
        return $query->where('assigned_by', $supervisorName);
    }

    /**
     * Scope for tasks assigned to a specific student
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope for overdue tasks
     */
    public function scopeOverdue($query)
    {
        return $query->where('deadline', '<', now())
                    ->whereNotIn('status', ['Completed', 'Submitted']);
    }

    /**
     * Scope for pending tasks (not completed)
     */
    public function scopePending($query)
    {
        return $query->whereNotIn('status', ['Completed']);
    }

    /**
     * Auto-update overdue status
     */
    protected static function booted()
    {
        static::retrieved(function ($task) {
            if ($task->is_overdue && $task->status !== 'Overdue' && !in_array($task->status, ['Completed', 'Submitted'])) {
                $task->update(['status' => 'Overdue']);
            }
        });
    }
}
