<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Skip check if user is not authenticated
        if (!$user) {
            return $next($request);
        }

        // Skip check for certain routes (password change, logout, etc.)
        $excludedRoutes = [
            'password.change',
            'password.update',
            'logout',
            'students.profile',
            'students.profile.update',
            'students.password.change',
            'students.password.update',
        ];

        if (in_array($request->route()->getName(), $excludedRoutes)) {
            return $next($request);
        }

        // Check if user needs to change password
        if ($user->needsPasswordChange()) {
            // Redirect students to their profile page
            if ($user->isStudent()) {
                return redirect()->route('students.profile')->with('warning', 'You must change your default password before accessing other features.');
            }
            
            // For other roles, redirect to a general password change page
            return redirect()->route('password.change')->with('warning', 'You must change your default password before continuing.');
        }

        return $next($request);
    }
}