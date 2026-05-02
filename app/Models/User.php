<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method bool needsPasswordChange()
 * @method bool isOjtStudent()
 * @method bool isStudent()
 * @method bool isSupervisor()
 * @method bool isCoordinator()
 * @method bool isSuperAdmin()
 * @method bool isHteAdmin()
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'google_avatar',
        'role_id',
        'is_active',
        'must_change_password',
        'password_changed_at',
        'is_default_password',
        'created_by_hte_admin_id',
        'coordinator_id',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
            'password_changed_at' => 'datetime',
            'is_default_password' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the role associated with the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the HTE admin who created this user (for supervisors)
     */
    public function createdByHteAdmin()
    {
        return $this->belongsTo(User::class, 'created_by_hte_admin_id');
    }

    /**
     * Get the coordinator assigned to this HTE admin
     */
    public function coordinator()
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    /**
     * Get HTE admins assigned to this coordinator
     */
    public function assignedHteAdmins()
    {
        return $this->hasMany(User::class, 'coordinator_id')
                    ->whereHas('role', function($q) {
                        $q->where('slug', 'hte_admin');
                    });
    }

    /**
     * Get supervisors created by this HTE admin
     */
    public function createdSupervisors()
    {
        return $this->hasMany(User::class, 'created_by_hte_admin_id')
                    ->whereHas('role', function($q) {
                        $q->where('slug', 'supervisor');
                    });
    }

    /**
     * Get offices created by this HTE admin
     */
    public function createdOffices()
    {
        return $this->hasMany(\App\Models\Office::class, 'created_by_hte_admin_id');
    }

    /**
     * Check if user is Super Admin
     */
    public function isSuperAdmin()
    {
        return $this->role && $this->role->slug === 'super_admin';
    }

    /**
     * Check if user is Supervisor
     */
    public function isSupervisor()
    {
        return $this->role && $this->role->slug === 'supervisor';
    }

    /**
     * Check if user is Coordinator
     */
    public function isCoordinator()
    {
        return $this->role && $this->role->slug === 'coordinator';
    }

    /**
     * Check if user is OJT Student
     */
    public function isOjtStudent()
    {
        return $this->role && $this->role->slug === 'ojt_student';
    }

    /**
     * Check if user is HTE Admin
     */
    public function isHteAdmin()
    {
        return $this->role && $this->role->slug === 'hte_admin';
    }

    /**
     * Check if user is Student (legacy compatibility - redirects to OJT Student)
     * @deprecated Use isOjtStudent() instead
     */
    public function isStudent()
    {
        return $this->isOjtStudent();
    }

    /**
     * Legacy method for backward compatibility
     */
    public function isAdmin()
    {
        return $this->isSuperAdmin();
    }

    /**
     * Get user's hierarchy level
     */
    public function getHierarchyLevel()
    {
        return $this->role ? $this->role->hierarchy_level : 0;
    }

    /**
     * Check if user can manage another user based on hierarchy
     */
    public function canManage(User $otherUser)
    {
        return $this->getHierarchyLevel() > $otherUser->getHierarchyLevel();
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission($permission)
    {
        return $this->role && $this->role->hasPermission($permission);
    }

    /**
     * Get users that this user can manage
     */
    public function getManagedUsers()
    {
        if (!$this->role) {
            return collect();
        }

        return static::whereHas('role', function($query) {
            $query->where('hierarchy_level', '<', $this->role->hierarchy_level);
        });
    }

    /**
     * Get supervisors assigned to this coordinator
     */
    public function assignedSupervisors()
    {
        if (!$this->isCoordinator()) {
            return collect();
        }

        return static::whereHas('role', function($query) {
            $query->where('slug', 'supervisor');
        })->where('assigned_coordinator_id', $this->id);
    }

    /**
     * Get students assigned to this supervisor
     */
    public function assignedStudents()
    {
        if (!$this->isSupervisor()) {
            return collect();
        }

        return \App\Models\OjtInfomation::where('supervisor_fname', $this->name)
            ->with('schoolInformation.personalInformation');
    }

    /**
     * Check if user needs to change password
     */
    public function needsPasswordChange()
    {
        return $this->must_change_password || $this->is_default_password;
    }

    /**
     * Mark password as changed
     */
    public function markPasswordChanged()
    {
        $this->update([
            'must_change_password' => false,
            'is_default_password' => false,
            'password_changed_at' => now(),
        ]);
    }

    /**
     * Set default password for student
     */
    public function setDefaultPassword($password = '12345678')
    {
        $this->update([
            'password' => bcrypt($password),
            'must_change_password' => true,
            'is_default_password' => true,
            'password_changed_at' => null,
        ]);
    }

    /**
     * Generate default username from first name
     */
    public static function generateDefaultUsername($firstName)
    {
        $baseUsername = strtolower(trim($firstName));
        $username = $baseUsername;
        $counter = 1;

        // Ensure unique username
        while (static::where('name', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
