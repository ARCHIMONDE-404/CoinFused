<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();
        Mail::fake();
        RateLimiter::clear('email-verification:send:'.hash('sha256', 'test@example.com'));

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('verification.notice', absolute: false));

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertDatabaseHas('email_verification_codes', ['user_id' => $user->id]);
        Mail::assertSent(EmailVerificationCodeMail::class, fn (EmailVerificationCodeMail $mail): bool => $mail->hasTo('test@example.com'));
    }

    public function test_changing_email_replaces_any_pending_verification_code(): void
    {
        Mail::fake();
        $user = User::factory()->unverified()->create();
        RateLimiter::clear('email-verification:send:'.hash('sha256', strtolower($user->email)));
        RateLimiter::clear('email-verification:send:'.hash('sha256', 'new-address@example.com'));
        $user->sendEmailVerificationNotification();

        $oldCodeRecord = EmailVerificationCode::query()->whereBelongsTo($user)->firstOrFail();
        $oldCode = null;

        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use ($oldCodeRecord, $user, &$oldCode): bool {
            if ($mail->hasTo($user->email) && Hash::check($mail->code, $oldCodeRecord->code_hash)) {
                $oldCode = $mail->code;

                return true;
            }

            return false;
        });

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => 'new-address@example.com',
            ]);

        $response->assertRedirect(route('verification.notice', absolute: false));

        $newCodeRecord = EmailVerificationCode::query()->whereBelongsTo($user)->firstOrFail();
        $this->assertIsString($oldCode);
        $this->assertFalse(Hash::check($oldCode, $newCodeRecord->code_hash));
        $this->assertNull($user->fresh()->email_verified_at);

        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use ($newCodeRecord): bool {
            return $mail->hasTo('new-address@example.com')
                && Hash::check($mail->code, $newCodeRecord->code_hash);
        });
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
