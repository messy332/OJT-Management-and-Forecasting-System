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
}
