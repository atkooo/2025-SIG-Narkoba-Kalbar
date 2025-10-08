<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Location;
use App\Models\CaseLocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class CasesControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $location;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Disable CSRF middleware for testing
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create test location
        $this->location = Location::factory()->create([
            'location_name' => 'Test Location',
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);
    }

    /** @test */
    public function it_can_display_cases_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.cases.index');
        $response->assertSee('Kasus');
    }

    /** @test */
    public function it_can_display_create_case_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.create'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.cases.create');
        $response->assertSee('Tambah Kasus Baru');
    }

    /** @test */
    public function it_can_store_a_new_case_with_existing_location()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case description',
            'reported_by' => $this->user->user_id,
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'existing',
            'location_id' => $this->location->location_id
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cases', [
            'description' => 'Test case description',
            'status' => 'dilaporkan',
            'location_id' => $this->location->location_id
        ]);
    }

    /** @test */
    public function it_can_store_a_new_case_with_new_location()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case with new location',
            'reported_by' => $this->user->user_id,
            'source' => 'internal',
            'status' => 'investigasi',
            'location_type' => 'new',
            'new_location_name' => 'New Test Location',
            'new_address' => 'Jl. New Location No. 456',
            'new_district' => 'New District',
            'new_regency' => 'New Regency',
            'new_province' => 'Kalimantan Barat',
            'new_latitude' => -0.0263,
            'new_longitude' => 109.3425
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cases', [
            'description' => 'Test case with new location',
            'status' => 'investigasi'
        ]);

        $this->assertDatabaseHas('locations', [
            'location_name' => 'New Test Location',
            'address' => 'Jl. New Location No. 456'
        ]);
    }

    /** @test */
    public function it_can_store_case_with_additional_locations()
    {
        $additionalLocation = Location::factory()->create([
            'location_name' => 'Additional Location'
        ]);

        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case with additional locations',
            'reported_by' => $this->user->user_id,
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'existing',
            'location_id' => $this->location->location_id,
            'locations' => [
                [
                    'location_id' => $additionalLocation->location_id,
                    'location_role' => 'tempat_penyimpanan',
                    'description' => 'Additional location description'
                ]
            ]
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('case_locations', [
            'location_id' => $additionalLocation->location_id,
            'location_role' => 'tempat_penyimpanan'
        ]);
    }

    /** @test */
    public function it_validates_required_fields_when_storing_case()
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
    public function it_validates_location_id_when_using_existing_location()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case',
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'existing',
            'location_id' => 99999 // Non-existent location
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertSessionHasErrors(['location_id']);
    }

    /** @test */
    public function it_validates_new_location_fields_when_creating_new_location()
    {
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case',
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
    public function it_can_display_case_show_page()
    {
        $case = CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'description' => 'Test case for show page',
            'location_id' => $this->location->location_id
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.show', $case->case_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.cases.show');
        $response->assertSee('KAS-2025-001');
    }

    /** @test */
    public function it_can_get_case_map_data()
    {
        $case = CaseModel::factory()->create([
            'location_id' => $this->location->location_id
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.map-data', $case->case_id));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'case',
                'locations'
            ]
        ]);
    }

    /** @test */
    public function it_can_delete_case()
    {
        $case = CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'description' => 'Test case for deletion'
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('dashboard.cases.destroy', $case->case_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Kasus KAS-2025-001 berhasil dihapus');

        $this->assertDatabaseMissing('cases', [
            'case_id' => $case->case_id
        ]);
    }

    /** @test */
    public function it_can_export_cases()
    {
        CaseModel::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.export'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_filter_cases_by_status()
    {
        CaseModel::factory()->create(['status' => 'dilaporkan']);
        CaseModel::factory()->create(['status' => 'investigasi']);
        CaseModel::factory()->create(['status' => 'ditutup']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.index', ['status' => 'investigasi']));

        $response->assertStatus(200);
        $response->assertSee('investigasi');
    }

    /** @test */
    public function it_can_search_cases()
    {
        CaseModel::factory()->create(['case_number' => 'KAS-2025-001']);
        CaseModel::factory()->create(['case_number' => 'KAS-2025-002']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.index', ['search' => 'KAS-2025-001']));

        $response->assertStatus(200);
        $response->assertSee('KAS-2025-001');
    }

    /** @test */
    public function it_requires_authentication_for_case_operations()
    {
        $case = CaseModel::factory()->create();

        $this->get(route('dashboard.cases.index'))->assertRedirect('/login');
        $this->get(route('dashboard.cases.create'))->assertRedirect('/login');
        $this->post(route('dashboard.cases.store'), [])->assertRedirect('/login');
        $this->get(route('dashboard.cases.show', $case->case_id))->assertRedirect('/login');
        $this->delete(route('dashboard.cases.destroy', $case->case_id))->assertRedirect('/login');
    }

    /** @test */
    public function it_handles_database_transaction_rollback_on_error()
    {
        // Mock a database error by using invalid data that would cause a constraint violation
        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Test case',
            'reported_by' => 99999, // Non-existent user
            'source' => 'laporan',
            'status' => 'dilaporkan',
            'location_type' => 'existing',
            'location_id' => $this->location->location_id
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.cases.store'), $caseData);

        $response->assertSessionHasErrors();
        
        // Verify no case was created due to rollback
        $this->assertDatabaseMissing('cases', [
            'description' => 'Test case'
        ]);
    }
}
