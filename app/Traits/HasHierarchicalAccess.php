<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait HasHierarchicalAccess
{
    /**
     * Boot the trait
     */
    protected static function bootHasHierarchicalAccess()
    {
        // Automatically set created_by and created_by_role when creating
        static::creating(function (Model $model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
                $model->created_by_role = auth()->user()->role->slug ?? null;
            }
        });

        // Automatically set updated_by and updated_by_role when updating
        static::updating(function (Model $model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
                $model->updated_by_role = auth()->user()->role->slug ?? null;
            }
        });
    }

    /**
     * Check if current user can modify this record
     */
    public function canBeModifiedBy($user = null)
    {
        $user = $user ?? auth()->user();
        
        if (!$user || !$user->role) {
            return false;
        }

        $roleHierarchy = [
            'super_admin' => 4,
            'supervisor' => 3,
            'coordinator' => 2,
            'student' => 1
        ];

        $currentUserLevel = $roleHierarchy[$user->role->slug] ?? 0;
        
        // Super Admin can modify anything
        if ($user->role->slug === 'super_admin') {
            return true;
        }

        // If record was created by Super Admin, only Super Admin can modify
        if ($this->created_by_role === 'super_admin' && $user->role->slug !== 'super_admin') {
            return false;
        }

        // If record was created by same or lower role, allow modification
        $creatorLevel = $roleHierarchy[$this->created_by_role] ?? 0;
        return $currentUserLevel >= $creatorLevel;
    }

    /**
     * Get the user who created this record
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Get the user who last updated this record
     */
    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    /**
     * Scope to get records that current user can modify
     */
    public function scopeModifiableBy($query, $user = null)
    {
        $user = $user ?? auth()->user();
        
        if (!$user || !$user->role) {
            return $query->whereRaw('1 = 0'); // Return no results
        }

        // Super Admin can see everything
        if ($user->role->slug === 'super_admin') {
            return $query;
        }

        $roleHierarchy = [
            'super_admin' => 4,
            'supervisor' => 3,
            'coordinator' => 2,
            'student' => 1
        ];

        $currentUserLevel = $roleHierarchy[$user->role->slug] ?? 0;

        // Show records created by same or lower role levels
        return $query->where(function ($q) use ($currentUserLevel, $roleHierarchy) {
            foreach ($roleHierarchy as $role => $level) {
                if ($level <= $currentUserLevel) {
                    $q->orWhere('created_by_role', $role);
                }
            }
        });
    }
}