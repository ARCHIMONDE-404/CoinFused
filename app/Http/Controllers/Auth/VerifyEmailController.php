<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class VerifyEmailController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/\A\d{6}\z/'],
        ]);

        $result = DB::transaction(function () use ($user, $validated): string {
            $verificationCode = $user->emailVerificationCode()
                ->lockForUpdate()
                ->first();

            if ($verificationCode === null) {
                return 'missing';
            }

            if ($verificationCode->attempts >= self::MAX_ATTEMPTS) {
                return 'locked';
            }

            if ($verificationCode->expires_at->isPast()) {
                return 'expired';
            }

            if (! Hash::check($validated['code'], $verificationCode->code_hash)) {
                $verificationCode->increment('attempts');

                return $verificationCode->attempts >= self::MAX_ATTEMPTS
                    ? 'locked'
                    : 'invalid';
            }

            $user->markEmailAsVerified();
            $verificationCode->delete();

            return 'verified';
        });

        if ($result !== 'verified') {
            $message = match ($result) {
                'missing' => 'No active verification code was found. Request a new code.',
                'expired' => 'This verification code has expired. Request a new code.',
                'locked' => 'Too many incorrect attempts. Request a new code.',
                default => 'The verification code is incorrect.',
            };

            throw ValidationException::withMessages(['code' => $message]);
        }

        event(new Verified($user));

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
