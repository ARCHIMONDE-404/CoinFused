<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_password_field_renders_visibility_toggle(): void
    {
        $response = $this->get('/login');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('data-password-visibility-toggle', false);
        $this->assertSame(1, substr_count($response->getContent(), 'data-password-visibility-toggle'));
        $this->assertStringContainsString('type="password"', $content);
        $this->assertStringContainsString('x-bind:type="passwordVisible ? \'text\' : \'password\'"', $content);
        $this->assertStringContainsString('eyeOffWhenHidden: true', $content);
        $this->assertStringContainsString('x-show="passwordVisible === eyeOffWhenHidden"', $content);
        $this->assertStringContainsString('x-if="passwordVisible !== eyeOffWhenHidden"', $content);
        $this->assertStringContainsString('x-on:click="passwordVisible = ! passwordVisible"', $content);
        $this->assertStringContainsString('type="button"', $content);
    }

    public function test_registration_password_fields_render_visibility_toggles(): void
    {
        $response = $this->get('/register');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('data-password-visibility-toggle', false);
        $this->assertSame(2, substr_count($response->getContent(), 'data-password-visibility-toggle'));
        $this->assertSame(2, substr_count($content, 'type="password"'));
        $this->assertSame(2, substr_count($content, 'eyeOffWhenHidden: true'));
        $this->assertSame(2, substr_count($content, 'x-show="passwordVisible === eyeOffWhenHidden"'));
        $this->assertSame(2, substr_count($content, 'x-if="passwordVisible !== eyeOffWhenHidden"'));
        $this->assertSame(2, substr_count($content, 'x-on:click="passwordVisible = ! passwordVisible"'));
    }

    public function test_reset_password_fields_render_visibility_toggles(): void
    {
        $response = $this->get('/reset-password/test-token?email=test@example.com');

        $response->assertOk();
        $response->assertSee('data-password-visibility-toggle', false);
        $this->assertSame(2, substr_count($response->getContent(), 'data-password-visibility-toggle'));
    }

    public function test_password_confirmation_field_renders_visibility_toggle(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/confirm-password');

        $response->assertOk();
        $response->assertSee('data-password-visibility-toggle', false);
        $this->assertSame(1, substr_count($response->getContent(), 'data-password-visibility-toggle'));
    }
}
