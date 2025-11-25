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

        // Add MAXIMUM STRENGTH headers to prevent browser caching and force reload
        return $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0, private')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Mon, 01 Jan 1990 00:00:00 GMT')
                        ->header('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT')
                        ->header('X-Frame-Options', 'DENY')
                        ->header('X-Content-Type-Options', 'nosniff')
                        ->header('Clear-Site-Data', '"cache"')
                        ->header('X-Accel-Expires', '0');
    }
}
