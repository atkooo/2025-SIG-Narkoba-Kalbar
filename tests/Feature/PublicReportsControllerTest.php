<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Report;
use App\Models\Location;
use App\Models\ReportFollowup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PublicReportsControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'public@example.com',
            'password' => bcrypt('password'),
            'role' => 'masyarakat'
        ]);

        Storage::fake('public');
    }

    /** @test */
    public function it_can_display_create_report_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('public.reports.create'));

        $response->assertStatus(200);
        $response->assertViewIs('public.reports.create');
        $response->assertSee('Laporkan Kasus Narkoba');
    }

    /** @test */
    public function it_can_store_a_new_public_report()
    {
        $reportData = [
            'title' => 'Test Public Report',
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

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reports', [
            'title' => 'Test Public Report',
            'report_type' => 'investigasi',
            'status' => 'pending',
            'is_confidential' => false,
            'is_anonymous' => false
        ]);

        $this->assertDatabaseHas('locations', [
            'address' => 'Jl. Test Public Report No. 123, Pontianak'
        ]);
    }

    /** @test */
    public function it_can_store_public_report_with_attachment()
    {
        $attachment = UploadedFile::fake()->create('report.pdf', 1000);

        $reportData = [
            'title' => 'Test Public Report with Attachment',
            'report_content' => 'This is a detailed public report content with attachment that meets the minimum requirement of 10 characters for testing purposes.',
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
            'reporter_relation' => 'witness',
            'attachment' => $attachment
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $report = Report::where('title', 'Test Public Report with Attachment')->first();
        $this->assertNotNull($report->attachment);
        
        Storage::disk('public')->assertExists($report->attachment);
    }

    /** @test */
    public function it_can_store_anonymous_report()
    {
        $reportData = [
            'title' => 'Anonymous Test Report',
            'report_content' => 'This is an anonymous report content that meets the minimum requirement of 10 characters for testing purposes.',
            'incident_datetime' => '2025-01-15 14:30:00',
            'latitude' => -0.0263,
            'longitude' => 109.3425,
            'detailed_address' => 'Jl. Anonymous Report No. 123, Pontianak',
            'is_confidential' => true,
            'is_anonymous' => true,
            'reporter_name' => 'Anonymous Reporter',
            'reporter_phone' => '081234567890',
            'reporter_email' => 'anonymous@example.com',
            'reporter_address' => 'Jl. Anonymous Address No. 456',
            'reporter_relation' => 'witness'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reports', [
            'title' => 'Anonymous Test Report',
            'is_confidential' => true,
            'is_anonymous' => true
        ]);
    }

    /** @test */
    public function it_validates_required_fields_when_storing_public_report()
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
    public function it_validates_title_minimum_length()
    {
        $reportData = [
            'title' => 'Sh', // Less than 5 characters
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
    public function it_validates_report_content_minimum_length()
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
    public function it_validates_coordinates_are_within_kalbar_bounds()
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
    public function it_validates_attachment_file_types()
    {
        $invalidFile = UploadedFile::fake()->create('document.exe', 1000);

        $reportData = [
            'title' => 'Test Public Report',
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
            'reporter_relation' => 'witness',
            'attachment' => $invalidFile
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertSessionHasErrors(['attachment']);
    }

    /** @test */
    public function it_can_display_my_reports_page()
    {
        Report::factory()->create([
            'reporter_id' => $this->user->user_id,
            'title' => 'My Test Report',
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('public.reports.my-reports'));

        if ($response->status() !== 200) {
            dump('Response status: ' . $response->status());
            dump('Response content: ' . $response->getContent());
        }

        $response->assertStatus(200);
        $response->assertViewIs('public.reports.my-reports');
        $response->assertSee('My Test Report');
    }

    /** @test */
    public function it_can_display_report_show_page()
    {
        $report = Report::factory()->create([
            'reporter_id' => $this->user->user_id,
            'title' => 'Test Report for Show',
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('public.reports.show', $report->report_id));

        $response->assertStatus(200);
        $response->assertViewIs('public.reports.show');
        $response->assertSee('Test Report for Show');
    }

    /** @test */
    public function it_prevents_access_to_other_users_reports()
    {
        $otherUser = User::factory()->create();
        $report = Report::factory()->create([
            'reporter_id' => $otherUser->user_id,
            'title' => 'Other User Report'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('public.reports.show', $report->report_id));

        $response->assertStatus(404);
    }

    /** @test */
    public function it_can_submit_additional_info_for_report()
    {
        $report = Report::factory()->create([
            'reporter_id' => $this->user->user_id,
            'status' => 'need_info',
            'requested_info' => 'Please provide more details'
        ]);

        $additionalInfoData = [
            'additional_info' => 'This is additional information provided by the reporter to address the request for more details.'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.submit-additional-info', $report->report_id), $additionalInfoData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Informasi tambahan berhasil disubmit dan menunggu review admin');

        $this->assertDatabaseHas('report_followups', [
            'report_id' => $report->report_id,
            'additional_info' => 'This is additional information provided by the reporter to address the request for more details.'
        ]);

        $this->assertDatabaseHas('reports', [
            'report_id' => $report->report_id,
            'status' => 'pending'
        ]);
    }

    /** @test */
    public function it_can_submit_additional_info_with_attachment()
    {
        $report = Report::factory()->create([
            'reporter_id' => $this->user->user_id,
            'status' => 'need_info'
        ]);

        $attachment = UploadedFile::fake()->create('additional-info.pdf', 1000);

        $additionalInfoData = [
            'additional_info' => 'This is additional information with attachment.',
            'attachment' => $attachment
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.submit-additional-info', $report->report_id), $additionalInfoData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Informasi tambahan berhasil disubmit dan menunggu review admin');

        $followup = ReportFollowup::where('report_id', $report->report_id)->first();
        $this->assertNotNull($followup->attachment);
        
        Storage::disk('public')->assertExists($followup->attachment);
    }

    /** @test */
    public function it_validates_additional_info_minimum_length()
    {
        $report = Report::factory()->create([
            'reporter_id' => $this->user->user_id,
            'status' => 'need_info'
        ]);

        $additionalInfoData = [
            'additional_info' => 'Short' // Less than 10 characters
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.submit-additional-info', $report->report_id), $additionalInfoData);

        $response->assertSessionHasErrors(['additional_info']);
    }

    /** @test */
    public function it_can_get_location_info_from_coordinates()
    {
        $response = $this->actingAs($this->user)
            ->post(route('public.reports.get-location-info'), [
                'latitude' => -0.0263,
                'longitude' => 109.3425
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'district',
                'regency',
                'province'
            ]
        ]);
    }

    /** @test */
    public function it_can_get_existing_locations_for_map()
    {
        Location::factory()->create([
            'location_name' => 'Test Location',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('public.reports.existing-locations'));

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
    }

    /** @test */
    public function it_generates_unique_report_numbers()
    {
        $reportData = [
            'title' => 'Test Report 1',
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

        $response1 = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response1->assertRedirect();

        $reportData['title'] = 'Test Report 2';
        $response2 = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response2->assertRedirect();

        $report1 = Report::where('title', 'Test Report 1')->first();
        $report2 = Report::where('title', 'Test Report 2')->first();

        $this->assertNotEquals($report1->report_number, $report2->report_number);
        $this->assertStringStartsWith('LAP-KALBAR-', $report1->report_number);
        $this->assertStringStartsWith('LAP-KALBAR-', $report2->report_number);
    }

    /** @test */
    public function it_requires_authentication_for_public_report_operations()
    {
        $report = Report::factory()->create();

        $this->get(route('public.reports.create'))->assertRedirect('/login');
        $this->post(route('public.reports.store'), [])->assertRedirect('/login');
        $this->get(route('public.reports.my-reports'))->assertRedirect('/login');
        $this->get(route('public.reports.show', $report->report_id))->assertRedirect('/login');
        $this->post(route('public.reports.submit-additional-info', $report->report_id), [])->assertRedirect('/login');
    }

    /** @test */
    public function it_handles_database_transaction_rollback_on_error()
    {
        $reportData = [
            'title' => 'Test Public Report',
            'report_content' => 'This is a detailed public report content that meets the minimum requirement of 10 characters for testing purposes.',
            'incident_datetime' => '2025-01-15 14:30:00',
            'latitude' => -0.0263,
            'longitude' => 109.3425,
            'detailed_address' => 'Jl. Test Public Report No. 123, Pontianak',
            'is_confidential' => false,
            'is_anonymous' => false,
            'reporter_name' => 'Test Reporter',
            'reporter_phone' => '081234567890',
            'reporter_email' => 'invalid-email', // Invalid email format
            'reporter_address' => 'Jl. Reporter Address No. 456',
            'reporter_relation' => 'witness'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('public.reports.store'), $reportData);

        $response->assertSessionHasErrors(['reporter_email']);
        
        // Verify no report was created due to rollback
        $this->assertDatabaseMissing('reports', [
            'title' => 'Test Public Report'
        ]);
    }
}
