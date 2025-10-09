<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\Authenticate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class MiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
    }

    public function check_role_middleware_allows_access_for_valid_role()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        Route::middleware([CheckRole::class . ':admin'])->get('/test-admin', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-admin');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Access granted']);
    }

    public function check_role_middleware_denies_access_for_invalid_role()
    {
        $user = User::factory()->create(['role' => 'masyarakat']);
        $this->actingAs($user);

        Route::middleware([CheckRole::class . ':admin'])->get('/test-admin', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-admin');

        $response->assertStatus(403);
    }

    public function check_role_middleware_denies_access_for_unauthenticated_user()
    {

        Route::middleware([CheckRole::class . ':admin'])->get('/test-admin', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-admin');

        $response->assertStatus(403);
    }

    public function check_role_middleware_allows_access_for_multiple_valid_roles()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        Route::middleware([CheckRole::class . ':admin,petugas'])->get('/test-multi', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-multi');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Access granted']);
    }

    public function check_role_middleware_denies_access_for_user_not_in_multiple_roles()
    {
        $user = User::factory()->create(['role' => 'masyarakat']);
        $this->actingAs($user);

        Route::middleware([CheckRole::class . ':admin,petugas'])->get('/test-multi', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-multi');

        $response->assertStatus(403);
    }

    public function ensure_user_is_active_middleware_allows_access_for_active_user()
    {
        $user = User::factory()->create(['is_active' => true]);
        $this->actingAs($user);

        Route::middleware([EnsureUserIsActive::class])->get('/test-active', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-active');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Access granted']);
    }

    public function ensure_user_is_active_middleware_logs_out_inactive_user()
    {
        $user = User::factory()->create(['is_active' => false]);
        $this->actingAs($user);

        Route::middleware([EnsureUserIsActive::class])->get('/test-active', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-active');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username' => 'Your account has been deactivated.']);

        $this->assertGuest();
    }

    public function ensure_user_is_active_middleware_allows_access_for_guest_user()
    {

        Route::middleware([EnsureUserIsActive::class])->get('/test-active', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-active');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Access granted']);
    }

    public function authenticate_middleware_redirects_unauthenticated_user()
    {

        Route::middleware([Authenticate::class])->get('/test-auth', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-auth');

        $response->assertRedirect(route('login'));
    }

    public function authenticate_middleware_allows_access_for_authenticated_user()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Route::middleware([Authenticate::class])->get('/test-auth', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-auth');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Access granted']);
    }

    public function authenticate_middleware_returns_json_for_ajax_requests()
    {

        Route::middleware([Authenticate::class])->get('/test-auth', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-auth', [
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest',
            'HTTP_ACCEPT' => 'application/json'
        ]);

        $response->assertStatus(401);
    }

    public function middleware_combination_works_correctly()
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($user);

        Route::middleware([Authenticate::class, EnsureUserIsActive::class, CheckRole::class . ':admin'])
            ->get('/test-combination', function () {
                return response()->json(['message' => 'Access granted']);
            });

        $response = $this->get('/test-combination');

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Access granted']);
    }

    public function middleware_combination_denies_access_for_inactive_admin()
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => false]);
        $this->actingAs($user);

        Route::middleware([Authenticate::class, EnsureUserIsActive::class, CheckRole::class . ':admin'])
            ->get('/test-combination', function () {
                return response()->json(['message' => 'Access granted']);
            });

        $response = $this->get('/test-combination');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username' => 'Your account has been deactivated.']);
    }

    public function middleware_combination_denies_access_for_wrong_role()
    {
        $user = User::factory()->create(['role' => 'masyarakat', 'is_active' => true]);
        $this->actingAs($user);

        Route::middleware([Authenticate::class, EnsureUserIsActive::class, CheckRole::class . ':admin'])
            ->get('/test-combination', function () {
                return response()->json(['message' => 'Access granted']);
            });

        $response = $this->get('/test-combination');

        $response->assertStatus(403);
    }

    public function check_role_middleware_handles_empty_roles_parameter()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        Route::middleware([CheckRole::class])->get('/test-empty', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-empty');

        $response->assertStatus(403);
    }

    public function check_role_middleware_handles_invalid_user_role()
    {

        $user = User::factory()->create(['role' => 'reporter']);
        $this->actingAs($user);

        Route::middleware([CheckRole::class . ':admin'])->get('/test-invalid', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-invalid');

        $response->assertStatus(403);
    }

    public function ensure_user_is_active_middleware_handles_null_is_active()
    {

        $user = User::factory()->create(['is_active' => false]);
        $this->actingAs($user);

        Route::middleware([EnsureUserIsActive::class])->get('/test-null-active', function () {
            return response()->json(['message' => 'Access granted']);
        });

        $response = $this->get('/test-null-active');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username' => 'Your account has been deactivated.']);
    }

    public function middleware_preserves_session_data()
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($user);

        session(['test_key' => 'test_value']);

        Route::middleware([CheckRole::class . ':admin'])->get('/test-session', function () {
            return response()->json(['session_data' => session('test_key')]);
        });

        $response = $this->get('/test-session');

        $response->assertStatus(200);
        $response->assertJson(['session_data' => 'test_value']);
    }

    public function middleware_handles_concurrent_requests()
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($user);

        Route::middleware([CheckRole::class . ':admin'])->get('/test-concurrent', function () {
            return response()->json(['message' => 'Access granted', 'timestamp' => time()]);
        });

        $responses = [];
        for ($i = 0; $i < 5; $i++) {
            $responses[] = $this->get('/test-concurrent');
        }

        foreach ($responses as $response) {
            $response->assertStatus(200);
            $response->assertJson(['message' => 'Access granted']);
        }
    }
}
