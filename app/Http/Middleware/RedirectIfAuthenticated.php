<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * Redirect authenticated users away from guest-only pages (login, register, etc.)
     * to their appropriate dashboard based on their role.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                
                // Redirect to appropriate dashboard based on role
                switch ($user->role) {
                    case 'admin':
                        return redirect()->route('admin.dashboard');
                    case 'hte_admin':
                        return redirect()->route('hte.dashboard');
                    case 'supervisor':
                        return redirect()->route('supervisor.dashboard');
                    case 'coordinator':
                        return redirect()->route('coordinator.dashboard');
                    case 'ojt_student':
                        return redirect()->route('ojt.dashboard');
                    default:
                        // For any other authenticated user, redirect to general dashboard
                        return redirect()->route('dashboard');
                }
            }
        }

        return $next($request);
    }
}
