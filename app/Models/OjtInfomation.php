<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OjtInfomation extends Model
{
    use HasFactory;

    protected $table = 'ojt_infomation';

    protected $primaryKey = 'ojt_id';
    
    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'ojt_id',
        'student_id',
        'assigned_office',
        'required_ojt_hours',
        'hours_rendered',
        'ojt_start_date',
        'ojt_end_date',
        'hte_name',
        'company_institution',
        'coordinator_fname',
        'hte_admin_fname',
        'coordinator_contact_number',
        'skills_specialization',
        'ojt_status',
        'register_at',
        'school_id',
        'created_at',
        'updated_at',
    ];

    public function schoolInformation()
    {
        return $this->belongsTo(SchoolInformation::class, 'school_id', 'school_id');
    }

    public function dailyTimeRecords()
    {
        return $this->hasMany(DailyTimeRecord::class, 'ojt_id', 'ojt_id');
    }

    /**
     * Alias for dailyTimeRecords (for backward compatibility)
     */
    public function attendance()
    {
        return $this->dailyTimeRecords();
    }

    /**
     * Get all evaluations for this OJT record
     */
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'ojt_id', 'ojt_id');
    }

    protected $casts = [
        'ojt_start_date' => 'date',
        'ojt_end_date' => 'date',
        'register_at' => 'datetime',
    ];

    /**
     * Accessor for backward compatibility with old column name
     */
    public function getSupervisorFnameAttribute()
    {
        return $this->company_institution;
    }

    /**
     * Mutator for backward compatibility with old column name
     */
    public function setSupervisorFnameAttribute($value)
    {
        $this->attributes['company_institution'] = $value;
    }

    /**
     * Get the automatic OJT status based on dates and hours
     */
    public function getAutoOjtStatusAttribute()
    {
        $today = now()->toDateString();
        $startDate = $this->ojt_start_date ? $this->ojt_start_date->toDateString() : null;
        $endDate = $this->ojt_end_date ? $this->ojt_end_date->toDateString() : null;
        $requiredHours = (int) ($this->required_ojt_hours ?? 0);
        $renderedHours = (int) ($this->hours_rendered ?? 0);

        // If no start date is set, status is Pending
        if (!$startDate) {
            return 'Pending';
        }

        // If today is before start date, status is Pending
        if ($today < $startDate) {
            return 'Pending';
        }

        // If end date is set and today is after end date, check completion
        if ($endDate && $today > $endDate) {
            // If required hours are met, it's Completed, otherwise Ongoing
            return ($renderedHours >= $requiredHours && $requiredHours > 0) ? 'Completed' : 'Ongoing';
        }

        // If today is between start and end date (or no end date), check hours
        if ($requiredHours > 0 && $renderedHours >= $requiredHours) {
            return 'Completed';
        }

        // If started but not completed, it's Ongoing
        return 'Ongoing';
    }

    /**
     * Check if manual override is allowed
     */
    public function canOverrideStatus()
    {
        // Allow manual override in these cases:
        // 1. Early completion (before end date but hours completed)
        // 2. Extensions (after end date but still ongoing)
        // 3. Special circumstances
        return true;
    }

    /**
     * Get suggested status based on automatic rules
     */
    public function getSuggestedStatusAttribute()
    {
        return $this->auto_ojt_status;
    }

    /**
     * Check if current status differs from suggested
     */
    public function getStatusNeedsReviewAttribute()
    {
        return $this->ojt_status !== $this->suggested_status;
    }

    protected static function booted()
    {
        // Only auto-update status for new records or when explicitly requested
        static::creating(function (self $model) {
            if (empty($model->ojt_status)) {
                $model->ojt_status = $model->auto_ojt_status;
            }
        });
    }
}
