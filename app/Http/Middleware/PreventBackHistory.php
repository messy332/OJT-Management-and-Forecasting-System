<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistory
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $response = $next($request);

        // Prevent browser back-button from showing authenticated pages after logout
        // Only apply no-store to HTML responses, not to static assets
        if ($request->expectsJson() || str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            return $response->header('Cache-Control', 'no-store, private')
                            ->header('X-Frame-Options', 'DENY')
                            ->header('X-Content-Type-Options', 'nosniff');
        }

        return $response->header('X-Frame-Options', 'DENY')
                        ->header('X-Content-Type-Options', 'nosniff');
    }
}
