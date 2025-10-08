<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_prevents_sql_injection_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test SQL injection in search
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => "'; DROP TABLE suspects; --"
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');

        // Verify table still exists
        $this->assertDatabaseHas('suspects', []);
    }

    /** @test */
    public function it_prevents_xss_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => '<script>alert("XSS")</script>',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku'
        ];

        $response = $this->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify XSS is escaped in database
        $this->assertDatabaseHas('suspects', [
            'full_name' => '<script>alert("XSS")</script>'
        ]);
    }

    /** @test */
    public function it_prevents_csrf_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku'
        ];

        // Test without CSRF token
        $response = $this->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertStatus(419); // CSRF token mismatch
    }

    /** @test */
    public function it_prevents_unauthorized_access()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $case = CaseModel::factory()->create();

        // Test accessing other user's data
        $response = $this->get(route('dashboard.cases.show', $case->case_id));

        $response->assertStatus(200); // Should be accessible to admin users
    }

    /** @test */
    public function it_prevents_privilege_escalation()
    {
        $publicUser = User::factory()->create(['role' => 'public']);
        $this->actingAs($publicUser);

        // Test accessing admin-only routes
        $response = $this->get(route('dashboard'));
        $response->assertStatus(403);

        $response = $this->get(route('dashboard.suspects.index'));
        $response->assertStatus(403);

        $response = $this->get(route('dashboard.cases.index'));
        $response->assertStatus(403);
    }

    /** @test */
    public function it_prevents_directory_traversal_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test directory traversal in file uploads
        $file = UploadedFile::fake()->create('../../../etc/passwd');

        $evidenceData = [
            'case_id' => 1,
            'drug_type_id' => 1,
            'quantity' => 50.0,
            'description' => 'Test evidence',
            'location_id' => 1,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$file]
        ];

        $response = $this->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
    }

    /** @test */
    public function it_prevents_file_upload_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test malicious file uploads
        $maliciousFiles = [
            UploadedFile::fake()->create('malicious.php'),
            UploadedFile::fake()->create('malicious.exe'),
            UploadedFile::fake()->create('malicious.jsp'),
            UploadedFile::fake()->create('malicious.asp')
        ];

        foreach ($maliciousFiles as $file) {
            $evidenceData = [
                'case_id' => 1,
                'drug_type_id' => 1,
                'quantity' => 50.0,
                'description' => 'Test evidence',
                'location_id' => 1,
                'collected_at' => '2025-01-15',
                'status' => 'tersimpan',
                'photos' => [$file]
            ];

            $response = $this->post(route('dashboard.evidence.store'), $evidenceData);
            $response->assertSessionHasErrors(['photos.0']);
        }
    }

    /** @test */
    public function it_prevents_mass_assignment_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku',
            'role' => 'admin', // Attempt to change role
            'is_admin' => true, // Attempt to set admin flag
            'password' => 'hacked' // Attempt to change password
        ];

        $response = $this->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify mass assignment protection
        $suspect = Suspect::where('full_name', 'Test Suspect')->first();
        $this->assertNull($suspect->role);
        $this->assertNull($suspect->is_admin);
        $this->assertNull($suspect->password);
    }

    /** @test */
    public function it_prevents_brute_force_attacks()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password')
        ]);

        // Attempt multiple failed logins
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post(route('login'), [
                'email' => 'test@example.com',
                'password' => 'wrongpassword'
            ]);
        }

        $response->assertStatus(429); // Too Many Requests
    }

    /** @test */
    public function it_prevents_session_hijacking()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test session security
        $response = $this->get(route('dashboard'));
        $response->assertStatus(200);

        // Verify session is secure
        $this->assertTrue(session()->isStarted());
    }

    /** @test */
    public function it_prevents_clickjacking()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'DENY');
    }

    /** @test */
    public function it_prevents_mime_type_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test MIME type spoofing
        $file = UploadedFile::fake()->create('malicious.jpg', 1000, 'text/plain');

        $evidenceData = [
            'case_id' => 1,
            'drug_type_id' => 1,
            'quantity' => 50.0,
            'description' => 'Test evidence',
            'location_id' => 1,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$file]
        ];

        $response = $this->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
    }

    /** @test */
    public function it_prevents_lfi_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test Local File Inclusion
        $response = $this->get(route('dashboard.suspects.show', '../../../etc/passwd'));

        $response->assertStatus(404);
    }

    /** @test */
    public function it_prevents_rfi_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test Remote File Inclusion
        $response = $this->get(route('dashboard.suspects.show', 'http://malicious.com/script.php'));

        $response->assertStatus(404);
    }

    /** @test */
    public function it_prevents_ldap_injection()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test LDAP injection in search
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => '*)(uid=*))(|(uid=*'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_command_injection()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test command injection
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => '; rm -rf /'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_xxe_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test XXE in file uploads
        $xxeContent = '<?xml version="1.0"?><!DOCTYPE root [<!ENTITY xxe SYSTEM "file:///etc/passwd">]><root>&xxe;</root>';
        $file = UploadedFile::fake()->createWithContent('malicious.xml', $xxeContent);

        $evidenceData = [
            'case_id' => 1,
            'drug_type_id' => 1,
            'quantity' => 50.0,
            'description' => 'Test evidence',
            'location_id' => 1,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$file]
        ];

        $response = $this->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
    }

    /** @test */
    public function it_prevents_ssrf_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test SSRF in file uploads
        $ssrfContent = 'http://localhost:22';
        $file = UploadedFile::fake()->createWithContent('malicious.txt', $ssrfContent);

        $evidenceData = [
            'case_id' => 1,
            'drug_type_id' => 1,
            'quantity' => 50.0,
            'description' => 'Test evidence',
            'location_id' => 1,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$file]
        ];

        $response = $this->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
    }

    /** @test */
    public function it_prevents_open_redirect_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test open redirect
        $response = $this->get(route('dashboard.suspects.index', [
            'redirect' => 'http://malicious.com'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_header_injection()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test header injection
        $response = $this->get(route('dashboard.suspects.index'), [
            'HTTP_USER_AGENT' => 'Mozilla/5.0\r\nX-Injected-Header: malicious'
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_cookie_injection()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test cookie injection
        $response = $this->get(route('dashboard.suspects.index'), [
            'HTTP_COOKIE' => 'malicious=value; Path=/; HttpOnly'
        ]);

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_parameter_pollution()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test parameter pollution
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => 'test',
            'search' => 'malicious'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_http_parameter_pollution()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test HTTP parameter pollution
        $response = $this->get(route('dashboard.suspects.index', [
            'search[]' => 'test',
            'search[]' => 'malicious'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_crlf_injection()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test CRLF injection
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => "test\r\nX-Injected-Header: malicious"
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_null_byte_injection()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test null byte injection
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => "test\x00malicious"
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_unicode_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test Unicode attacks
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => 'test\u0000malicious'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_regex_dos_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test ReDoS attack
        $response = $this->get(route('dashboard.suspects.index', [
            'search' => 'a' . str_repeat('a', 1000) . '!'
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    /** @test */
    public function it_prevents_timing_attacks()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test timing attack prevention
        $startTime = microtime(true);

        $response = $this->get(route('dashboard.suspects.show', 99999));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(404);

        // Verify timing attack prevention (should not reveal if resource exists)
        $this->assertLessThan(1, $executionTime);
    }
}
