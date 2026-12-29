<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_credentials_return_to_the_login_form_without_the_password(): void
    {
        $this->post('/login', ['email' => 'invalid', 'password' => 'secret'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('_old_input.password');
    }

    public function test_admin_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create();

        $this->get('/assets')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Email');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/assets');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_repeated_failed_logins_are_limited(): void
    {
        $user = User::factory()->create();
        $login = ['email' => $user->email, 'password' => 'salah'];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', $login)->assertSessionHasErrors('email');
        }

        $login['password'] = 'password';
        $this->post('/login', $login)->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
