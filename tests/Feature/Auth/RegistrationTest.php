<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false);
    }

    public function test_login_screen_has_password_visibility_toggle_without_demo_credentials(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-password-toggle="password"', false)
            ->assertDontSee('admin@gmail.com')
            ->assertDontSee('petugas@gmail.com')
            ->assertDontSee('penyewa@gmail.com')
            ->assertDontSee('penyewa2@gmail.com')
            ->assertDontSee('password123');
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Registrasi berhasil. Silakan masuk menggunakan akun baru Anda.');

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'penyewa',
        ]);
    }
}
