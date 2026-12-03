<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'https://coinfused.test/auth/google/callback',
        ]);
    }

    public function test_google_redirect_starts_oauth_flow(): void
    {
        Socialite::fake('google', GoogleUser::fake());

        $this->get(route('auth.google.redirect'))
            ->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_google_redirect_reports_missing_configuration(): void
    {
        config(['services.google.client_id' => null]);

        $this->get(route('auth.google.redirect'))
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHasErrors('google');
    }

    public function test_google_callback_reports_cancelled_consent(): void
    {
        $this->get(route('auth.google.callback').'?error=access_denied')
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHasErrors('google');
    }

    public function test_google_callback_reports_invalid_oauth_state(): void
    {
        Socialite::fake('google', function (): never {
            throw new InvalidStateException;
        });

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHasErrors('google');
    }

    public function test_google_callback_creates_verified_user_and_authenticates(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-user-100',
            'name' => 'Google User',
            'email' => 'google.user@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get(route('auth.google.callback'));

        $user = User::query()->where('email', 'google.user@example.com')->firstOrFail();

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        $this->assertModelExists($user);
        $this->assertNotNull($user->email_verified_at);
        $this->assertNotEmpty($user->password);
        $this->assertDatabaseCount('users', 1);
        $this->assertSame('google-user-100', $user->google_id);
    }

    public function test_google_callback_links_existing_user_by_verified_email_without_changing_password(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => 'local.user@example.com',
            'name' => 'Local User',
        ]);
        $existingPassword = $user->password;

        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-user-200',
            'name' => 'Google Profile Name',
            'email' => 'LOCAL.USER@EXAMPLE.COM',
            'email_verified' => true,
        ]));

        $response = $this->get(route('auth.google.callback'));

        $user->refresh();

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        $this->assertSame($existingPassword, $user->password);
        $this->assertSame('Local User', $user->name);
        $this->assertSame('google-user-200', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_google_callback_authenticates_existing_google_identity_without_creating_duplicate(): void
    {
        $user = User::factory()->create([
            'email' => 'original.email@example.com',
            'google_id' => 'google-user-300',
        ]);

        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-user-300',
            'name' => 'Changed Google Name',
            'email' => 'new.email@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'original.email@example.com',
            'google_id' => 'google-user-300',
        ]);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_google_callback_rejects_unverified_email(): void
    {
        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-user-400',
            'email' => 'unverified@example.com',
            'email_verified' => false,
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('login', absolute: false));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_google_callback_does_not_link_email_already_connected_to_another_google_identity(): void
    {
        $user = User::factory()->create([
            'email' => 'linked.user@example.com',
            'google_id' => 'google-user-500',
        ]);
        $originalPassword = $user->password;

        Socialite::fake('google', GoogleUser::fake([
            'id' => 'google-user-501',
            'email' => 'linked.user@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get(route('auth.google.callback'));

        $user->refresh();

        $response->assertRedirect(route('login', absolute: false));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
        $this->assertSame('google-user-500', $user->google_id);
        $this->assertSame($originalPassword, $user->password);
        $this->assertDatabaseCount('users', 1);
    }
}
