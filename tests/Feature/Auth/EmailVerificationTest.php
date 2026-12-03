<?php

namespace Tests\Feature\Auth;

use App\Mail\EmailVerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use LogicException;
use RuntimeException;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_screen_can_be_rendered_for_an_unverified_user(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->clearRateLimitsFor($user);

        $response = $this->actingAs($user)->get(route('verification.notice'));

        $response->assertOk()
            ->assertSee('6-digit code')
            ->assertSee($user->email);
        $response->assertSee('Resend available in');

        Mail::assertSent(EmailVerificationCodeMail::class, fn (EmailVerificationCodeMail $mail): bool => $mail->hasTo($user->email));
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $user->id]);
    }

    public function test_reloading_verification_page_does_not_resend_an_active_code(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->clearRateLimitsFor($user);

        $this->actingAs($user)->get(route('verification.notice'))->assertOk();
        $this->get(route('verification.notice'))->assertOk();

        Mail::assertSent(EmailVerificationCodeMail::class, 1);
    }

    public function test_automatic_delivery_failure_is_shown_on_verification_page(): void
    {
        $user = User::factory()->unverified()->create();
        $this->clearRateLimitsFor($user);
        Mail::shouldReceive('to')->once()->with($user)->andThrow(new RuntimeException('SMTP unavailable'));

        $response = $this->actingAs($user)->get(route('verification.notice'));

        $response->assertOk()
            ->assertSee('We could not send the verification email. Check the Gmail SMTP settings and try again.')
            ->assertDontSee('A new verification code has been sent.');
        $this->assertSame(0, RateLimiter::availableIn('email-verification:cooldown:'.hash('sha256', strtolower($user->email))));
    }

    public function test_multiple_existing_users_receive_and_verify_their_own_codes(): void
    {
        Mail::fake();
        $firstUser = User::factory()->unverified()->create();
        $secondUser = User::factory()->unverified()->create();
        $this->clearRateLimitsFor($firstUser);
        $this->clearRateLimitsFor($secondUser);

        $this->actingAs($firstUser)->get(route('verification.notice'))->assertOk();
        $this->actingAs($secondUser)->get(route('verification.notice'))->assertOk();

        Mail::assertSent(EmailVerificationCodeMail::class, fn (EmailVerificationCodeMail $mail): bool => $mail->hasTo($firstUser->email));
        Mail::assertSent(EmailVerificationCodeMail::class, fn (EmailVerificationCodeMail $mail): bool => $mail->hasTo($secondUser->email));
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $firstUser->id]);
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $secondUser->id]);

        $firstCode = $this->currentCodeFor($firstUser);
        $secondCode = $this->currentCodeFor($secondUser);

        $this->actingAs($firstUser)
            ->post(route('verification.verify'), ['code' => $firstCode])
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertNotNull($firstUser->fresh()->email_verified_at);

        $this->actingAs($secondUser)
            ->post(route('verification.verify'), ['code' => $secondCode])
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertNotNull($secondUser->fresh()->email_verified_at);
    }

    public function test_another_users_code_cannot_verify_the_authenticated_account(): void
    {
        $firstUser = User::factory()->unverified()->create();
        $secondUser = User::factory()->unverified()->create();

        $firstUser->emailVerificationCode()->create([
            'code_hash' => Hash::make('111111'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);
        $secondUser->emailVerificationCode()->create([
            'code_hash' => Hash::make('222222'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        $this->actingAs($secondUser)
            ->post(route('verification.verify'), ['code' => '111111'])
            ->assertSessionHasErrors(['code' => 'The verification code is incorrect.']);

        $this->assertNull($secondUser->fresh()->email_verified_at);
        $this->assertNull($firstUser->fresh()->email_verified_at);

        $this->actingAs($secondUser)
            ->post(route('verification.verify'), ['code' => '222222'])
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertNotNull($secondUser->fresh()->email_verified_at);
        $this->assertNull($firstUser->fresh()->email_verified_at);
    }

    public function test_valid_code_verifies_the_email_and_invalidates_the_code(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);
        $code = $this->currentCodeFor($user);

        $response = $this->actingAs($user)->post(route('verification.verify'), ['code' => $code]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertDatabaseMissing('email_verification_codes', ['user_id' => $user->id]);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_expired_code_does_not_verify_the_email(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);
        $code = $this->currentCodeFor($user);
        $this->travel(11)->minutes();

        $response = $this->actingAs($user)->post(route('verification.verify'), ['code' => $code]);

        $response->assertSessionHasErrors([
            'code' => 'This verification code has expired. Request a new code.',
        ]);
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_invalid_code_increments_attempts_without_verifying_the_email(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);
        $correctCode = $this->currentCodeFor($user);
        $wrongCode = str_pad((string) (((int) $correctCode + 1) % 1000000), 6, '0', STR_PAD_LEFT);

        $response = $this->actingAs($user)->post(route('verification.verify'), ['code' => $wrongCode]);

        $response->assertSessionHasErrors([
            'code' => 'The verification code is incorrect.',
        ]);
        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertDatabaseHas('email_verification_codes', [
            'user_id' => $user->id,
            'attempts' => 1,
        ]);
    }

    public function test_verification_locks_after_five_incorrect_attempts(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);
        $correctCode = $this->currentCodeFor($user);
        $wrongCode = str_pad((string) (((int) $correctCode + 1) % 1000000), 6, '0', STR_PAD_LEFT);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $response = $this->actingAs($user)->post(route('verification.verify'), ['code' => $wrongCode]);
        }

        $response->assertSessionHasErrors([
            'code' => 'Too many incorrect attempts. Request a new code.',
        ]);
        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertDatabaseHas('email_verification_codes', [
            'user_id' => $user->id,
            'attempts' => 5,
        ]);
    }

    public function test_resending_replaces_the_old_code(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);
        $oldCode = $this->currentCodeFor($user);
        $this->travel(181)->seconds();

        $response = $this->from(route('verification.notice'))
            ->actingAs($user)
            ->post(route('verification.send'));

        $response->assertRedirect(route('verification.notice', absolute: false))
            ->assertSessionHas('status', 'verification-code-sent');

        $verificationCode = EmailVerificationCode::query()->whereBelongsTo($user)->firstOrFail();
        $newCode = null;

        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use ($verificationCode, &$newCode): bool {
            if (Hash::check($mail->code, $verificationCode->code_hash)) {
                $newCode = $mail->code;

                return true;
            }

            return false;
        });

        $this->assertIsString($newCode);
        $this->assertNotSame($oldCode, $newCode);

        $oldCodeResponse = $this->actingAs($user)->post(route('verification.verify'), ['code' => $oldCode]);
        $oldCodeResponse->assertSessionHasErrors('code');

        $newCodeResponse = $this->actingAs($user)->post(route('verification.verify'), ['code' => $newCode]);
        $newCodeResponse->assertRedirect(route('dashboard', absolute: false));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_failed_resend_shows_an_error_without_success_status(): void
    {
        $user = User::factory()->unverified()->create();
        RateLimiter::clear('email-verification:send:'.hash('sha256', strtolower($user->email)));
        Mail::shouldReceive('to')->once()->with($user)->andThrow(new RuntimeException('SMTP unavailable'));

        $response = $this->from(route('verification.notice'))
            ->actingAs($user)
            ->post(route('verification.send'));

        $response->assertRedirect(route('verification.notice', absolute: false))
            ->assertSessionHasErrors([
                'resend' => 'We could not send the verification email. Check the Gmail SMTP settings and try again.',
            ])
            ->assertSessionMissing('status');
        $this->assertSame(0, RateLimiter::availableIn('email-verification:cooldown:'.hash('sha256', strtolower($user->email))));
    }

    public function test_resend_is_blocked_until_three_minute_cooldown_expires(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->clearRateLimitsFor($user);
        $user->sendEmailVerificationNotification();

        $this->from(route('verification.notice'))
            ->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHasErrors(['resend' => 'Please wait for the countdown before requesting another verification code.'])
            ->assertSessionMissing('status');
        Mail::assertSent(EmailVerificationCodeMail::class, 1);

        $this->travel(181)->seconds();

        $this->from(route('verification.notice'))
            ->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHas('status', 'verification-code-sent');
        Mail::assertSent(EmailVerificationCodeMail::class, 2);

        $this->get(route('verification.notice'))
            ->assertSee('A new verification code has been sent.')
            ->assertDontSee('verification-code-sent')
            ->assertSee('Resend available in')
            ->assertSee('03:00');
    }

    public function test_verification_code_resends_are_limited_to_five_per_hour(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);

        for ($send = 0; $send < 4; $send++) {
            $this->travel(181)->seconds();
            $response = $this->from(route('verification.notice'))
                ->actingAs($user)
                ->post(route('verification.send'));

            $response->assertRedirect(route('verification.notice', absolute: false))
                ->assertSessionHas('status', 'verification-code-sent');
        }

        $this->travel(181)->seconds();
        $response = $this->from(route('verification.notice'))
            ->actingAs($user)
            ->post(route('verification.send'));

        $response->assertSessionHasErrors([
            'resend' => 'Please wait before requesting another verification code.',
        ]);
        Mail::assertSent(EmailVerificationCodeMail::class, 5);
    }

    public function test_unverified_users_cannot_access_dashboard_or_financial_pages(): void
    {
        $user = User::factory()->unverified()->create();

        foreach (['/dashboard', '/expenses', '/incomes', '/savings', '/monthly-money'] as $path) {
            $this->actingAs($user)
                ->get($path)
                ->assertRedirect(route('verification.notice', absolute: false));
        }
    }

    public function test_unverified_users_cannot_create_financial_records(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->post('/expenses', [
            'item_name' => 'Coffee',
            'amount' => '4.50',
            'expense_date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('verification.notice', absolute: false));
        $this->assertDatabaseCount('expenses', 0);
    }

    private function sendCodeTo(User $user): void
    {
        $this->clearRateLimitsFor($user);

        $user->sendEmailVerificationNotification();
    }

    private function clearRateLimitsFor(User $user): void
    {
        $emailHash = hash('sha256', strtolower($user->email));
        RateLimiter::clear('email-verification:send:'.$emailHash);
        RateLimiter::clear('email-verification:cooldown:'.$emailHash);
    }

    private function currentCodeFor(User $user): string
    {
        $verificationCode = EmailVerificationCode::query()->whereBelongsTo($user)->firstOrFail();
        $code = null;

        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use ($verificationCode, &$code): bool {
            if (Hash::check($mail->code, $verificationCode->code_hash)) {
                $code = $mail->code;

                return true;
            }

            return false;
        });

        return $code ?? throw new LogicException('No matching verification code email was sent.');
    }
}
