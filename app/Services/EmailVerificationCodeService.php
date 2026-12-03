<?php

namespace App\Services;

use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class EmailVerificationCodeService
{
    private const CODE_LIFETIME_MINUTES = 10;

    private const MAX_SENDS_PER_HOUR = 5;

    public function send(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        $limiterKey = 'email-verification:send:'.hash(
            'sha256',
            strtolower($user->getEmailForVerification())
        );

        if (RateLimiter::tooManyAttempts($limiterKey, self::MAX_SENDS_PER_HOUR)) {
            throw ValidationException::withMessages([
                'resend' => 'Please wait before requesting another verification code.',
            ]);
        }

        $existingCode = $user->emailVerificationCode()->first();

        do {
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while ($existingCode !== null && Hash::check($code, $existingCode->code_hash));

        $user->emailVerificationCode()->updateOrCreate([], [
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::CODE_LIFETIME_MINUTES),
            'attempts' => 0,
        ]);

        Mail::to($user)->send(new EmailVerificationCodeMail($code));

        RateLimiter::hit($limiterKey, 3600);
    }
}
