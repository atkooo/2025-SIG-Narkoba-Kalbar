<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Report;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportsControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $case;
    protected $location;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create test case
        $this->case = CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'status' => 'investigasi'
        ]);

        // Create test location
        $this->location = Location::factory()->create([
            'location_name' => 'Test Report Location'
        ]);

        Storage::fake('public');
    }

    /** @test */
    public function it_can_display_reports_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.reports.index');
        $response->assertSee('Laporan');
    }

    /** @test */
    public function it_can_display_create_report_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.create'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.reports.create');
        $response->assertSee('Buat Laporan Baru');
    }

    /** @test */
    public function it_can_store_a_new_report()
    {
        $reportData = [
            'case_id' => $this->case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'This is a detailed report content that meets the minimum requirement of 50 characters for testing purposes.'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil disubmit dan menunggu persetujuan');

        $this->assertDatabaseHas('reports', [
            'case_id' => $this->case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'This is a detailed report content that meets the minimum requirement of 50 characters for testing purposes.',
            'status' => 'pending'
        ]);
    }

    /** @test */
    public function it_can_store_report_with_attachment()
    {
        $attachment = UploadedFile::fake()->create('report.pdf', 1000);

        $reportData = [
            'case_id' => $this->case->case_id,
            'report_type' => 'pengawasan',
            'report_content' => 'This is a detailed report content with attachment that meets the minimum requirement of 50 characters for testing purposes.',
            'attachment' => $attachment
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil disubmit dan menunggu persetujuan');

        $report = Report::where('report_type', 'pengawasan')->first();
        $this->assertNotNull($report->attachment);
        
        Storage::disk('public')->assertExists($report->attachment);
    }

    /** @test */
    public function it_validates_required_fields_when_storing_report()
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
        $reportData = [
            'case_id' => $this->case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'Short content' // Less than 50 characters
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertSessionHasErrors(['report_content']);
    }

    /** @test */
    public function it_validates_attachment_file_types()
    {
        $invalidFile = UploadedFile::fake()->create('document.exe', 1000);

        $reportData = [
            'case_id' => $this->case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'This is a detailed report content that meets the minimum requirement of 50 characters for testing purposes.',
            'attachment' => $invalidFile
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertSessionHasErrors(['attachment']);
    }

    /** @test */
    public function it_can_display_report_show_page()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'report_type' => 'investigasi',
            'reporter_id' => $this->user->user_id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.show', $report->report_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.reports.show');
    }

    /** @test */
    public function it_can_display_edit_report_page()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.edit', $report->report_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.reports.edit');
        $response->assertSee('Edit Laporan');
    }

    /** @test */
    public function it_can_update_report()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'pending',
            'report_content' => 'Original content'
        ]);

        $updateData = [
            'case_id' => $this->case->case_id,
            'report_type' => 'investigasi',
            'report_content' => 'This is an updated detailed report content that meets the minimum requirement of 50 characters for testing purposes.'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('dashboard.reports.update', $report->report_id), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil diperbarui');

        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'report_content' => 'This is an updated detailed report content that meets the minimum requirement of 50 characters for testing purposes.'
        ]);
    }

    /** @test */
    public function it_can_approve_report()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'pending'
        ]);

        $approvalData = [
            'admin_notes' => 'Report approved with additional notes'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.approve', $report->report_id), $approvalData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil disetujui');

        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'status' => 'approved',
            'admin_notes' => 'Report approved with additional notes'
        ]);
    }

    /** @test */
    public function it_can_reject_report()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'pending'
        ]);

        $rejectionData = [
            'rejection_reason' => 'Insufficient evidence provided'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.reject', $report->report_id), $rejectionData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil ditolak');

        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'status' => 'rejected'
        ]);
    }

    /** @test */
    public function it_can_request_additional_info()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'pending'
        ]);

        $requestData = [
            'requested_info' => 'Please provide more details about the incident location'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.request-info', $report->report_id), $requestData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Permintaan informasi tambahan berhasil dikirim ke pelapor');

        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'status' => 'need_info',
            'requested_info' => 'Please provide more details about the incident location'
        ]);
    }

    /** @test */
    public function it_can_link_report_to_case()
    {
        $report = Report::factory()->create([
            'case_id' => null,
            'reporter_id' => $this->user->user_id,
            'status' => 'approved'
        ]);

        $linkData = [
            'case_id' => $this->case->case_id
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.associate-case', $report->report_id), $linkData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil dikaitkan dengan kasus');

        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'case_id' => $this->case->case_id
        ]);
    }

    /** @test */
    public function it_can_create_case_from_report()
    {
        $report = Report::factory()->create([
            'case_id' => null,
            'reporter_id' => $this->user->user_id,
            'status' => 'approved',
            'location_id' => $this->location->location_id
        ]);

        $caseData = [
            'incident_date' => '2025-01-15',
            'incident_time' => '14:30',
            'description' => 'Case created from report',
            'status' => 'dilaporkan',
            'location_id' => $this->location->location_id
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.create-case', $report->report_id), $caseData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cases', [
            'description' => 'Case created from report',
            'status' => 'investigasi'
        ]);
    }

    /** @test */
    public function it_can_delete_report()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('dashboard.reports.destroy', $report->report_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Laporan berhasil dihapus');

        $this->assertDatabaseMissing('reports', [
            'report_id' => $report->report_id
        ]);
    }

    /** @test */
    public function it_can_export_reports()
    {
        Report::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.export'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_filter_reports_by_status()
    {
        Report::factory()->create(['status' => 'pending']);
        Report::factory()->create(['status' => 'approved']);
        Report::factory()->create(['status' => 'rejected']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.index', ['status' => 'approved']));

        $response->assertStatus(200);
        $response->assertSee('Approved');
    }

    /** @test */
    public function it_can_search_reports()
    {
        // Create a report with specific content
        $report = Report::factory()->create([
            'report_content' => 'This is a test report about drug investigation',
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id
        ]);

        // Search for reports containing 'drug'
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.index', ['search' => 'drug']));

        $response->assertStatus(200);
        // The search should return results (not empty)
        $this->assertNotEmpty($response->viewData('reports'));
    }

    /** @test */
    public function it_prevents_editing_approved_reports()
    {
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $this->user->user_id,
            'status' => 'approved'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.edit', $report->report_id));

        $response->assertRedirect();
        $response->assertSessionHasErrors(['error' => 'Laporan yang sudah disetujui tidak dapat diedit']);
    }

    /** @test */
    public function it_prevents_editing_reports_by_other_users()
    {
        $otherUser = User::factory()->create();
        $report = Report::factory()->create([
            'case_id' => $this->case->case_id,
            'reporter_id' => $otherUser->user_id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.reports.edit', $report->report_id));

        $response->assertRedirect();
        $response->assertSessionHasErrors(['error' => 'Anda hanya dapat mengedit laporan yang Anda buat sendiri']);
    }

    /** @test */
    public function it_requires_authentication_for_report_operations()
    {
        $report = Report::factory()->create();

        $this->get(route('dashboard.reports.index'))->assertRedirect('/login');
        $this->get(route('dashboard.reports.create'))->assertRedirect('/login');
        $this->post(route('dashboard.reports.store'), [])->assertRedirect('/login');
        $this->get(route('dashboard.reports.show', $report->report_id))->assertRedirect('/login');
        $this->get(route('dashboard.reports.edit', $report->report_id))->assertRedirect('/login');
        $this->put(route('dashboard.reports.update', $report->report_id), [])->assertRedirect('/login');
        $this->delete(route('dashboard.reports.destroy', $report->report_id))->assertRedirect('/login');
    }

    /** @test */
    public function it_handles_database_transaction_rollback_on_error()
    {
        $reportData = [
            'case_id' => 99999, // Non-existent case
            'report_type' => 'investigasi',
            'report_content' => 'This is a detailed report content that meets the minimum requirement of 50 characters for testing purposes.'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.reports.store'), $reportData);

        $response->assertSessionHasErrors();
        
        // Verify no report was created due to rollback
        $this->assertDatabaseMissing('reports', [
            'report_content' => 'This is a detailed report content that meets the minimum requirement of 50 characters for testing purposes.'
        ]);
    }
}
