<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'posted_by',
        'posted_by_role',
        'visible_to_roles',
        'priority',
        'status',
        'published_at',
        'expires_at',
    ];

    protected $casts = [
        'visible_to_roles' => 'array',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Scope to get active announcements
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where(function($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>=', now());
            });
    }

    /**
     * Scope to get announcements visible to a specific role
     */
    public function scopeVisibleToRole($query, $role)
    {
        return $query->whereJsonContains('visible_to_roles', $role);
    }

    /**
     * Get announcements for a specific user role
     */
    public static function getForRole($role)
    {
        return self::active()
            ->visibleToRole($role)
            ->orderBy('priority', 'desc')
            ->orderBy('published_at', 'desc')
            ->get();
    }

    /**
     * Check if announcement is expired
     */
    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get priority badge color
     */
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'urgent' => 'red',
            'high' => 'orange',
            'normal' => 'blue',
            'low' => 'gray',
            default => 'blue',
        };
    }
}
