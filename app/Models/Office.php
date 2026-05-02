<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'contact_number',
        'email',
        'supervisor_id',
        'supervisor_name',
        'status',
        'description',
        'capacity',
        'created_by_hte_admin_id'
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    /**
     * Get the supervisor for this office
     */
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Get the HTE admin who created this office
     */
    public function createdByHteAdmin()
    {
        return $this->belongsTo(User::class, 'created_by_hte_admin_id');
    }

    /**
     * Get students assigned to this office
     */
    public function students()
    {
        return $this->hasMany(OjtInfomation::class, 'assigned_office', 'name');
    }

    /**
     * Scope for active offices
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for inactive offices
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Get student count for this office
     */
    public function getStudentCountAttribute()
    {
        return $this->students()->count();
    }

    /**
     * Check if office is at capacity
     */
    public function isAtCapacity()
    {
        return $this->student_count >= $this->capacity;
    }

    /**
     * Get available slots
     */
    public function getAvailableSlotsAttribute()
    {
        return max(0, $this->capacity - $this->student_count);
    }
}