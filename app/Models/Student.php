<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'student_id','name','course','year_level','office'
    ];

    public $timestamps = true;

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'student_id');
    }
}