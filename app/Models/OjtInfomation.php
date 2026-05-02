<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OjtInfomation extends Model
{
    use HasFactory, SoftDeletes;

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
        'memo_attachment_path',
        'memo_attachment_name',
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

    /**
     * Get all expected workdays (Monday-Friday) from start date until today or end date
     */
    public function getExpectedWorkdays()
    {
        if (!$this->ojt_start_date) {
            return collect();
        }

        $startDate = $this->ojt_start_date;
        $endDate = $this->ojt_end_date ? min(now(), $this->ojt_end_date) : now();
        
        // Don't check future dates
        if ($startDate->isFuture()) {
            return collect();
        }

        $workdays = collect();
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            // Only Monday (1) to Friday (5)
            if ($currentDate->dayOfWeek >= 1 && $currentDate->dayOfWeek <= 5) {
                $workdays->push($currentDate->copy());
            }
            $currentDate->addDay();
        }

        return $workdays;
    }

    /**
     * Get dates where student was expected but has no attendance record
     */
    public function getAbsentDays()
    {
        $expectedDays = $this->getExpectedWorkdays();
        $recordedDates = $this->dailyTimeRecords()
            ->pluck('date')
            ->map(fn($date) => $date->format('Y-m-d'));

        return $expectedDays->filter(function ($date) use ($recordedDates) {
            return !$recordedDates->contains($date->format('Y-m-d'));
        });
    }

    /**
     * Get count of absent days
     */
    public function getAbsentDaysCountAttribute()
    {
        return $this->getAbsentDays()->count();
    }

    /**
     * Get count of days with attendance records
     */
    public function getAttendedDaysCountAttribute()
    {
        if (!$this->ojt_start_date) {
            return 0;
        }

        return $this->dailyTimeRecords()
            ->where('date', '>=', $this->ojt_start_date)
            ->where('date', '<=', now())
            ->count();
    }

    /**
     * Calculate projected end date based on actual attendance pattern
     * Accounts for absences and actual hours rendered per day
     */
    public function getProjectedEndDateAttribute()
    {
        if (!$this->ojt_start_date || !$this->required_ojt_hours) {
            return $this->ojt_end_date;
        }

        $remainingHours = max(0, $this->required_ojt_hours - ($this->hours_rendered ?? 0));
        
        // If already completed
        if ($remainingHours <= 0) {
            return now();
        }

        // Calculate average hours per attended day
        $attendedDays = $this->attended_days_count;
        $averageHoursPerDay = $attendedDays > 0 
            ? ($this->hours_rendered ?? 0) / $attendedDays 
            : 8; // Default to 8 hours if no data yet

        // Estimate remaining workdays needed
        $estimatedDaysNeeded = ceil($remainingHours / $averageHoursPerDay);

        // Start from today and count forward, skipping weekends
        $projectedDate = now();
        $daysAdded = 0;

        while ($daysAdded < $estimatedDaysNeeded) {
            $projectedDate->addDay();
            
            // Only count Monday-Friday
            if ($projectedDate->dayOfWeek >= 1 && $projectedDate->dayOfWeek <= 5) {
                $daysAdded++;
            }
        }

        return $projectedDate;
    }

    /**
     * Get the number of days the student is behind schedule
     */
    public function getDaysBehindScheduleAttribute()
    {
        if (!$this->ojt_end_date || !$this->required_ojt_hours) {
            return 0;
        }

        $projected = $this->projected_end_date;
        $planned = $this->ojt_end_date;

        if ($projected->lte($planned)) {
            return 0; // On track or ahead
        }

        // Count workdays between planned and projected end dates
        $daysBehind = 0;
        $currentDate = $planned->copy()->addDay();

        while ($currentDate->lte($projected)) {
            if ($currentDate->dayOfWeek >= 1 && $currentDate->dayOfWeek <= 5) {
                $daysBehind++;
            }
            $currentDate->addDay();
        }

        return $daysBehind;
    }

    /**
     * Check if student is on track to complete on time
     */
    public function getIsOnTrackAttribute()
    {
        return $this->days_behind_schedule <= 0;
    }

    /**
     * Get attendance rate percentage
     */
    public function getAttendanceRateAttribute()
    {
        $expectedDays = $this->getExpectedWorkdays()->count();
        
        if ($expectedDays === 0) {
            return 100;
        }

        $attendedDays = $this->attended_days_count;
        return round(($attendedDays / $expectedDays) * 100, 1);
    }

    protected static function booted()
    {
        // Auto-update status when creating new records
        static::creating(function (self $model) {
            if (empty($model->ojt_status)) {
                $model->ojt_status = $model->auto_ojt_status;
            }
        });
        
        // Auto-update status when retrieving records (if status is outdated)
        static::retrieved(function (self $model) {
            $autoStatus = $model->auto_ojt_status;
            
            // Silently update if status has changed
            if ($model->ojt_status !== $autoStatus) {
                $model->ojt_status = $autoStatus;
                $model->saveQuietly(); // Save without triggering events
            }
        });
    }
}
