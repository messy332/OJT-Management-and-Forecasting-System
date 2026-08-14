<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PersonalInformation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'personal_information';

    protected $primaryKey = 'per_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'per_id',
        'student_id',
        'fname',
        'lname',
        'age',
        'date_of_birth',
        'gender',
        'address',
        'contact_number',
        'email',
        'username',
        'person_contact',
        'person_contact_number',
        'created_at',
        'updated_at',
    ];

    /**
     * Attributes that should never be exposed in serialization.
     */
    protected $hidden = ['password'];

    public function schoolInformation()
    {
        return $this->hasOne(SchoolInformation::class, 'per_id', 'per_id');
    }

    public function ojtInformation()
    {
        return $this->hasMany(OjtInfomation::class, 'student_id', 'student_id');
    }
}
