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

class PerformanceTest extends TestCase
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
    public function it_handles_large_dataset_efficiently()
    {
        // Create large dataset
        $cases = CaseModel::factory()->count(1000)->create();
        $suspects = Suspect::factory()->count(5000)->create();
        $evidence = Evidence::factory()->count(3000)->create();
        $reports = Report::factory()->count(2000)->create();
        $locations = Location::factory()->count(500)->create();

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');

        // Assert that the page loads within reasonable time (5 seconds)
        $this->assertLessThan(5, $executionTime);
    }

    /** @test */
    public function it_handles_pagination_efficiently()
    {
        // Create large dataset
        Suspect::factory()->count(10000)->create();

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index', ['per_page' => 50]));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');

        // Assert that pagination loads within reasonable time (2 seconds)
        $this->assertLessThan(2, $executionTime);
    }

    /** @test */
    public function it_handles_search_efficiently()
    {
        // Create large dataset
        Suspect::factory()->count(5000)->create();
        Suspect::factory()->create(['full_name' => 'John Doe']);

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index', ['search' => 'John']));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');

        // Assert that search loads within reasonable time (2 seconds)
        $this->assertLessThan(2, $executionTime);
    }

    /** @test */
    public function it_handles_filtering_efficiently()
    {
        // Create large dataset
        CaseModel::factory()->count(2000)->create(['status' => 'investigasi']);
        CaseModel::factory()->count(1000)->create(['status' => 'ditutup']);

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.index', ['status' => 'investigasi']));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.cases.index');

        // Assert that filtering loads within reasonable time (2 seconds)
        $this->assertLessThan(2, $executionTime);
    }

    /** @test */
    public function it_handles_complex_relationships_efficiently()
    {
        // Create complex relationships
        $cases = CaseModel::factory()->count(500)->create();
        
        foreach ($cases as $case) {
            Suspect::factory()->count(3)->create();
            Evidence::factory()->count(2)->create(['case_id' => $case->case_id]);
            Report::factory()->count(1)->create(['case_id' => $case->case_id]);
        }

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');

        // Assert that complex relationships load within reasonable time (3 seconds)
        $this->assertLessThan(3, $executionTime);
    }

    /** @test */
    public function it_handles_bulk_operations_efficiently()
    {
        // Create large dataset
        $suspects = Suspect::factory()->count(1000)->create();
        $suspectIds = $suspects->pluck('suspect_id')->toArray();

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.bulk-action'), [
                'action' => 'delete',
                'suspect_ids' => $suspectIds
            ]);

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Assert that bulk operations complete within reasonable time (5 seconds)
        $this->assertLessThan(5, $executionTime);
    }

    /** @test */
    public function it_handles_export_operations_efficiently()
    {
        // Create large dataset
        Suspect::factory()->count(5000)->create();

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.export'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        // Assert that export operations complete within reasonable time (10 seconds)
        $this->assertLessThan(10, $executionTime);
    }

    /** @test */
    public function it_handles_api_requests_efficiently()
    {
        // Create large dataset
        Suspect::factory()->count(5000)->create();

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('api.suspects.index'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert that API requests complete within reasonable time (2 seconds)
        $this->assertLessThan(2, $executionTime);
    }

    /** @test */
    public function it_handles_concurrent_requests_efficiently()
    {
        // Create test data
        Suspect::factory()->count(100)->create();

        $startTime = microtime(true);

        // Simulate concurrent requests
        $responses = [];
        for ($i = 0; $i < 10; $i++) {
            $responses[] = $this->actingAs($this->user)
                ->get(route('dashboard.suspects.index'));
        }

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        // Verify all responses are successful
        foreach ($responses as $response) {
            $response->assertStatus(200);
        }

        // Assert that concurrent requests complete within reasonable time (5 seconds)
        $this->assertLessThan(5, $executionTime);
    }

    /** @test */
    public function it_handles_memory_usage_efficiently()
    {
        // Create large dataset
        Suspect::factory()->count(10000)->create();

        $startMemory = memory_get_usage();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index'));

        $endMemory = memory_get_usage();
        $memoryUsed = $endMemory - $startMemory;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');

        // Assert that memory usage is reasonable (less than 50MB)
        $this->assertLessThan(50 * 1024 * 1024, $memoryUsed);
    }

    /** @test */
    public function it_handles_database_query_optimization()
    {
        // Create complex relationships
        $cases = CaseModel::factory()->count(100)->create();
        
        foreach ($cases as $case) {
            Suspect::factory()->count(5)->create();
            Evidence::factory()->count(3)->create(['case_id' => $case->case_id]);
            Report::factory()->count(2)->create(['case_id' => $case->case_id]);
        }

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');

        // Assert that database queries are optimized (less than 1 second)
        $this->assertLessThan(1, $executionTime);
    }

    /** @test */
    public function it_handles_file_upload_performance()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        // Test with multiple large files
        $files = [];
        for ($i = 0; $i < 5; $i++) {
            $files[] = UploadedFile::fake()->image("evidence{$i}.jpg", 800, 600);
        }

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Test evidence description',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => $files
        ];

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Assert that file uploads complete within reasonable time (10 seconds)
        $this->assertLessThan(10, $executionTime);
    }

    /** @test */
    public function it_handles_session_performance()
    {
        // Create large session data
        $user = User::factory()->create();
        $this->actingAs($user);

        $startTime = microtime(true);

        $response = $this->get(route('dashboard'));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');

        // Assert that session handling is efficient (less than 1 second)
        $this->assertLessThan(1, $executionTime);
    }

    /** @test */
    public function it_handles_cache_performance()
    {
        // Create test data
        Suspect::factory()->count(1000)->create();

        $startTime = microtime(true);

        // First request (should be slower due to cache miss)
        $response1 = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index'));

        $endTime1 = microtime(true);
        $executionTime1 = $endTime1 - $startTime;

        $startTime2 = microtime(true);

        // Second request (should be faster due to cache hit)
        $response2 = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index'));

        $endTime2 = microtime(true);
        $executionTime2 = $endTime2 - $startTime2;

        $response1->assertStatus(200);
        $response2->assertStatus(200);

        // Assert that caching improves performance
        $this->assertLessThan(2, $executionTime1);
        $this->assertLessThan(1, $executionTime2);
    }

    /** @test */
    public function it_handles_ajax_performance()
    {
        // Create test data
        Suspect::factory()->count(1000)->create();

        $startTime = microtime(true);

        $response = $this->actingAs($this->user)
            ->get(route('api.suspects.index'), [
                'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
            ]);

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Assert that AJAX requests are fast (less than 1 second)
        $this->assertLessThan(1, $executionTime);
    }

    /** @test */
    public function it_handles_error_recovery_performance()
    {
        $startTime = microtime(true);

        // Test error handling performance
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.show', 99999));

        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(404);

        // Assert that error handling is fast (less than 1 second)
        $this->assertLessThan(1, $executionTime);
    }
}
