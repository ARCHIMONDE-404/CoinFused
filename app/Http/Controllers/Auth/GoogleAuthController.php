<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return $this->redirectToLoginWithError(
                'Google sign-in is not configured. Please use your email and password.'
            );
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return $this->redirectToLoginWithError(
                'Google sign-in is not configured. Please use your email and password.'
            );
        }

        if ($request->query->has('error')) {
            return $this->redirectToLoginWithError(
                'Google sign-in was cancelled. You can still use your email and password.'
            );
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return $this->redirectToLoginWithError(
                'Google sign-in could not be verified. Please try again.'
            );
        }

        if (! ($googleUser instanceof GoogleUser)) {
            return $this->redirectToLoginWithError(
                'Google did not return a valid user profile. Please try again.'
            );
        }

        $googleId = trim((string) $googleUser->getId());
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $emailIsVerified = filter_var(
            data_get($googleUser->getRaw(), 'email_verified', false),
            FILTER_VALIDATE_BOOLEAN
        );

        if ($googleId === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! $emailIsVerified) {
            return $this->redirectToLoginWithError(
                'Google did not provide a verified email address. Please use another sign-in method.'
            );
        }

        $user = DB::transaction(function () use ($email, $googleId, $googleUser): ?User {
            $user = User::query()
                ->where('google_id', $googleId)
                ->lockForUpdate()
                ->first();

            if ($user !== null) {
                return $user;
            }

            $user = User::query()
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if ($user !== null) {
                if ($user->google_id !== null) {
                    return null;
                }

                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                return $user;
            }

            $name = trim((string) $googleUser->getName());
            $name = $name !== '' ? $name : Str::before($email, '@');

            $user = User::create([
                'name' => Str::limit($name, 255, ''),
                'email' => $email,
                'password' => Hash::make(Str::random(64)),
                'google_id' => $googleId,
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();

            return $user;
        });

        if ($user === null) {
            return $this->redirectToLoginWithError(
                'This email is already linked to another Google account. Sign in with the linked account or your password.'
            );
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function isGoogleConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }

    private function redirectToLoginWithError(string $message): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['google' => $message]);
    }
}
