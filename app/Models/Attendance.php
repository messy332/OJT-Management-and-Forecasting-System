<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;
    protected $table = 'attendance';
    
    protected $fillable = [
        'student_id',
        'time_in',
        'time_out',
        'date',
        'status',
        'office'
    ];
    
    // Enable automatic timestamps; only use created_at (no updated_at)
    public $timestamps = true;
    const UPDATED_AT = null;
    
    protected $dates = ['time_in', 'time_out', 'date', 'created_at'];
    
    // Relationship: Attendance belongs to a student
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}