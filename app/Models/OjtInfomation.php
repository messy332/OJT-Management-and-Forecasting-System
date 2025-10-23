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
        'supervisor_fname',
        'coordinator_fname',
        'coordinator_contact_number',
        'skills_specialization',
        'ojt_status',
        'remarks',
        'register_at',
        'school_id',
        'created_at',
        'updated_at',
    ];

    public function schoolInformation()
    {
        return $this->belongsTo(SchoolInformation::class, 'school_id', 'school_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'ojt_id', 'ojt_id');
    }

    protected static function booted()
    {
        static::saving(function (self $model) {
            $req = (int) ($model->required_ojt_hours ?? 0);
            $rnd = (int) ($model->hours_rendered ?? 0);

            if ($rnd <= 0) {
                $model->ojt_status = 'Pending';
            } elseif ($rnd < $req) {
                $model->ojt_status = 'Ongoing';
            } else {
                $model->ojt_status = 'Completed';
            }
        });
    }
}
