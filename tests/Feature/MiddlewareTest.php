<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MiddlewareTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_middleware_redirects_authenticated_users()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('login'));
        $response->assertRedirect('/dashboard');

        $response = $this->get(route('register'));
        $response->assertRedirect('/dashboard');
    }

    /** @test */
    public function auth_middleware_redirects_guests()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect('/login');

        $response = $this->get(route('dashboard.suspects.index'));
        $response->assertRedirect('/login');
    }

    /** @test */
    public function admin_middleware_allows_admin_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
    }

    /** @test */
    public function admin_middleware_allows_officer_users()
    {
        $officer = User::factory()->create(['role' => 'officer']);
        $this->actingAs($officer);

        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);
    }

    /** @test */
    public function admin_middleware_blocks_public_users()
    {
        $public = User::factory()->create(['role' => 'public']);
        $this->actingAs($public);

        $response = $this->get(route('dashboard'));
        $response->assertStatus(403);
    }

    /** @test */
    public function public_middleware_allows_public_users()
    {
        $public = User::factory()->create(['role' => 'public']);
        $this->actingAs($public);

        $response = $this->get(route('public.reports.create'));
        $response->assertStatus(200);
    }

    /** @test */
    public function public_middleware_allows_admin_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $response = $this->get(route('public.reports.create'));
        $response->assertStatus(200);
    }

    /** @test */
    public function public_middleware_allows_officer_users()
    {
        $officer = User::factory()->create(['role' => 'officer']);
        $this->actingAs($officer);

        $response = $this->get(route('public.reports.create'));
        $response->assertStatus(200);
    }

    /** @test */
    public function csrf_middleware_protects_forms()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('dashboard.suspects.store'), [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => 1,
            'role_in_case' => 'pelaku'
        ]);

        $response->assertStatus(419); // CSRF token mismatch
    }

    /** @test */
    public function throttle_middleware_limits_login_attempts()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        // Attempt login multiple times with wrong password
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post(route('login'), [
                'email' => 'test@example.com',
                'password' => 'wrongpassword'
            ]);
        }

        $response->assertStatus(429); // Too Many Requests
    }

    /** @test */
    public function throttle_middleware_limits_registration_attempts()
    {
        // Attempt registration multiple times
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post(route('register'), [
                'full_name' => 'Test User ' . $i,
                'email' => 'test' . $i . '@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'phone_number' => '081234567890'
            ]);
        }

        $response->assertStatus(429); // Too Many Requests
    }
}
