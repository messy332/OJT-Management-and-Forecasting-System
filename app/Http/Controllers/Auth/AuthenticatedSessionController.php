<?php

namespace App\Http\Controllers\Auth;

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

        $user = Auth::user();

        // Validate OJT Student has a corresponding student record
        if ($user && $user->isOjtStudent()) {
            $studentRecord = \App\Models\PersonalInformation::where('email', $user->email)->first();
            
            if (!$studentRecord) {
                // Log out the user immediately
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('login')->withErrors([
                    'email' => 'Your account is not properly configured. No student record found. Please contact your administrator.',
                ]);
            }
        }

        // Check if user needs to change password (first-time login)
        if ($user && $user->needsPasswordChange()) {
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
        $user = Auth::user();
        $isCoordinator = $user && $user->role === 'coordinator';
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Redirect coordinators to main system
        if ($isCoordinator) {
            return redirect('http://127.0.0.1:8000');
        }

        return redirect('/');
    }
}
