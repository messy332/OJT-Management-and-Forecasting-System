<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class DailyTimeRecord extends Model
{
    use HasFactory, SoftDeletes;

    private const ATTENDANCE_TIMEZONE = 'Asia/Manila';

    protected $table = 'daily_time_records';

    protected $fillable = [
        'student_id',
        'ojt_id',
        'date',
        'am_time_in',
        'am_time_out',
        'pm_time_in',
        'pm_time_out',
        'am_status',
        'pm_status',
        'daily_status',
        'total_hours',
        'remarks',
        'supervisor_approved',
        'approved_at',
        'approved_by'
    ];

    protected $casts = [
        'date' => 'date',
        'am_time_in' => 'datetime',
        'am_time_out' => 'datetime',
        'pm_time_in' => 'datetime',
        'pm_time_out' => 'datetime',
        'supervisor_approved' => 'boolean',
        'approved_at' => 'datetime',
        'total_hours' => 'decimal:2'
    ];

    /**
     * Relationship with OJT Information
     */
    public function ojtInformation()
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }

    /**
     * Relationship with Personal Information
     */
    public function personalInformation()
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }

    /**
     * Calculate total hours worked for the day
     */
    public function calculateTotalHours()
    {
        $totalMinutes = 0;

        // Calculate AM hours
        if ($this->am_time_in && $this->am_time_out) {
            $amIn = Carbon::parse($this->am_time_in);
            $amOut = Carbon::parse($this->am_time_out);
            
            // Cap AM departure to 12:00 NN to exclude lunch break
            $noon = $amIn->copy()->setTime(12, 0, 0);
            if ($amOut->greaterThan($noon)) {
                $amOut = $noon;
            }
            
            if ($amOut->greaterThan($amIn)) {
                $totalMinutes += abs($amIn->diffInMinutes($amOut));
            }
        }

        // Calculate PM hours
        if ($this->pm_time_in && $this->pm_time_out) {
            $pmIn = Carbon::parse($this->pm_time_in);
            $pmOut = Carbon::parse($this->pm_time_out);
            
            // Cap PM arrival to 1:00 PM to exclude lunch break
            $onePM = $pmIn->copy()->setTime(13, 0, 0);
            if ($pmIn->lessThan($onePM)) {
                $pmIn = $onePM;
            }
            
            if ($pmOut->greaterThan($pmIn)) {
                $totalMinutes += abs($pmIn->diffInMinutes($pmOut));
            }
        }

        return round($totalMinutes / 60, 2);
    }

    /**
     * Determine AM session status
     */
    public function getAmStatusAttribute()
    {
        if (!$this->am_time_in) {
            return 'Absent';
        }

        $timeIn = Carbon::parse($this->am_time_in);
        $lateThreshold = Carbon::parse($this->date->format('Y-m-d') . ' 08:15:00');
        $amOutDeadline = Carbon::parse($this->date->format('Y-m-d') . ' 13:00:00', self::ATTENDANCE_TIMEZONE);
        $statusCheckTime = Carbon::now(self::ATTENDANCE_TIMEZONE);

        if ($this->date->isPast()) {
            $statusCheckTime = $amOutDeadline->copy()->addSecond();
        }

        if (!$this->am_time_out && $statusCheckTime->greaterThan($amOutDeadline)) {
            return 'Absent';
        }

        return $timeIn->gt($lateThreshold) ? 'Late' : 'Present';
    }

    /**
     * Determine PM session status
     */
    public function getPmStatusAttribute()
    {
        if (!$this->pm_time_in) {
            return 'Absent';
        }

        $timeIn = Carbon::parse($this->pm_time_in);
        $lateThreshold = Carbon::parse($this->date->format('Y-m-d') . ' 13:30:00'); // 1:30 PM
        $pmOutDeadline = Carbon::parse($this->date->format('Y-m-d') . ' 20:00:00', self::ATTENDANCE_TIMEZONE);
        $statusCheckTime = Carbon::now(self::ATTENDANCE_TIMEZONE);

        if ($this->date->isPast()) {
            $statusCheckTime = $pmOutDeadline->copy()->addSecond();
        }

        if (!$this->pm_time_out && $statusCheckTime->greaterThan($pmOutDeadline)) {
            return 'Absent';
        }

        return $timeIn->gt($lateThreshold) ? 'Late' : 'Present';
    }

    /**
     * Determine overall daily status
     */
    public function getDailyStatusAttribute()
    {
        $amStatus = $this->getAmStatusAttribute();
        $pmStatus = $this->getPmStatusAttribute();

        // If both sessions are absent
        if ($amStatus === 'Absent' && $pmStatus === 'Absent') {
            return 'Absent';
        }

        // If either session is late
        if ($amStatus === 'Late' || $pmStatus === 'Late') {
            return 'Late';
        }

        // If at least one session is present
        if ($amStatus === 'Present' || $pmStatus === 'Present') {
            return 'Present';
        }

        return 'Absent';
    }

    /**
     * Boot method to automatically calculate values
     */
    protected static function booted()
    {
        static::saving(function (self $model) {
            // Calculate total hours
            $model->total_hours = $model->calculateTotalHours();
            
            // Set session statuses
            $model->attributes['am_status'] = $model->getAmStatusAttribute();
            $model->attributes['pm_status'] = $model->getPmStatusAttribute();
            $model->attributes['daily_status'] = $model->getDailyStatusAttribute();
        });

        static::saved(function (self $model) {
            // Update OJT hours_rendered after saving
            $model->updateOjtHours();
        });

        static::deleted(function (self $model) {
            // Update OJT hours_rendered after deleting
            $model->updateOjtHours();
        });
    }

    /**
     * Update the OJT hours_rendered based on total DTR hours
     */
    public function updateOjtHours()
    {
        // Try to find OJT by ojt_id first
        if ($this->ojt_id) {
            $ojt = OjtInfomation::find($this->ojt_id);
            if ($ojt) {
                // Calculate total hours from all DTR records for this OJT
                $totalHours = static::where('ojt_id', $this->ojt_id)
                    ->sum('total_hours');
                
                // Update OJT hours_rendered
                $ojt->hours_rendered = round($totalHours, 2);
                $ojt->save();
                return;
            }
        }
        
        // Fallback: Find OJT by student_id if ojt_id is not set or not found
        if ($this->student_id) {
            $ojt = OjtInfomation::where('student_id', $this->student_id)
                ->orderBy('ojt_start_date', 'desc')
                ->first();
            
            if ($ojt) {
                // Calculate total hours from all DTR records for this student
                $totalHours = static::where('student_id', $this->student_id)
                    ->sum('total_hours');
                
                // Update OJT hours_rendered
                $ojt->hours_rendered = round($totalHours, 2);
                $ojt->save();
            }
        }
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for filtering by student
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope for filtering by OJT
     */
    public function scopeForOjt($query, $ojtId)
    {
        return $query->where('ojt_id', $ojtId);
    }

    /**
     * Get formatted time for display
     */
    public function getFormattedTime($field)
    {
        if (!$this->$field) {
            return '—';
        }

        return Carbon::parse($this->$field)->format('g:i A');
    }

    /**
     * Check if record is complete (has all required times)
     */
    public function isComplete()
    {
        return $this->am_time_in && $this->am_time_out && $this->pm_time_in && $this->pm_time_out;
    }

    /**
     * Check if record has any time entries
     */
    public function hasAnyTime()
    {
        return $this->am_time_in || $this->am_time_out || $this->pm_time_in || $this->pm_time_out;
    }

    /**
     * Get attendance summary for a period
     */
    public static function getAttendanceSummary($studentId, $startDate = null, $endDate = null)
    {
        $query = static::forStudent($studentId);
        
        if ($startDate && $endDate) {
            $query->dateRange($startDate, $endDate);
        }

        $records = $query->get();

        return [
            'total_days' => $records->count(),
            'present_days' => $records->where('daily_status', 'Present')->count(),
            'late_days' => $records->where('daily_status', 'Late')->count(),
            'absent_days' => $records->where('daily_status', 'Absent')->count(),
            'total_hours' => $records->sum('total_hours'),
            'average_hours' => $records->count() > 0 ? round($records->sum('total_hours') / $records->count(), 2) : 0,
            'attendance_rate' => $records->count() > 0 ? round((($records->where('daily_status', 'Present')->count() + $records->where('daily_status', 'Late')->count()) / $records->count()) * 100, 1) : 0
        ];
    }
}
