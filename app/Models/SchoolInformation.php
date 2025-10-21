<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolInformation extends Model
{
    use HasFactory;

    protected $table = 'school_information';

    protected $primaryKey = 'school_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'school_id',
        'student_id',
        'school_name',
        'department',
        'course',
        'year_level',
        'semester',
        'section',
        'student_type',
        'academic_year',
        'per_id',
        'created_at',
        'updated_at',
    ];

    public function personalInformation()
    {
        return $this->belongsTo(PersonalInformation::class, 'per_id', 'per_id');
    }

    public function ojtInfomations()
    {
        return $this->hasMany(OjtInfomation::class, 'school_id', 'school_id');
    }
}
