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
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_screen_can_be_rendered_for_an_unverified_user(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('verification.notice'));

        $response->assertOk()
            ->assertSee('6-digit code')
            ->assertSee($user->email);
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

    public function test_verification_code_resends_are_limited_to_five_per_hour(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        $this->sendCodeTo($user);

        for ($send = 0; $send < 4; $send++) {
            $response = $this->from(route('verification.notice'))
                ->actingAs($user)
                ->post(route('verification.send'));

            $response->assertRedirect(route('verification.notice', absolute: false))
                ->assertSessionHas('status', 'verification-code-sent');
        }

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
        $limiterKey = 'email-verification:send:'.hash('sha256', strtolower($user->email));
        RateLimiter::clear($limiterKey);

        $user->sendEmailVerificationNotification();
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
