<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailVerificationCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $code = $user->emailVerificationCode;
        $hasUsableCode = $code !== null
            && $code->expires_at->isFuture()
            && $code->attempts < 5;

        if (! $hasUsableCode) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (ValidationException $exception) {
                $message = $exception->errors()['resend'][0] ?? 'We could not send the verification email. Try again.';
                $request->session()->flash('verification_delivery_error', $message);
            }
        }

        return view('auth.verify-email', [
            'user' => $user,
            'resendAvailableIn' => app(EmailVerificationCodeService::class)->resendAvailableIn($user),
        ]);
    }
}
