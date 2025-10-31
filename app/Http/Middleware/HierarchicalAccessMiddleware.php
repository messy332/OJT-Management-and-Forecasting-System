<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HierarchicalAccessMiddleware
{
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

        $roleHierarchy = [
            'super_admin' => 4,
            'supervisor' => 3,
            'coordinator' => 2,
            'student' => 1
        ];

        $userRoleLevel = $roleHierarchy[$user->role->slug] ?? 0;
        $requiredRoleLevel = $roleHierarchy[$requiredRole] ?? 0;

        // Check if user has sufficient role level
        if ($userRoleLevel < $requiredRoleLevel) {
            abort(403, 'Insufficient permissions. This action requires ' . ucfirst($requiredRole) . ' level access.');
        }

        // Add user role level to request for controllers to use
        $request->merge(['user_role_level' => $userRoleLevel]);

        return $next($request);
    }

    /**
     * Check if user can modify a record based on who created it
     */
    public static function canModifyRecord($record, $currentUser)
    {
        $roleHierarchy = [
            'super_admin' => 4,
            'supervisor' => 3,
            'coordinator' => 2,
            'student' => 1
        ];

        $currentUserLevel = $roleHierarchy[$currentUser->role->slug] ?? 0;
        
        // Super Admin can modify anything
        if ($currentUser->role->slug === 'super_admin') {
            return true;
        }

        // If record was created by Super Admin, only Super Admin can modify
        if ($record->created_by_role === 'super_admin' && $currentUser->role->slug !== 'super_admin') {
            return false;
        }

        // If record was created by same or lower role, allow modification
        $creatorLevel = $roleHierarchy[$record->created_by_role] ?? 0;
        return $currentUserLevel >= $creatorLevel;
    }
}