<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnauthorizedScanLog extends Model
{
    use HasFactory;

    protected $table = 'unauthorized_scan_log';

    protected $fillable = [
        'student_id',
        'assigned_office',
        'attempted_office',
        'laptop_id',
        'scan_timestamp',
        'student_name',
    ];

    protected $casts = [
        'scan_timestamp' => 'datetime',
    ];

    /**
     * Get the student's personal information
     */
    public function personalInformation()
    {
        return $this->belongsTo(PersonalInformation::class, 'student_id', 'student_id');
    }
}
