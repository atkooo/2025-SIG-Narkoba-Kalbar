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
use App\Models\CaseSuspect;
use App\Models\CaseLocation;
use App\Models\EvidenceHistory;
use App\Models\ReportFollowup;
use App\Models\CaseStatusLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class IntegrationTest extends TestCase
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
    public function it_can_complete_full_case_workflow()
    {
        // 1. Create a case
        $case = CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'description' => 'Test case for full workflow',
            'status' => 'dilaporkan'
        ]);

        // 2. Add suspects to the case
        $suspect1 = Suspect::factory()->create([
            'full_name' => 'Suspect 1',
            'nik' => '1234567890123456'
        ]);

        $suspect2 = Suspect::factory()->create([
            'full_name' => 'Suspect 2',
            'nik' => '1234567890123457'
        ]);

        CaseSuspect::create([
            'case_id' => $case->case_id,
            'suspect_id' => $suspect1->suspect_id,
            'role_in_case' => 'pelaku_utama'
        ]);

        CaseSuspect::create([
            'case_id' => $case->case_id,
            'suspect_id' => $suspect2->suspect_id,
            'role_in_case' => 'saksi'
        ]);

        // 3. Add locations to the case
        $location1 = Location::factory()->create([
            'location_name' => 'Crime Scene',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        $location2 = Location::factory()->create([
            'location_name' => 'Storage Location',
            'latitude' => -0.0264,
            'longitude' => 109.3426
        ]);

        // Set primary location for the case
        $case->update(['location_id' => $location1->location_id]);

        CaseLocation::create([
            'case_id' => $case->case_id,
            'location_id' => $location1->location_id,
            'location_role' => 'tempat_kejadian'
        ]);

        CaseLocation::create([
            'case_id' => $case->case_id,
            'location_id' => $location2->location_id,
            'location_role' => 'tempat_penyimpanan'
        ]);

        // 4. Add evidence to the case
        $drugType = DrugType::factory()->create([
            'drug_name' => 'Ganja',
            'category' => 'Narkotika'
        ]);

        $evidence = Evidence::factory()->create([
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 100.5,
            'description' => 'Ganja kering',
            'location_id' => $location2->location_id,
            'status' => 'active'
        ]);

        // 5. Create reports for the case
        $report1 = Report::factory()->create([
            'case_id' => $case->case_id,
            'title' => 'Initial Investigation Report',
            'report_type' => 'laporan_internal',
            'report_content' => 'This is a detailed investigation report that meets the minimum requirement of 50 characters for testing purposes.',
            'status' => 'approved'
        ]);

        $report2 = Report::factory()->create([
            'case_id' => $case->case_id,
            'title' => 'Evidence Collection Report',
            'report_type' => 'laporan_internal',
            'report_content' => 'This is a detailed evidence collection report that meets the minimum requirement of 50 characters for testing purposes.',
            'status' => 'pending'
        ]);

        // 6. Update case status
        $case->update(['status' => 'investigasi']);

        CaseStatusLog::create([
            'case_id' => $case->case_id,
            'old_status' => 'dilaporkan',
            'new_status' => 'investigasi',
            'changed_by' => $this->user->user_id,
            'changed_at' => now(),
            'reason_for_change' => 'Case moved to investigation phase'
        ]);

        // 7. Update evidence status
        $evidence->update(['status' => 'disposed']);

        EvidenceHistory::create([
            'evidence_id' => $evidence->evidence_id,
            'action' => 'status_changed',
            'field_name' => 'status',
            'old_value' => 'active',
            'new_value' => 'disposed',
            'description' => 'Evidence moved to processing phase',
            'user_id' => $this->user->user_id
        ]);

        // 8. Add followup to report
        ReportFollowup::create([
            'report_id' => $report2->report_id,
            'additional_info' => 'Additional information provided by investigator',
            'attachment' => 'followup-document.pdf',
            'submitted_at' => now(),
            'submitted_by' => $this->user->user_id
        ]);

        // 9. Finalize case
        $case->update(['status' => 'ditutup']);

        CaseStatusLog::create([
            'case_id' => $case->case_id,
            'old_status' => 'investigasi',
            'new_status' => 'ditutup',
            'changed_by' => $this->user->user_id,
            'changed_at' => now(),
            'reason_for_change' => 'Case closed after successful investigation'
        ]);

        // Verify all relationships are working correctly
        $this->assertCount(2, $case->suspects);
        $this->assertCount(2, $case->additionalLocations);
        $this->assertCount(1, $case->evidence);
        $this->assertCount(2, $case->reports);
        $this->assertCount(2, $case->statusLogs);

        $this->assertCount(1, $suspect1->cases);
        $this->assertCount(1, $suspect2->cases);

        $this->assertCount(1, $location1->cases);
        // location2 is only associated through case_locations, not directly

        $this->assertCount(1, $evidence->histories);
        $this->assertCount(1, $report2->followups);

        // Verify data integrity
        $this->assertDatabaseHas('cases', [
            'case_id' => $case->case_id,
            'status' => 'ditutup'
        ]);

        $this->assertDatabaseHas('evidence', [
            'evidence_id' => $evidence->evidence_id,
            'status' => 'disposed'
        ]);

        $this->assertDatabaseHas('case_suspects', [
            'case_id' => $case->case_id,
            'suspect_id' => $suspect1->suspect_id,
            'role_in_case' => 'pelaku_utama'
        ]);

        $this->assertDatabaseHas('case_locations', [
            'case_id' => $case->case_id,
            'location_id' => $location1->location_id,
            'location_role' => 'tempat_kejadian'
        ]);
    }

    /** @test */
    public function it_can_handle_complex_data_relationships()
    {
        // Create complex relationships
        $cases = CaseModel::factory()->count(10)->create();
        $suspects = Suspect::factory()->count(20)->create();
        $locations = Location::factory()->count(10)->create(); // Match number of cases
        $drugTypes = DrugType::factory()->count(5)->create();

        // Create many-to-many relationships
        foreach ($cases as $index => $case) {
            // Set primary location for the case
            $primaryLocationIndex = $index % count($locations);
            $case->update(['location_id' => $locations[$primaryLocationIndex]->location_id]);
            
            // Add suspects to cases
            for ($i = 0; $i < 3; $i++) {
                $suspectIndex = ($index * 3 + $i) % count($suspects);
                CaseSuspect::create([
                    'case_id' => $case->case_id,
                    'suspect_id' => $suspects[$suspectIndex]->suspect_id,
                    'role_in_case' => $i === 0 ? 'pelaku_utama' : 'saksi'
                ]);
            }

            // Add locations to cases
            for ($i = 0; $i < 2; $i++) {
                $locationIndex = ($index * 2 + $i) % count($locations);
                CaseLocation::create([
                    'case_id' => $case->case_id,
                    'location_id' => $locations[$locationIndex]->location_id,
                    'location_role' => $i === 0 ? 'tempat_kejadian' : 'tempat_penyimpanan'
                ]);
            }

            // Add evidence to cases
            for ($i = 0; $i < 2; $i++) {
                $drugTypeIndex = $index % count($drugTypes);
                $locationIndex = ($index * 2 + $i) % count($locations);
                
                Evidence::factory()->create([
                    'case_id' => $case->case_id,
                    'drug_type_id' => $drugTypes[$drugTypeIndex]->drug_type_id,
                    'location_id' => $locations[$locationIndex]->location_id
                ]);
            }

            // Add reports to cases
            Report::factory()->count(2)->create([
                'case_id' => $case->case_id
            ]);
        }

        // Verify relationships
        foreach ($cases as $case) {
            $this->assertCount(3, $case->suspects);
            $this->assertCount(2, $case->additionalLocations);
            $this->assertCount(2, $case->evidence);
            $this->assertCount(2, $case->reports);
        }

        foreach ($suspects as $suspect) {
            $this->assertGreaterThan(0, $suspect->cases->count());
        }

        foreach ($locations as $location) {
            // All locations should have at least one case since we cycle through them
            $this->assertGreaterThan(0, $location->cases->count());
        }

        foreach ($drugTypes as $drugType) {
            $this->assertGreaterThan(0, $drugType->evidence->count());
        }
    }

    /** @test */
    public function it_can_handle_file_upload_workflow()
    {
        $case = CaseModel::factory()->create();
        $drugType = DrugType::factory()->create();
        $location = Location::factory()->create();

        // Test file upload workflow
        $files = [
            UploadedFile::fake()->create('evidence1.txt', 100),
            UploadedFile::fake()->create('evidence2.txt', 100),
            UploadedFile::fake()->create('evidence3.txt', 100)
        ];

        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => $drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Evidence with multiple photos',
            'location_id' => $location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'active',
            'photos' => $files
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $evidence = Evidence::where('description', 'Evidence with multiple photos')->first();
        $this->assertNotNull($evidence);

        $photos = json_decode($evidence->photos, true);
        $this->assertCount(3, $photos);

        // Verify files were stored
        foreach ($photos as $photo) {
            Storage::disk('public')->assertExists($photo);
        }

        // Test file deletion workflow
        $response = $this->actingAs($this->user)
            ->delete(route('dashboard.evidence.destroy', $evidence->evidence_id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify evidence was deleted
        $this->assertDatabaseMissing('evidence', [
            'evidence_id' => $evidence->evidence_id
        ]);

        // Verify files were deleted
        foreach ($photos as $photo) {
            Storage::disk('public')->assertMissing($photo);
        }
    }

    /** @test */
    public function it_can_handle_bulk_operations_workflow()
    {
        // Create test data
        $suspects = Suspect::factory()->count(10)->create();
        $suspectIds = $suspects->pluck('suspect_id')->toArray();

        // Test bulk delete
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.bulk-action'), [
                'action' => 'delete',
                'suspect_ids' => $suspectIds
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify all suspects were deleted
        foreach ($suspectIds as $id) {
            $this->assertDatabaseMissing('suspects', ['suspect_id' => $id]);
        }

        // Create new test data for bulk export
        $newSuspects = Suspect::factory()->count(5)->create();
        $newSuspectIds = $newSuspects->pluck('suspect_id')->toArray();

        // Test bulk export
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.bulk-action'), [
                'action' => 'export',
                'suspect_ids' => $newSuspectIds
            ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_handle_search_and_filter_workflow()
    {
        // Create test data with specific characteristics
        Suspect::factory()->create(['full_name' => 'John Doe', 'age' => 25]);
        Suspect::factory()->create(['full_name' => 'Jane Smith', 'age' => 30]);
        Suspect::factory()->create(['full_name' => 'Bob Johnson', 'age' => 35]);

        CaseModel::factory()->create(['status' => 'investigasi']);
        CaseModel::factory()->create(['status' => 'ditutup']);
        CaseModel::factory()->create(['status' => 'dilaporkan']);

        Evidence::factory()->create(['status' => 'active']);
        Evidence::factory()->create(['status' => 'disposed']);
        Evidence::factory()->create(['status' => 'destroyed']);

        // Test search functionality
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index', ['search' => 'John']));

        $response->assertStatus(200);
        $response->assertSee('John Doe');

        // Test filtering functionality
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.cases.index', ['status' => 'investigasi']));

        $response->assertStatus(200);
        $response->assertSee('investigasi');

        // Test combined search and filter
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.index', [
                'status' => 'active',
                'search' => 'test'
            ]));

        $response->assertStatus(200);
        $response->assertSee('active');
    }

    /** @test */
    public function it_can_handle_approval_workflow()
    {
        $case = CaseModel::factory()->create();
        $report = Report::factory()->create([
            'case_id' => $case->case_id,
            'status' => 'pending'
        ]);

        // Test approval workflow
        $approvalData = [
            'admin_notes' => 'Report approved with additional notes'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.approve', $report->report_id), $approvalData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify report was approved
        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'status' => 'approved',
            'admin_notes' => 'Report approved with additional notes'
        ]);

        // Test rejection workflow
        $rejectionData = [
            'admin_notes' => 'Insufficient evidence provided'
        ];

        $report2 = Report::factory()->create([
            'case_id' => $case->case_id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.reject', $report2->report_id), $rejectionData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify report was rejected
        $this->assertDatabaseHas('reports', [
            'report_id' => $report2->report_id,
            'status' => 'rejected'
        ]);
    }

    /** @test */
    public function it_can_handle_public_report_workflow()
    {
        $user = User::factory()->create(['role' => 'masyarakat']);
        $this->actingAs($user);

        // Test public report creation
        $reportData = [
            'title' => 'Public Report Test',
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

        $response = $this->post(route('public.reports.store'), $reportData);

        // Debug: Check what the actual error is
        if ($response->status() === 500) {
            $this->fail('500 error: ' . $response->getContent());
        }

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $report = Report::where('title', 'Public Report Test')->first();
        $this->assertNotNull($report);
        $this->assertEquals('pending', $report->status);

        // Test additional info submission
        $report->update(['status' => 'need_info']);

        $additionalInfoData = [
            'additional_info' => 'This is additional information provided by the reporter to address the request for more details.'
        ];

        $response = $this->post(route('public.reports.submit-additional-info', $report->report_id), $additionalInfoData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Verify followup was created
        $this->assertDatabaseHas('report_followups', [
            'report_id' => $report->report_id,
            'additional_info' => 'This is additional information provided by the reporter to address the request for more details.'
        ]);

        // Verify report status was updated
        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'status' => 'pending'
        ]);
    }

    /** @test */
    public function it_can_handle_data_export_workflow()
    {
        // Create test data
        Suspect::factory()->count(5)->create();
        CaseModel::factory()->count(3)->create();
        Evidence::factory()->count(4)->create();
        Report::factory()->count(2)->create();
        Location::factory()->count(6)->create();

        // Test individual exports
        $exports = [
            'suspects' => route('dashboard.suspects.export'),
            'cases' => route('dashboard.cases.export'),
            'evidence' => route('dashboard.evidence.export'),
            'reports' => route('dashboard.reports.export')
        ];

        foreach ($exports as $type => $route) {
            $response = $this->actingAs($this->user)->get($route);
            
            if ($response->status() !== 200) {
                $this->fail("Route '{$type}' ({$route}) returned status {$response->status()}");
            }
            
            $response->assertStatus(200);
            $response->assertHeader('content-type', 'application/pdf');
        }

        // Test bulk export
        $suspects = Suspect::all();
        $suspectIds = $suspects->pluck('suspect_id')->toArray();

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.bulk-action'), [
                'action' => 'export',
                'suspect_ids' => $suspectIds
            ]);

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_handle_error_recovery_workflow()
    {
        $case = CaseModel::factory()->create();

        // Test error handling in suspect creation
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

        // Verify no suspect was created due to error
        $this->assertDatabaseMissing('suspects', [
            'full_name' => 'Test Suspect'
        ]);

        // Test error handling in evidence creation
        $evidenceData = [
            'case_id' => $case->case_id,
            'drug_type_id' => 99999, // Non-existent drug type
            'quantity' => 50.0,
            'description' => 'Test evidence',
            'location_id' => 99999, // Non-existent location
            'collected_at' => '2025-01-15',
            'status' => 'active'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['drug_type_id', 'location_id']);
        $response->assertRedirect();

        // Verify no evidence was created due to error
        $this->assertDatabaseMissing('evidence', [
            'description' => 'Test evidence'
        ]);
    }

    /** @test */
    public function it_can_handle_concurrent_access_workflow()
    {
        $case = CaseModel::factory()->create();

        // Test concurrent suspect creation
        $suspectData = [
            'full_name' => 'Concurrent Test Suspect',
            'nik' => '1234567890123456',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $case->case_id,
            'role_in_case' => 'pelaku_utama'
        ];

        // First request
        $response1 = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        // Debug: Check what happened with the first request
        if ($response1->status() !== 302) {
            $this->fail('First request failed with status ' . $response1->status() . ': ' . $response1->getContent());
        }
        
        if (!$response1->getSession()->has('success')) {
            $this->fail('First request did not have success message. Session errors: ' . json_encode($response1->getSession()->get('errors')) . ' Session data: ' . json_encode($response1->getSession()->all()));
        }

        $response1->assertRedirect();
        $response1->assertSessionHas('success');

        // Second request with same NIK should fail
        $response2 = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response2->assertSessionHasErrors(['nik']);
        $response2->assertRedirect();

        // Verify only one suspect was created
        $this->assertCount(1, Suspect::where('nik', '1234567890123456')->get());
    }
}
