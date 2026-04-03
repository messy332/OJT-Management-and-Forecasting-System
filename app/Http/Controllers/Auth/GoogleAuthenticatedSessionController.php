<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthenticatedSessionController extends Controller
{
    protected const SIGNUP_ROLE_SESSION_KEY = 'google_signup_role_id';

    /**
     * Ensure Google login prerequisites exist before redirecting.
     */
    protected function validateGoogleLoginSetup(string $errorRoute = 'login'): ?RedirectResponse
    {
        if (!class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
            return redirect()->route($errorRoute)->withErrors([
                'email' => 'Google login is not ready yet. Install the Socialite package first: composer update laravel/socialite',
            ]);
        }

        $missing = collect([
            'GOOGLE_CLIENT_ID' => config('services.google.client_id'),
            'GOOGLE_CLIENT_SECRET' => config('services.google.client_secret'),
            'GOOGLE_REDIRECT_URI' => config('services.google.redirect'),
        ])->filter(fn ($value) => blank($value))->keys()->values();

        if ($missing->isNotEmpty()) {
            return redirect()->route($errorRoute)->withErrors([
                'email' => 'Google login is missing configuration: '.$missing->implode(', '),
            ]);
        }

        return null;
    }

    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirect(): RedirectResponse
    {
        session()->forget(self::SIGNUP_ROLE_SESSION_KEY);

        if ($response = $this->validateGoogleLoginSetup()) {
            return $response;
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Redirect the user to Google for sign up after validating the selected role.
     */
    public function redirectForSignup(Request $request): RedirectResponse
    {
        if ($response = $this->validateGoogleLoginSetup('register')) {
            return $response;
        }

        $roleId = (int) $request->query('role_id');

        $allowedRole = Role::query()
            ->whereKey($roleId)
            ->whereNotIn('slug', ['super_admin', 'ojt_student'])
            ->first();

        if (!$allowedRole) {
            return redirect()->route('register')
                ->withErrors(['role_id' => 'Please choose a valid role before signing up with Google.'])
                ->withInput();
        }

        $request->session()->put(self::SIGNUP_ROLE_SESSION_KEY, $allowedRole->id);

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Handle Google's OAuth callback.
     */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->session()->has(self::SIGNUP_ROLE_SESSION_KEY)) {
            return $this->handleSignupCallback($request);
        }

        if ($response = $this->validateGoogleLoginSetup()) {
            return $response;
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('login')->withErrors([
                'email' => 'Google login could not be completed. Please try again.',
            ]);
        }

        $email = $googleUser->getEmail();

        if (!$email) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google did not return an email address for this account.',
            ]);
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'email' => 'No account is registered for this Google email. Please contact your administrator.',
            ]);
        }

        if (array_key_exists('is_active', $user->getAttributes()) && !$user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is inactive. Please contact your administrator.',
            ]);
        }

        $user->forceFill([
            'google_id' => $googleUser->getId(),
            'google_avatar' => $googleUser->getAvatar(),
            'email_verified_at' => $user->email_verified_at ?? now(),
            'remember_token' => $user->remember_token ?? Str::random(60),
        ])->save();

        Auth::login($user, true);
        $request->session()->regenerate();

        return AuthenticatedSessionController::redirectAfterLogin($request, $user);
    }

    /**
     * Handle Google's OAuth callback for new account registration.
     */
    protected function handleSignupCallback(Request $request): RedirectResponse
    {
        if ($response = $this->validateGoogleLoginSetup('register')) {
            return $response;
        }

        $roleId = (int) $request->session()->pull(self::SIGNUP_ROLE_SESSION_KEY);

        $role = Role::query()
            ->whereKey($roleId)
            ->whereNotIn('slug', ['super_admin', 'ojt_student'])
            ->first();

        if (!$role) {
            return redirect()->route('register')
                ->withErrors(['role_id' => 'Please choose a valid role before signing up with Google.'])
                ->withInput();
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('register')->withErrors([
                'email' => 'Google sign up could not be completed. Please try again.',
            ]);
        }

        $email = $googleUser->getEmail();

        if (!$email) {
            return redirect()->route('register')->withErrors([
                'email' => 'Google did not return an email address for this account.',
            ]);
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            return redirect()->route('login')->withErrors([
                'email' => 'An account already exists for this Google email. Please sign in instead.',
            ]);
        }

        $user = new User();
        $user->name = $googleUser->getName() ?: Str::before($email, '@');
        $user->email = strtolower($email);
        $user->password = Hash::make(Str::random(40));
        $user->role_id = $role->id;
        $user->google_id = $googleUser->getId();
        $user->google_avatar = $googleUser->getAvatar();
        $user->email_verified_at = now();
        $user->remember_token = Str::random(60);
        $user->save();

        event(new Registered($user));

        Auth::login($user, true);
        $request->session()->regenerate();

        return AuthenticatedSessionController::redirectAfterLogin($request, $user);
    }
}
