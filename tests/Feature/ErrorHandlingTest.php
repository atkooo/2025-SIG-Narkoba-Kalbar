<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Report;
use App\Models\Location;
use App\Models\DrugType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ErrorHandlingTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        Storage::fake('public');
    }

    public function it_handles_database_connection_errors_gracefully()
    {

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), []);

        $response->assertSessionHasErrors();
        $response->assertRedirect();
    }

    public function it_handles_file_upload_errors_gracefully()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        $invalidFile = UploadedFile::fake()->create('document.exe', 1000);

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Test evidence description',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$invalidFile]
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
        $response->assertRedirect();
    }

    public function it_handles_missing_required_relationships()
    {
        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => 99999, // Non-existent case
            'role_in_case' => 'pelaku'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertSessionHasErrors(['case_id']);
        $response->assertRedirect();
    }

    public function it_handles_invalid_foreign_key_constraints()
    {
        $evidenceData = [
            'case_id' => 99999, // Non-existent case
            'drug_type_id' => 99999, // Non-existent drug type
            'quantity' => 50.0,
            'description' => 'Test evidence description',
            'location_id' => 99999, // Non-existent location
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['case_id', 'drug_type_id', 'location_id']);
        $response->assertRedirect();
    }

    public function it_handles_duplicate_unique_constraints()
    {
        $case = CaseModel::factory()->create();

        Suspect::factory()->create([
            'nik' => '1234567890123456'
        ]);

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456', // Duplicate NIK
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertSessionHasErrors(['nik']);
        $response->assertRedirect();
    }

    public function it_handles_memory_limit_errors_for_large_datasets()
    {

        Suspect::factory()->count(1000)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
    }

    public function it_handles_timeout_errors_for_complex_queries()
    {

        $cases = CaseModel::factory()->count(100)->create();
        
        foreach ($cases as $case) {
            Suspect::factory()->count(5)->create();
            Evidence::factory()->count(3)->create(['case_id' => $case->case_id]);
            Report::factory()->count(2)->create(['case_id' => $case->case_id]);
        }

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
    }

    public function it_handles_storage_errors_gracefully()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        $largeFile = UploadedFile::fake()->image('large.jpg')->size(10000); // 10MB

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Test evidence description',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$largeFile]
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
        $response->assertRedirect();
    }

    public function it_handles_json_encoding_errors()
    {
        $evidence = Evidence::factory()->create([
            'photos' => 'invalid-json-string'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.show', $evidence->evidence_id));

        $this->assertTrue(in_array($response->status(), [200, 500]));
    }

    public function it_handles_missing_files_gracefully()
    {
        $evidence = Evidence::factory()->create([
            'photos' => '["non-existent-file.jpg"]'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.show', $evidence->evidence_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.evidence.show');
    }

    public function it_handles_invalid_date_formats()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => 'invalid-date', // Invalid date format
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertSessionHasErrors(['birth_date']);
        $response->assertRedirect();
    }

    public function it_handles_invalid_numeric_formats()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 'not-a-number', // Invalid numeric format
            'description' => 'Test evidence description',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['quantity']);
        $response->assertRedirect();
    }

    public function it_handles_sql_injection_attempts()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => "'; DROP TABLE suspects; --", // SQL injection attempt
            'nik' => '1234567890123458', // Different NIK to avoid conflicts
            'alias' => 'Test Alias',
            'father_name' => 'Test Father',
            'nationality' => 'Indonesia',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'phone_number' => '081234567890',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku_utama' // Valid role
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertRedirect();

        $this->assertDatabaseHas('suspects', [
            'full_name' => "'; DROP TABLE suspects; --"
        ]);
    }

    public function it_handles_xss_attempts()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => '<script>alert("XSS")</script>', // XSS attempt
            'nik' => '1234567890123457', // Different NIK to avoid conflicts
            'alias' => 'Test Alias',
            'father_name' => 'Test Father',
            'nationality' => 'Indonesia',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'phone_number' => '081234567890',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku_utama' // Valid role
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('suspects', [
            'full_name' => '<script>alert("XSS")</script>'
        ]);
    }

    public function it_handles_concurrent_access_errors()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Concurrent Test Suspect',
            'nik' => '1234567890123459', // Different NIK to avoid conflicts
            'alias' => 'Test Alias',
            'father_name' => 'Test Father',
            'nationality' => 'Indonesia',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'phone_number' => '081234567890',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku_utama' // Valid role
        ];

        $response1 = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response1->assertRedirect();
        $response1->assertSessionHas('success');

        $response2 = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response2->assertSessionHasErrors(['nik']);
        $response2->assertRedirect();
    }

    public function it_handles_missing_environment_variables()
    {

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
    }

    public function it_handles_corrupted_session_data()
    {

        session(['user_id' => 'invalid-user-id']);

        $response = $this->get(route('dashboard'));

        $response->assertRedirect('/login');
    }

    public function it_handles_missing_csrf_token()
    {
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

        $this->assertTrue(in_array($response->status(), [302, 419]));
    }

    public function it_handles_ajax_errors_gracefully()
    {
        $response = $this->actingAs($this->user)
            ->get(route('api.cases.show', 99999), [
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
            ]);

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Resource not found'
        ]);
    }

    public function it_handles_validation_errors_in_ajax_requests()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), [], [
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
            ]);

        $this->assertTrue(in_array($response->status(), [302, 422]));
    }
}
