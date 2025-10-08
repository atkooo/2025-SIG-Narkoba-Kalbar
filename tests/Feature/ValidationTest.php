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

class ValidationTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        Storage::fake('public');
    }

    /** @test */
    public function it_validates_suspect_creation_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), []);

        $response->assertSessionHasErrors([
            'full_name',
            'nik',
            'age',
            'gender',
            'birth_place',
            'birth_date',
            'address',
            'occupation',
            'case_id',
            'role_in_case'
        ]);
    }

    /** @test */
    public function it_validates_suspect_nik_length()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '123456789012345', // 15 digits instead of 16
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
    }

    /** @test */
    public function it_validates_suspect_nik_format()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '123456789012345a', // Contains letter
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
    }

    /** @test */
    public function it_validates_suspect_age_range()
    {
        $case = CaseModel::factory()->create();

        $suspectData = [
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'age' => 150, // Invalid age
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

        $response->assertSessionHasErrors(['age']);
    }

    /** @test */
    public function it_validates_case_creation_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), []);

        $response->assertSessionHasErrors([
            'incident_date',
            'incident_time',
            'description',
            'source',
            'status',
            'location_type'
        ]);
    }

    /** @test */
    public function it_validates_case_location_type()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case description',
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'invalid_type' // Invalid location type
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertSessionHasErrors(['location_type']);
    }

    /** @test */
    public function it_validates_case_new_location_fields()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case description',
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'new',
            'new_location_name' => '', // Empty name
            'new_address' => 'Jl. Test',
            'new_district' => 'Test District',
            'new_regency' => 'Test Regency',
            'new_province' => 'Kalimantan Barat',
            'new_latitude' => -0.0263,
            'new_longitude' => 109.3425
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertSessionHasErrors(['new_location_name']);
    }

    /** @test */
    public function it_validates_case_coordinates_range()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case description',
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'new',
            'new_location_name' => 'Test Location',
            'new_address' => 'Jl. Test',
            'new_district' => 'Test District',
            'new_regency' => 'Test Regency',
            'new_province' => 'Kalimantan Barat',
            'new_latitude' => 95.0, // Invalid latitude
            'new_longitude' => 185.0 // Invalid longitude
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertSessionHasErrors(['new_latitude', 'new_longitude']);
    }

    /** @test */
    public function it_validates_evidence_creation_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), []);

        $response->assertSessionHasErrors([
            'case_id',
            'drug_type_id',
            'quantity',
            'description',
            'location_id',
            'collected_at',
            'status'
        ]);
    }

    /** @test */
    public function it_validates_evidence_quantity_numeric()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 'not-a-number', // Invalid quantity
            'description' => 'Test evidence description',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['quantity']);
    }

    /** @test */
    public function it_validates_evidence_quantity_positive()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => -10, // Negative quantity
            'description' => 'Test evidence description',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['quantity']);
    }

    /** @test */
    public function it_validates_evidence_photo_file_types()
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
    }

    /** @test */
    public function it_validates_evidence_photo_file_size()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();
        $largeFile = UploadedFile::fake()->image('large.jpg')->size(3000); // 3MB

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
    }

    /** @test */
    public function it_validates_report_creation_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), []);

        $response->assertSessionHasErrors([
            'case_id',
            'report_type',
            'report_content'
        ]);
    }

    /** @test */
    public function it_validates_report_content_minimum_length()
    {
        $case = CaseModel::factory()->create();

        $reportData = [
            'case_id' => $case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'Short' // Less than 50 characters
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertSessionHasErrors(['report_content']);
    }

    /** @test */
    public function it_validates_report_attachment_file_types()
    {
        $case = CaseModel::factory()->create();
        $invalidFile = UploadedFile::fake()->create('document.exe', 1000);

        $reportData = [
            'case_id' => $case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'This is a detailed report content that meets the minimum requirement of 50 characters for testing purposes.',
            'attachment' => $invalidFile
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertSessionHasErrors(['attachment']);
    }

    /** @test */
    public function it_validates_location_creation_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), []);

        $response->assertSessionHasErrors([
            'location_name',
            'address',
            'district',
            'regency',
            'province'
        ]);
    }

    /** @test */
    public function it_validates_location_coordinates_range()
    {
        $locationData = [
            'location_name' => 'Test Location',
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => 95.0, // Invalid latitude
            'longitude' => 185.0 // Invalid longitude
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), $locationData);

        $response->assertSessionHasErrors(['latitude', 'longitude']);
    }

    /** @test */
    public function it_validates_public_report_creation_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), []);

        $response->assertSessionHasErrors([
            'title',
            'report_content',
            'incident_datetime',
            'latitude',
            'longitude',
            'detailed_address',
            'reporter_name',
            'reporter_phone',
            'reporter_email',
            'reporter_address',
            'reporter_relation'
        ]);
    }

    /** @test */
    public function it_validates_public_report_title_minimum_length()
    {
        $reportData = [
            'title' => 'Short', // Less than 5 characters
            'report_content' => 'This is a detailed public report content that meets the minimum requirement of 10 characters for testing purposes.',
            'incident_datetime' => '2025-01-15 14:30:00',
            'latitude' => -0.0263,
            'longitude' => 109.3425,
            'detailed_address' => 'Jl. Test Public Report No. 123, Pontianak',
            'is_confidential' => false,
            'is_anonymous' => false,
            'reporter_name' => 'Test Reporter',
            'reporter_phone' => '081234567890',
            'reporter_email' => 'reporter@example.com',
            'reporter_address' => 'Jl. Reporter Address No. 456',
            'reporter_relation' => 'witness'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertSessionHasErrors(['title']);
    }

    /** @test */
    public function it_validates_public_report_content_minimum_length()
    {
        $reportData = [
            'title' => 'Test Public Report',
            'report_content' => 'Short', // Less than 10 characters
            'incident_datetime' => '2025-01-15 14:30:00',
            'latitude' => -0.0263,
            'longitude' => 109.3425,
            'detailed_address' => 'Jl. Test Public Report No. 123, Pontianak',
            'is_confidential' => false,
            'is_anonymous' => false,
            'reporter_name' => 'Test Reporter',
            'reporter_phone' => '081234567890',
            'reporter_email' => 'reporter@example.com',
            'reporter_address' => 'Jl. Reporter Address No. 456',
            'reporter_relation' => 'witness'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertSessionHasErrors(['report_content']);
    }

    /** @test */
    public function it_validates_public_report_coordinates_within_kalbar_bounds()
    {
        $reportData = [
            'title' => 'Test Public Report',
            'report_content' => 'This is a detailed public report content that meets the minimum requirement of 10 characters for testing purposes.',
            'incident_datetime' => '2025-01-15 14:30:00',
            'latitude' => 10.0, // Outside Kalbar bounds
            'longitude' => 120.0, // Outside Kalbar bounds
            'detailed_address' => 'Jl. Test Public Report No. 123, Jakarta',
            'is_confidential' => false,
            'is_anonymous' => false,
            'reporter_name' => 'Test Reporter',
            'reporter_phone' => '081234567890',
            'reporter_email' => 'reporter@example.com',
            'reporter_address' => 'Jl. Reporter Address No. 456',
            'reporter_relation' => 'witness'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertSessionHasErrors(['latitude']);
    }

    /** @test */
    public function it_validates_profile_update_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), []);

        $response->assertSessionHasErrors([
            'full_name',
            'email',
            'phone_number'
        ]);
    }

    /** @test */
    public function it_validates_profile_email_format()
    {
        $updateData = [
            'full_name' => 'Test User',
            'email' => 'invalid-email', // Invalid email format
            'phone_number' => '081234567890'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function it_validates_profile_image_file_types()
    {
        $invalidFile = UploadedFile::fake()->create('document.pdf', 1000);

        $updateData = [
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'profile_image' => $invalidFile
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update'), $updateData);

        $response->assertSessionHasErrors(['profile_image']);
    }

    /** @test */
    public function it_validates_password_update_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), []);

        $response->assertSessionHasErrors([
            'current_password',
            'password',
            'password_confirmation'
        ]);
    }

    /** @test */
    public function it_validates_password_confirmation()
    {
        $passwordData = [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword' // Different confirmation
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function it_validates_password_minimum_length()
    {
        $passwordData = [
            'current_password' => 'password',
            'password' => 'short', // Less than 8 characters
            'password_confirmation' => 'short'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('profile.update-password'), $passwordData);

        $response->assertSessionHasErrors(['password']);
    }
}
