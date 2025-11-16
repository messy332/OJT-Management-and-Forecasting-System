<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentManagerMiddleware
{
    /**
     * Handle an incoming request.
     * Allow Super Admins, Supervisors, and Coordinators to manage students
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user || !$user->role) {
            abort(403, 'Unauthorized access.');
        }

        // Allow Super Admins, Supervisors, and Coordinators to manage students
        if ($user->role->slug === 'super_admin' || $user->role->slug === 'supervisor' || $user->role->slug === 'coordinator') {
            return $next($request);
        }

        abort(403, 'Unauthorized access. Only Super Admins, Supervisors, and Coordinators can manage students.');
    }
}
