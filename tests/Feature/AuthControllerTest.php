<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_display_login_page()
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
        $response->assertSee('Login');
    }

    /** @test */
    public function it_can_display_register_page()
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
        $response->assertSee('Register');
    }

    /** @test */
    public function it_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('login'), [
                'username' => 'testuser',
                'password' => 'password'
            ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_cannot_login_with_invalid_credentials()
    {
        User::factory()->create([
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password')
        ]);

        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('login'), [
                'username' => 'testuser',
                'password' => 'wrongpassword'
            ]);

        $response->assertSessionHasErrors(['username']);
        $this->assertGuest();
    }

    /** @test */
    public function it_can_register_new_user()
    {
        $userData = [
            'username' => 'newuser',
            'full_name' => 'Test User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'phone_number' => '081234567890'
        ];

        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('register'), $userData);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'full_name' => 'Test User',
            'username' => 'newuser'
        ]);
    }

    /** @test */
    public function it_validates_registration_required_fields()
    {
        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('register'), []);

        $response->assertSessionHasErrors([
            'username',
            'full_name',
            'email',
            'password',
            'phone_number'
        ]);
    }

    /** @test */
    public function it_validates_password_confirmation()
    {
        $userData = [
            'username' => 'testuser',
            'full_name' => 'Test User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'differentpassword',
            'phone_number' => '081234567890'
        ];

        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('register'), $userData);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function it_can_logout()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('logout'));

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    /** @test */
    public function it_redirects_authenticated_users_from_login_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('login'));

        $response->assertRedirect('/home');
    }

    /** @test */
    public function it_redirects_authenticated_users_from_register_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('register'));

        $response->assertRedirect('/home');
    }
}
