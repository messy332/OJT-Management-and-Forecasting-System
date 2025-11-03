<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HierarchicalAccessMiddleware
{
    /**
     * Role hierarchy: Admin → Coordinator → Supervisor → Student
     */
    private static function getRoleHierarchy()
    {
        return [
            'super_admin' => 4,    // Admin - Highest level, manages all system accounts and permissions
            'coordinator' => 3,    // Coordinator - Assigns supervisors to offices, oversees performance
            'supervisor' => 2,     // Supervisor - Monitors student attendance, manages evaluations
            'student' => 1         // Student - Logs attendance, completes OJT activities
        ];
    }

    /**
     * Handle an incoming request.
     * Implement hierarchical access control where higher roles can override lower roles
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $requiredRole = null): Response
    {
        $user = auth()->user();
        
        if (!$user || !$user->role) {
            abort(403, 'Unauthorized access.');
        }

        $roleHierarchy = self::getRoleHierarchy();
        $userRoleLevel = $roleHierarchy[$user->role->slug] ?? 0;
        $requiredRoleLevel = $roleHierarchy[$requiredRole] ?? 0;

        // Check if user has sufficient role level
        if ($userRoleLevel < $requiredRoleLevel) {
            abort(403, 'Insufficient permissions. This action requires ' . ucfirst($requiredRole) . ' level access.');
        }

        // Add user role level to request for controllers to use
        $request->merge([
            'user_role_level' => $userRoleLevel,
            'user_role_slug' => $user->role->slug
        ]);

        return $next($request);
    }

    /**
     * Check if user can modify a record based on who created it
     */
    public static function canModifyRecord($record, $currentUser)
    {
        $roleHierarchy = self::getRoleHierarchy();
        $currentUserLevel = $roleHierarchy[$currentUser->role->slug] ?? 0;
        
        // Super Admin can modify anything
        if ($currentUser->role->slug === 'super_admin') {
            return true;
        }

        // If record was created by Super Admin, only Super Admin can modify
        if (isset($record->created_by_role) && $record->created_by_role === 'super_admin' && $currentUser->role->slug !== 'super_admin') {
            return false;
        }

        // If record was created by same or lower role, allow modification
        $creatorLevel = $roleHierarchy[$record->created_by_role ?? 'student'] ?? 0;
        return $currentUserLevel >= $creatorLevel;
    }

    /**
     * Check if user can access another user's data based on hierarchy
     */
    public static function canAccessUserData($targetUser, $currentUser)
    {
        $roleHierarchy = self::getRoleHierarchy();
        $currentUserLevel = $roleHierarchy[$currentUser->role->slug] ?? 0;
        $targetUserLevel = $roleHierarchy[$targetUser->role->slug] ?? 0;

        // Users can access their own data
        if ($currentUser->id === $targetUser->id) {
            return true;
        }

        // Higher roles can access lower roles' data
        return $currentUserLevel > $targetUserLevel;
    }

    /**
     * Get users that current user can manage based on hierarchy
     */
    public static function getManagedUsers($currentUser)
    {
        $roleHierarchy = self::getRoleHierarchy();
        $currentUserLevel = $roleHierarchy[$currentUser->role->slug] ?? 0;

        $managedRoles = [];
        foreach ($roleHierarchy as $role => $level) {
            if ($level < $currentUserLevel) {
                $managedRoles[] = $role;
            }
        }

        return \App\Models\User::whereHas('role', function($query) use ($managedRoles) {
            $query->whereIn('slug', $managedRoles);
        });
    }

    /**
     * Get role level for a user
     */
    public static function getUserRoleLevel($user)
    {
        $roleHierarchy = self::getRoleHierarchy();
        return $roleHierarchy[$user->role->slug] ?? 0;
    }
}