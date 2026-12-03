<?php

namespace App\Services;

use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Throwable;

class EmailVerificationCodeService
{
    private const CODE_LIFETIME_MINUTES = 10;

    private const RESEND_COOLDOWN_SECONDS = 180;

    private const MAX_SENDS_PER_HOUR = 5;

    public function resendAvailableIn(User $user): int
    {
        return RateLimiter::availableIn($this->cooldownLimiterKey($user));
    }

    public function send(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        $limiterKey = 'email-verification:send:'.hash(
            'sha256',
            strtolower($user->getEmailForVerification())
        );
        $cooldownLimiterKey = $this->cooldownLimiterKey($user);

        if ($this->resendAvailableIn($user) > 0) {
            throw ValidationException::withMessages([
                'resend' => 'Please wait for the countdown before requesting another verification code.',
            ]);
        }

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

        try {
            Mail::to($user)->send(new EmailVerificationCodeMail($code));
        } catch (Throwable $exception) {
            Log::warning('Coinfused verification email delivery failed.', [
                'exception' => $exception::class,
            ]);

            throw ValidationException::withMessages([
                'resend' => 'We could not send the verification email. Check the Gmail SMTP settings and try again.',
            ]);
        }

        RateLimiter::hit($limiterKey, 3600);
        RateLimiter::hit($cooldownLimiterKey, self::RESEND_COOLDOWN_SECONDS);
    }

    private function cooldownLimiterKey(User $user): string
    {
        return 'email-verification:cooldown:'.hash(
            'sha256',
            strtolower($user->getEmailForVerification())
        );
    }
}
