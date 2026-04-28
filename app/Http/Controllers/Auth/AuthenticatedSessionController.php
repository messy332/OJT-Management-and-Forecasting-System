<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /** @var \App\Models\User $user */
        $user = Auth::user();

        return self::redirectAfterLogin($request, $user);
    }

    /**
     * Apply post-login guards and determine the final redirect.
     */
    public static function redirectAfterLogin(Request $request, User $user): RedirectResponse
    {
        $user->forceFill([
            'last_login_at' => now(),
        ])->save();

        // Validate OJT Student has a corresponding student record
        if ($user->isOjtStudent()) {
            $studentRecord = \App\Models\PersonalInformation::where('email', $user->email)->first();
            
            if (!$studentRecord) {
                // Keep them logged in but send to a friendly error page
                return redirect()->route('students.profile')->with('error', 'Your student profile has not been set up yet. Please contact your administrator to link your account.');
            }
        }

        // Check if user needs to change password (first-time login)
        if ($user->needsPasswordChange()) {
            // Redirect students to their profile page
            if ($user->isStudent()) {
                return redirect()->route('students.profile')->with('warning', 'Welcome! Please change your default password to continue.');
            }
            
            // For other roles, redirect to general password change page
            return redirect()->route('password.change')->with('warning', 'Welcome! Please change your default password to continue.');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        
        // Clear all session data including prevent_back flag
        $request->session()->flush();
        
        // Force browser to not cache the logout response
        return redirect('/')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Mon, 01 Jan 1990 00:00:00 GMT')
            ->header('Clear-Site-Data', '"cache", "cookies", "storage"');
    }
}
