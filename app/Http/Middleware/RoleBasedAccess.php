<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedAccess
{
    /**
     * Handle role-based access control
     * Ensures proper hierarchy and data visibility
     */
    public function handle(Request $request, Closure $next, ...$allowedRoles): Response
    {
        $user = auth()->user();
        
        if (!$user || !$user->role) {
            abort(403, 'Unauthorized access.');
        }

        $userRole = $user->role->slug;

        // Define role hierarchy and permissions
        $roleHierarchy = [
            'super_admin' => [
                'level' => 4,
                'can_access' => ['super_admin', 'coordinator', 'supervisor', 'student'],
                'permissions' => [
                    'create_users' => true,
                    'edit_users' => true,
                    'delete_users' => true,
                    'view_all_data' => true,
                    'modify_all_data' => true,
                    'override_decisions' => true,
                    'system_settings' => true,
                ]
            ],
            'coordinator' => [
                'level' => 3,
                'can_access' => ['coordinator'],
                'permissions' => [
                    'crud_students' => true,
                    'view_tasks' => true, // READ ONLY
                    'view_attendance' => true, // READ ONLY
                    'approve_leave' => true,
                    'generate_reports' => true,
                ]
            ],
            'supervisor' => [
                'level' => 2,
                'can_access' => ['supervisor'],
                'permissions' => [
                    'add_students' => true,
                    'view_assigned_students' => true,
                    'update_ojt_status' => true,
                    'manage_tasks' => true,
                    'record_attendance' => true,
                    'generate_attendance_reports' => true,
                    'post_announcements' => true,
                ]
            ],
            'ojt_student' => [
                'level' => 1,
                'can_access' => ['ojt_student'],
                'permissions' => [
                    'view_own_data' => true, // READ ONLY
                    'mark_attendance' => true, // Self-reporting
                    'mark_tasks_done' => true,
                    'submit_requests' => true,
                ]
            ]
        ];

        // Check if user role is allowed
        if (!in_array($userRole, $allowedRoles)) {
            // Check if super admin can override
            if ($userRole === 'super_admin' && !in_array('super_admin', $allowedRoles)) {
                // Super admin can access everything
                return $next($request);
            }
            
            abort(403, 'Insufficient permissions for this action.');
        }

        // Add role information to request for controllers to use
        $request->merge([
            'user_role' => $userRole,
            'role_permissions' => $roleHierarchy[$userRole]['permissions'] ?? [],
            'role_level' => $roleHierarchy[$userRole]['level'] ?? 0,
        ]);

        return $next($request);
    }
}