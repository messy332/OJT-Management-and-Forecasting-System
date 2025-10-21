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

    // Add this method to check if user is admin
    public function isAdmin()
    {
        return $this->role && $this->role->slug === 'admin';
    }
}
