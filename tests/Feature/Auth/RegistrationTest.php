<?php

namespace Tests\Feature\Auth;

use App\Mail\EmailVerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Mail::fake();

        $limiterKey = 'email-verification:send:'.hash('sha256', 'test@example.com');
        RateLimiter::clear($limiterKey);
        RateLimiter::clear('email-verification:cooldown:'.hash('sha256', 'test@example.com'));

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();
        $verificationCode = EmailVerificationCode::query()->whereBelongsTo($user)->firstOrFail();
        $sentCode = null;

        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use (&$sentCode): bool {
            $sentCode = $mail->code;
            $mail->assertSeeInHtml('Verify your email');
            $mail->assertSeeInHtml($mail->code);
            $mail->assertSeeInText('10 minutes');

            return $mail->hasTo('test@example.com');
        });

        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->email_verified_at);
        $this->assertIsString($sentCode);
        $this->assertMatchesRegularExpression('/\A\d{6}\z/', $sentCode);
        $this->assertTrue(Hash::check($sentCode, $verificationCode->code_hash));
        $response->assertRedirect(route('verification.notice', absolute: false));

        $this->get(route('verification.notice'))->assertOk();
        Mail::assertSent(EmailVerificationCodeMail::class, 1);
    }

    public function test_failed_verification_email_keeps_user_on_verification_page_with_error(): void
    {
        $limiterKey = 'email-verification:send:'.hash('sha256', 'test@example.com');
        RateLimiter::clear($limiterKey);
        RateLimiter::clear('email-verification:cooldown:'.hash('sha256', 'test@example.com'));
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP unavailable'));

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('verification.notice', absolute: false))
            ->assertSessionHasErrors([
                'resend' => 'We could not send the verification email. Check the Gmail SMTP settings and try again.',
            ])
            ->assertSessionMissing('status');
    }
}
