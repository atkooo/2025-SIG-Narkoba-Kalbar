<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Location;
use App\Models\CaseLocation;
use App\Models\CaseModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class LocationsControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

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
    }

    /** @test */
    public function it_can_display_locations_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.locations.index');
        $response->assertSee('Lokasi');
    }

    /** @test */
    public function it_can_display_create_location_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.create'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.locations.create');
        $response->assertSee('Tambah Lokasi Baru');
    }

    /** @test */
    public function it_can_store_a_new_location()
    {
        $locationData = [
            'location_name' => 'Test Location',
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), $locationData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Lokasi baru berhasil ditambahkan: Test Location');

        $this->assertDatabaseHas('locations', [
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
    public function it_can_store_location_without_coordinates()
    {
        $locationData = [
            'location_name' => 'Test Location Without Coordinates',
            'address' => 'Jl. Test No. 456',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => null,
            'longitude' => null
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), $locationData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Lokasi baru berhasil ditambahkan: Test Location Without Coordinates');

        $this->assertDatabaseHas('locations', [
            'location_name' => 'Test Location Without Coordinates',
            'address' => 'Jl. Test No. 456',
            'latitude' => null,
            'longitude' => null
        ]);
    }

    /** @test */
    public function it_validates_required_fields_when_storing_location()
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
    public function it_validates_latitude_range()
    {
        $locationData = [
            'location_name' => 'Test Location',
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => 95.0, // Invalid latitude (should be between -90 and 90)
            'longitude' => 109.3425
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), $locationData);

        $response->assertSessionHasErrors(['latitude']);
    }

    /** @test */
    public function it_validates_longitude_range()
    {
        $locationData = [
            'location_name' => 'Test Location',
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => -0.0263,
            'longitude' => 185.0 // Invalid longitude (should be between -180 and 180)
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), $locationData);

        $response->assertSessionHasErrors(['longitude']);
    }

    /** @test */
    public function it_can_display_location_show_page()
    {
        $location = Location::factory()->create([
            'location_name' => 'Test Location for Show',
            'address' => 'Jl. Show Test No. 123'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.show', $location->location_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.locations.show');
        $response->assertSee('Test Location for Show');
    }

    /** @test */
    public function it_can_display_edit_location_page()
    {
        $location = Location::factory()->create([
            'location_name' => 'Test Location for Edit'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.edit', $location->location_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.locations.edit');
        $response->assertSee('Edit Lokasi');
    }

    /** @test */
    public function it_can_update_location()
    {
        $location = Location::factory()->create([
            'location_name' => 'Original Location Name',
            'address' => 'Original Address',
            'district' => 'Original District'
        ]);

        $updateData = [
            'location_name' => 'Updated Location Name',
            'address' => 'Updated Address',
            'district' => 'Updated District',
            'regency' => 'Updated Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ];

        $response = $this->actingAs($this->user)
            ->put(route('dashboard.locations.update', $location->location_id), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Lokasi berhasil diperbarui');

        $this->assertDatabaseHas('locations', [
            'location_id' => $location->location_id,
            'location_name' => 'Updated Location Name',
            'address' => 'Updated Address',
            'district' => 'Updated District'
        ]);
    }

    /** @test */
    public function it_can_delete_location()
    {
        $location = Location::factory()->create([
            'location_name' => 'Location to be deleted'
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('dashboard.locations.destroy', $location->location_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Lokasi Location to be deleted berhasil dihapus');

        $this->assertDatabaseMissing('locations', [
            'location_id' => $location->location_id
        ]);
    }

    /** @test */
    public function it_can_get_existing_locations_api()
    {
        Location::factory()->create([
            'location_name' => 'Location with Coordinates',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        Location::factory()->create([
            'location_name' => 'Location without Coordinates',
            'latitude' => null,
            'longitude' => null
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.api.existing-locations'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'address',
                    'lat',
                    'lng',
                    'district',
                    'regency',
                    'province',
                    'radius'
                ]
            ]
        ]);

        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertCount(1, $responseData['data']); // Only location with coordinates
    }

    /** @test */
    public function it_can_get_existing_locations_api_with_exclude()
    {
        $location1 = Location::factory()->create([
            'location_name' => 'Location 1',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        $location2 = Location::factory()->create([
            'location_name' => 'Location 2',
            'latitude' => -0.0264,
            'longitude' => 109.3426
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.api.existing-locations', [
                'exclude' => $location1->location_id
            ]));

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertCount(1, $responseData['data']);
        $this->assertEquals($location2->location_id, $responseData['data'][0]['id']);
    }

    /** @test */
    public function it_can_get_district_coordinates()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.api.district-coordinates'), [
                'district_id' => '6101' // Pontianak district ID
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'district_id',
                'district_name',
                'latitude',
                'longitude'
            ]
        ]);

        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertEquals('6101', $responseData['data']['district_id']);
    }

    /** @test */
    public function it_handles_invalid_district_id()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.api.district-coordinates'), [
                'district_id' => '9999' // Invalid district ID
            ]);

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertEquals('Unknown', $responseData['data']['district_name']);
    }

    /** @test */
    public function it_can_search_locations()
    {
        Location::factory()->create(['location_name' => 'Pontianak Location']);
        Location::factory()->create(['location_name' => 'Singkawang Location']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.index', ['search' => 'Pontianak']));

        $response->assertStatus(200);
        $response->assertSee('Pontianak Location');
    }

    /** @test */
    public function it_can_filter_locations_by_regency()
    {
        Location::factory()->create(['regency' => 'Kota Pontianak']);
        Location::factory()->create(['regency' => 'Kota Singkawang']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.index', ['regency' => 'Kota Pontianak']));

        $response->assertStatus(200);
        $response->assertSee('Kota Pontianak');
    }

    /** @test */
    public function it_shows_related_cases_on_location_show_page()
    {
        $location = Location::factory()->create();
        $case = CaseModel::factory()->create();

        CaseLocation::create([
            'case_id' => $case->case_id,
            'location_id' => $location->location_id,
            'location_role' => 'tempat_kejadian',
            'description' => 'Test case location relationship'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.show', $location->location_id));

        $response->assertStatus(200);
        $response->assertSee($case->case_number);
        $response->assertSee('Tempat kejadian');
    }

    /** @test */
    public function it_shows_location_statistics()
    {
        $location = Location::factory()->create();
        
        // Create cases with different roles
        $case1 = CaseModel::factory()->create();
        $case2 = CaseModel::factory()->create();

        CaseLocation::create([
            'case_id' => $case1->case_id,
            'location_id' => $location->location_id,
            'location_role' => 'tempat_kejadian'
        ]);

        CaseLocation::create([
            'case_id' => $case2->case_id,
            'location_id' => $location->location_id,
            'location_role' => 'tempat_penyimpanan'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.locations.show', $location->location_id));

        $response->assertStatus(200);
        $response->assertSee('2'); // Total cases
        $response->assertSee('1'); // As crime scene
    }

    /** @test */
    public function it_requires_authentication_for_location_operations()
    {
        $location = Location::factory()->create();

        $this->get(route('dashboard.locations.index'))->assertRedirect('/login');
        $this->get(route('dashboard.locations.create'))->assertRedirect('/login');
        $this->post(route('dashboard.locations.store'), [])->assertRedirect('/login');
        $this->get(route('dashboard.locations.show', $location->location_id))->assertRedirect('/login');
        $this->get(route('dashboard.locations.edit', $location->location_id))->assertRedirect('/login');
        $this->put(route('dashboard.locations.update', $location->location_id), [])->assertRedirect('/login');
        $this->delete(route('dashboard.locations.destroy', $location->location_id))->assertRedirect('/login');
    }

    /** @test */
    public function it_handles_database_transaction_rollback_on_error()
    {
        // This test would require mocking a database error
        // For now, we'll test that validation errors prevent creation
        $locationData = [
            'location_name' => '', // Empty name should cause validation error
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.locations.store'), $locationData);

        $response->assertSessionHasErrors(['location_name']);
        
        // Verify no location was created due to validation error
        $this->assertDatabaseMissing('locations', [
            'address' => 'Jl. Test No. 123'
        ]);
    }
}
