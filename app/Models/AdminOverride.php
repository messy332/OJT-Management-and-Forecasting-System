<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'target_role',
        'action_type',
        'description',
        'ip_address',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin user who performed the override
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
