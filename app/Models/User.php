<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Add this relationship
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Add methods to check user roles
    public function isSuperAdmin()
    {
        return $this->role && $this->role->slug === 'super_admin';
    }

    public function isSupervisor()
    {
        return $this->role && $this->role->slug === 'supervisor';
    }

    public function isCoordinator()
    {
        return $this->role && $this->role->slug === 'coordinator';
    }

    public function isOjtStudent()
    {
        return $this->role && $this->role->slug === 'ojt_student';
    }

    // Legacy method for backward compatibility
    public function isAdmin()
    {
        return $this->isSuperAdmin();
    }
}
