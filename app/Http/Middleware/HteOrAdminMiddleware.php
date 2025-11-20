<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HteOrAdminMiddleware
{
    /**
     * Handle an incoming request.
     * Allow Super Admins and HTE Admins to access HTE routes
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user || !$user->role) {
            abort(403, 'Unauthorized access.');
        }

        // Allow Super Admins and HTE Admins
        if ($user->role->slug === 'super_admin' || $user->role->slug === 'hte_admin') {
            return $next($request);
        }

        abort(403, 'Unauthorized access. Only Super Admins and HTE Admins can access this area.');
    }
}
