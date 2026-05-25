<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_render_single_purpose_porto_forms(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('My Account')
            ->assertSee(route('user.auth'), false)
            ->assertDontSee(route('user.store'), false)
            ->assertSee('id="login-email"', false)
            ->assertDontSee('id="register-email"', false);

        $this->get(route('user.register'))
            ->assertOk()
            ->assertSee('Register')
            ->assertSee(route('user.store'), false)
            ->assertDontSee(route('user.auth'), false)
            ->assertSee('id="register-email"', false)
            ->assertDontSee('id="login-email"', false);
    }

    public function test_register_form_creates_user_from_account_page(): void
    {
        $this->post(route('user.store'), [
            'form_type' => 'register',
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
        ]);
    }

    public function test_failed_login_uses_login_error_bag(): void
    {
        $this->from(route('login'))
            ->post(route('user.auth'), [
                'form_type' => 'login',
                'email' => 'missing@example.com',
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email'], null, 'login');
    }
}
