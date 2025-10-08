<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Suspect;
use App\Models\Location;
use App\Models\Evidence;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiTest extends TestCase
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
    }

    /** @test */
    public function it_can_get_cases_api_data()
    {
        CaseModel::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.cases.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'case_id',
                    'case_number',
                    'description',
                    'status',
                    'created_at'
                ]
            ]
        ]);
    }

    /** @test */
    public function it_can_get_suspects_api_data()
    {
        Suspect::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.suspects.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'suspect_id',
                    'full_name',
                    'nik',
                    'age',
                    'gender',
                    'created_at'
                ]
            ]
        ]);
    }

    /** @test */
    public function it_can_get_evidence_api_data()
    {
        Evidence::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.evidence.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'evidence_id',
                    'quantity',
                    'description',
                    'status',
                    'created_at'
                ]
            ]
        ]);
    }

    /** @test */
    public function it_can_get_reports_api_data()
    {
        Report::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.reports.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'report_id',
                    'title',
                    'report_type',
                    'status',
                    'created_at'
                ]
            ]
        ]);
    }

    /** @test */
    public function it_can_get_locations_api_data()
    {
        Location::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.locations.index'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => [
                    'location_id',
                    'location_name',
                    'address',
                    'district',
                    'regency',
                    'province',
                    'latitude',
                    'longitude',
                    'created_at'
                ]
            ]
        ]);
    }

    /** @test */
    public function it_can_get_case_details_api()
    {
        $case = CaseModel::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.cases.show', $case->case_id));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'case_id',
                'case_number',
                'description',
                'status',
                'incident_date',
                'created_at'
            ]
        ]);
    }

    /** @test */
    public function it_can_get_suspect_details_api()
    {
        $suspect = Suspect::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.suspects.show', $suspect->suspect_id));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'suspect_id',
                'full_name',
                'nik',
                'alias',
                'age',
                'gender',
                'birth_place',
                'date_of_birth',
                'address',
                'occupation',
                'phone_number',
                'created_at'
            ]
        ]);
    }

    /** @test */
    public function it_can_get_evidence_details_api()
    {
        $evidence = Evidence::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.evidence.show', $evidence->evidence_id));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'evidence_id',
                'quantity',
                'description',
                'status',
                'collected_at',
                'notes',
                'created_at'
            ]
        ]);
    }

    /** @test */
    public function it_can_get_report_details_api()
    {
        $report = Report::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.reports.show', $report->report_id));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'report_id',
                'title',
                'report_type',
                'report_content',
                'status',
                'is_confidential',
                'is_anonymous',
                'created_at'
            ]
        ]);
    }

    /** @test */
    public function it_can_get_location_details_api()
    {
        $location = Location::factory()->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.locations.show', $location->location_id));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'location_id',
                'location_name',
                'address',
                'district',
                'regency',
                'province',
                'latitude',
                'longitude',
                'created_at'
            ]
        ]);
    }

    /** @test */
    public function it_can_filter_cases_by_status_api()
    {
        CaseModel::factory()->create(['status' => 'investigasi']);
        CaseModel::factory()->create(['status' => 'ditutup']);

        $response = $this->actingAs($this->user)
            ->get(route('api.cases.index', ['status' => 'investigasi']));

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertCount(1, $responseData['data']);
        $this->assertEquals('investigasi', $responseData['data'][0]['status']);
    }

    /** @test */
    public function it_can_search_suspects_api()
    {
        Suspect::factory()->create(['full_name' => 'John Doe']);
        Suspect::factory()->create(['full_name' => 'Jane Smith']);

        $response = $this->actingAs($this->user)
            ->get(route('api.suspects.index', ['search' => 'John']));

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertCount(1, $responseData['data']);
        $this->assertEquals('John Doe', $responseData['data'][0]['full_name']);
    }

    /** @test */
    public function it_can_paginate_api_results()
    {
        Suspect::factory()->count(25)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.suspects.index', ['per_page' => 10]));

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertCount(10, $responseData['data']);
        $this->assertArrayHasKey('pagination', $responseData);
    }

    /** @test */
    public function it_returns_404_for_nonexistent_resources()
    {
        $response = $this->actingAs($this->user)
            ->get(route('api.cases.show', 99999));

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Resource not found'
        ]);
    }

    /** @test */
    public function it_requires_authentication_for_api_endpoints()
    {
        $response = $this->get(route('api.cases.index'));
        $response->assertStatus(302); // Redirect to login

        $response = $this->get(route('api.suspects.index'));
        $response->assertStatus(302); // Redirect to login

        $response = $this->get(route('api.evidence.index'));
        $response->assertStatus(302); // Redirect to login

        $response = $this->get(route('api.reports.index'));
        $response->assertStatus(302); // Redirect to login

        $response = $this->get(route('api.locations.index'));
        $response->assertStatus(302); // Redirect to login
    }

    /** @test */
    public function it_returns_json_response_for_api_endpoints()
    {
        $response = $this->actingAs($this->user)
            ->get(route('api.cases.index'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/json');
    }

    /** @test */
    public function it_handles_api_errors_gracefully()
    {
        // This test would require mocking database errors
        // For now, we'll test that 404 errors are handled properly
        $response = $this->actingAs($this->user)
            ->get(route('api.cases.show', 99999));

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false
        ]);
    }

    /** @test */
    public function it_can_get_statistics_api_data()
    {
        // Get current counts before creating test data
        $initialCases = CaseModel::count();
        $initialSuspects = Suspect::count();
        $initialEvidence = Evidence::count();
        $initialReports = Report::count();
        $initialLocations = Location::count();

        CaseModel::factory()->count(5)->create();
        Suspect::factory()->count(8)->create();
        Evidence::factory()->count(12)->create();
        Report::factory()->count(7)->create();
        Location::factory()->count(15)->create();

        $response = $this->actingAs($this->user)
            ->get(route('api.statistics'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'total_cases',
                'total_suspects',
                'total_evidence',
                'total_reports',
                'total_locations',
                'case_status_distribution',
                'evidence_status_distribution',
                'report_status_distribution'
            ]
        ]);

        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        
        // Verify that counts increased by the expected amounts
        $this->assertGreaterThanOrEqual($initialCases + 5, $responseData['data']['total_cases']);
        $this->assertGreaterThanOrEqual($initialSuspects + 8, $responseData['data']['total_suspects']);
        $this->assertGreaterThanOrEqual($initialEvidence + 12, $responseData['data']['total_evidence']);
        $this->assertGreaterThanOrEqual($initialReports + 7, $responseData['data']['total_reports']);
        $this->assertGreaterThanOrEqual($initialLocations + 15, $responseData['data']['total_locations']);
        
        // Verify that all counts are positive
        $this->assertGreaterThan(0, $responseData['data']['total_cases']);
        $this->assertGreaterThan(0, $responseData['data']['total_suspects']);
        $this->assertGreaterThan(0, $responseData['data']['total_evidence']);
        $this->assertGreaterThan(0, $responseData['data']['total_reports']);
        $this->assertGreaterThan(0, $responseData['data']['total_locations']);
    }
}
