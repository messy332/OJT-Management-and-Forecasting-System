<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Restrict access to OJT students only.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->role || $user->role->slug !== 'ojt_student') {
            abort(403, 'Unauthorized access. This area is for OJT students only.');
        }

        return $next($request);
    }
}
