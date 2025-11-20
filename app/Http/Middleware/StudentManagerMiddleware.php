<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentManagerMiddleware
{
    /**
     * Handle an incoming request.
     * Allow Super Admins, HTE Admins, Supervisors, and Coordinators to manage students
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user || !$user->role) {
            abort(403, 'Unauthorized access.');
        }

        // Allow Super Admins, HTE Admins, Supervisors, and Coordinators to manage students
        $allowedRoles = ['super_admin', 'hte_admin', 'supervisor', 'coordinator'];
        
        if (in_array($user->role->slug, $allowedRoles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized access. Only Super Admins, HTE Admins, Supervisors, and Coordinators can manage students.');
    }
}
