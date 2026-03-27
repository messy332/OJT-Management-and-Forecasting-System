<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthenticatedSessionController extends Controller
{
    /**
     * Ensure Google login prerequisites exist before redirecting.
     */
    protected function validateGoogleLoginSetup(): ?RedirectResponse
    {
        if (!class_exists(\Laravel\Socialite\Facades\Socialite::class)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google login is not ready yet. Install the Socialite package first: composer update laravel/socialite',
            ]);
        }

        $missing = collect([
            'GOOGLE_CLIENT_ID' => config('services.google.client_id'),
            'GOOGLE_CLIENT_SECRET' => config('services.google.client_secret'),
            'GOOGLE_REDIRECT_URI' => config('services.google.redirect'),
        ])->filter(fn ($value) => blank($value))->keys()->values();

        if ($missing->isNotEmpty()) {
            return redirect()->route('login')->withErrors([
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
        if ($response = $this->validateGoogleLoginSetup()) {
            return $response;
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    /**
     * Handle Google's OAuth callback.
     */
    public function callback(Request $request): RedirectResponse
    {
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
}
