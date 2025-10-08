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

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);
    }

    /** @test */
    public function it_can_display_dashboard_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
        $response->assertSee('Dashboard');
    }

    /** @test */
    public function it_displays_correct_statistics_on_dashboard()
    {
        // Create test data
        CaseModel::factory()->count(5)->create(['status' => 'investigasi']);
        CaseModel::factory()->count(3)->create(['status' => 'ditutup']);
        
        Suspect::factory()->count(8)->create();
        
        Evidence::factory()->count(12)->create();
        
        Report::factory()->count(7)->create(['status' => 'pending']);
        Report::factory()->count(4)->create(['status' => 'approved']);
        
        Location::factory()->count(15)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        
        // Check that statistics are displayed
        $response->assertSee('8'); // Total suspects
        $response->assertSee('5'); // Active cases
        $response->assertSee('12'); // Total evidence
        $response->assertSee('7'); // Pending reports
        $response->assertSee('15'); // Total locations
    }

    /** @test */
    public function it_displays_recent_activities_on_dashboard()
    {
        // Create recent cases
        CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'created_at' => now()->subHours(2)
        ]);

        CaseModel::factory()->create([
            'case_number' => 'KAS-2025-002',
            'created_at' => now()->subHours(5)
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('KAS-2025-001');
        $response->assertSee('KAS-2025-002');
    }

    /** @test */
    public function it_displays_pending_reports_on_dashboard()
    {
        Report::factory()->create([
            'title' => 'Pending Report 1',
            'status' => 'pending',
            'created_at' => now()->subHours(1)
        ]);

        Report::factory()->create([
            'title' => 'Pending Report 2',
            'status' => 'pending',
            'created_at' => now()->subHours(3)
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pending Report 1');
        $response->assertSee('Pending Report 2');
    }

    /** @test */
    public function it_displays_case_status_distribution()
    {
        CaseModel::factory()->count(3)->create(['status' => 'dilaporkan']);
        CaseModel::factory()->count(5)->create(['status' => 'investigasi']);
        CaseModel::factory()->count(2)->create(['status' => 'ditutup']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('dilaporkan');
        $response->assertSee('investigasi');
        $response->assertSee('ditutup');
    }

    /** @test */
    public function it_displays_evidence_status_distribution()
    {
        Evidence::factory()->count(4)->create(['status' => 'tersimpan']);
        Evidence::factory()->count(6)->create(['status' => 'diproses']);
        Evidence::factory()->count(2)->create(['status' => 'dihancurkan']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('tersimpan');
        $response->assertSee('diproses');
        $response->assertSee('dihancurkan');
    }

    /** @test */
    public function it_displays_report_status_distribution()
    {
        Report::factory()->count(3)->create(['status' => 'pending']);
        Report::factory()->count(7)->create(['status' => 'approved']);
        Report::factory()->count(1)->create(['status' => 'rejected']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('pending');
        $response->assertSee('approved');
        $response->assertSee('rejected');
    }

    /** @test */
    public function it_displays_top_locations_by_case_count()
    {
        $location1 = Location::factory()->create(['location_name' => 'High Activity Location']);
        $location2 = Location::factory()->create(['location_name' => 'Medium Activity Location']);
        $location3 = Location::factory()->create(['location_name' => 'Low Activity Location']);

        // Create cases with different locations
        CaseModel::factory()->count(5)->create(['location_id' => $location1->location_id]);
        CaseModel::factory()->count(3)->create(['location_id' => $location2->location_id]);
        CaseModel::factory()->count(1)->create(['location_id' => $location3->location_id]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('High Activity Location');
        $response->assertSee('Medium Activity Location');
        $response->assertSee('Low Activity Location');
    }

    /** @test */
    public function it_displays_monthly_case_statistics()
    {
        // Create cases for different months
        CaseModel::factory()->create([
            'created_at' => now()->subMonths(2)
        ]);
        CaseModel::factory()->create([
            'created_at' => now()->subMonth()
        ]);
        CaseModel::factory()->create([
            'created_at' => now()
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        // The dashboard should display monthly statistics
        $response->assertViewHas('monthlyStats');
    }

    /** @test */
    public function it_displays_evidence_by_drug_type_statistics()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        // The dashboard should display evidence statistics by drug type
        $response->assertViewHas('evidenceByDrugType');
    }

    /** @test */
    public function it_requires_authentication_to_access_dashboard()
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect('/login');
    }

    /** @test */
    public function it_displays_user_specific_information_for_different_roles()
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $officerUser = User::factory()->create(['role' => 'officer']);

        // Test admin dashboard
        $adminResponse = $this->actingAs($adminUser)
            ->get(route('dashboard'));

        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Dashboard');

        // Test officer dashboard
        $officerResponse = $this->actingAs($officerUser)
            ->get(route('dashboard'));

        $officerResponse->assertStatus(200);
        $officerResponse->assertSee('Dashboard');
    }

    /** @test */
    public function it_handles_empty_database_gracefully()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('0'); // All statistics should be 0
    }

    /** @test */
    public function it_displays_quick_actions_on_dashboard()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Tambah Kasus');
        $response->assertSee('Tambah Tersangka');
        $response->assertSee('Tambah Barang Bukti');
        $response->assertSee('Buat Laporan');
    }

    /** @test */
    public function it_displays_system_alerts_and_notifications()
    {
        // Create pending reports that need attention
        Report::factory()->count(3)->create([
            'status' => 'pending',
            'created_at' => now()->subDays(2) // Old pending reports
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard'));

        $response->assertStatus(200);
        // Dashboard should show alerts for old pending reports
        $response->assertViewHas('alerts');
    }
}
