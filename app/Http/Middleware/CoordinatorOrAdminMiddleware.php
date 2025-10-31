<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CoordinatorOrAdminMiddleware
{
    /**
     * Handle an incoming request.
     * Allow Super Admins and Coordinators to access coordinator routes
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user || !$user->role) {
            abort(403, 'Unauthorized access.');
        }

        // Allow Super Admins and Coordinators
        if ($user->role->slug === 'super_admin' || $user->role->slug === 'coordinator') {
            return $next($request);
        }

        abort(403, 'Unauthorized access. Only Super Admins and Coordinators can access this area.');
    }
}