<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $primaryKey = 'attend_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'attend_id',
        'student_id',
        'date',
        'time_in',
        'time_out',
        'ojt_status',
        'assigned_office',
        'ojt_id',
        'created_at',
        'updated_at',
    ];

    public function ojtInfomation()
    {
        return $this->belongsTo(OjtInfomation::class, 'ojt_id', 'ojt_id');
    }

    protected static function booted()
    {
        static::saving(function (self $model) {
            // Determine daily status: Present, Absent, Late
            $status = 'Absent';
            if (!empty($model->time_in)) {
                $status = 'Present';
                // Consider late if time_in after 09:00
                try {
                    $in = new \DateTime($model->time_in);
                    $threshold = new \DateTime(date('Y-m-d', strtotime($model->date ?: 'today')).' 09:00:00');
                    if ($in > $threshold) {
                        $status = 'Late';
                    }
                } catch (\Exception $e) {
                    // keep computed status
                }
            }
            $model->ojt_status = $status;

            // Default assigned_office to OJT assigned_office if empty
            if (empty($model->assigned_office) && !empty($model->ojt_id)) {
                $ojt = OjtInfomation::find($model->ojt_id);
                if ($ojt && !empty($ojt->assigned_office)) {
                    $model->assigned_office = $ojt->assigned_office;
                }
            }
        });
    }
}
