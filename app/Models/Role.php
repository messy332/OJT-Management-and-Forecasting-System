<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'name',
        'slug',
        'hierarchy_level',
        'description',
        'permissions'
    ];

    protected $casts = [
        'permissions' => 'array',
        'hierarchy_level' => 'integer'
    ];

    /**
     * Get users with this role
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Check if this role has a specific permission
     */
    public function hasPermission($permission)
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Get roles that are lower in hierarchy than this role
     */
    public function getLowerRoles()
    {
        return static::where('hierarchy_level', '<', $this->hierarchy_level)->get();
    }

    /**
     * Get roles that are higher in hierarchy than this role
     */
    public function getHigherRoles()
    {
        return static::where('hierarchy_level', '>', $this->hierarchy_level)->get();
    }

    /**
     * Check if this role can manage another role
     */
    public function canManage(Role $otherRole)
    {
        return $this->hierarchy_level > $otherRole->hierarchy_level;
    }

    /**
     * Scope for roles by hierarchy level
     */
    public function scopeByHierarchy($query, $level)
    {
        return $query->where('hierarchy_level', $level);
    }

    /**
     * Scope for roles above certain level
     */
    public function scopeAboveLevel($query, $level)
    {
        return $query->where('hierarchy_level', '>', $level);
    }

    /**
     * Scope for roles below certain level
     */
    public function scopeBelowLevel($query, $level)
    {
        return $query->where('hierarchy_level', '<', $level);
    }

    /**
     * Get role hierarchy constants
     */
    public static function getHierarchy()
    {
        return [
            'super_admin' => 4,
            'coordinator' => 3,
            'supervisor' => 2,
            'ojt_student' => 1
        ];
    }

    /**
     * Get role by slug
     */
    public static function findBySlug($slug)
    {
        return static::where('slug', $slug)->first();
    }
}