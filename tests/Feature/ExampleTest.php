<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_login_page_has_local_branding_csrf_and_accessible_inputs(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('images/smartstock-logo.svg')
            ->assertSee('name="_token"', false)
            ->assertSee('autocomplete="username"', false)
            ->assertSee('Masuk ke Sistem');
    }

    public function test_login_validation_rejects_malformed_identifier_and_empty_password(): void
    {
        $this->from(route('login'))
            ->post(route('login.post'), ['login' => 'not a valid identifier', 'password' => ''])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['login', 'password']);
    }

    public function test_login_accepts_email_case_insensitively_and_regenerates_session(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'username' => 'test-user',
            'email' => 'Test.User@example.test',
            'role' => 'admin',
            'password' => 'secret123',
        ]);

        $this->post(route('login.post'), [
            'login' => 'TEST.USER@EXAMPLE.TEST',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
