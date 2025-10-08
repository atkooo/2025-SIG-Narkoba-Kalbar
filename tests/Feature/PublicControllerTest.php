<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PublicControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_display_home_page()
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertViewIs('public.home');
        $response->assertSee('NarcWatch');
    }

    /** @test */
    public function it_can_display_map_page()
    {
        $response = $this->get(route('public.map'));

        $response->assertStatus(200);
        $response->assertViewIs('public.map');
        $response->assertSee('Peta Interaktif');
    }

    /** @test */
    public function it_can_display_statistics_page()
    {
        $response = $this->get(route('public.statistics'));

        $response->assertStatus(200);
        $response->assertViewIs('public.statistics');
        $response->assertSee('Statistik');
    }

    /** @test */
    public function it_can_display_about_page()
    {
        $response = $this->get(route('public.about'));

        $response->assertStatus(200);
        $response->assertViewIs('public.about');
        $response->assertSee('Tentang');
    }

    /** @test */
    public function it_can_display_contact_page()
    {
        $response = $this->get(route('public.contact'));

        $response->assertStatus(200);
        $response->assertViewIs('public.contact');
        $response->assertSee('Kontak');
    }

    /** @test */
    public function it_can_get_map_data_for_public_map()
    {
        // Create test locations with coordinates
        Location::factory()->create([
            'location_name' => 'Test Location 1',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        Location::factory()->create([
            'location_name' => 'Test Location 2',
            'latitude' => -0.0264,
            'longitude' => 109.3426
        ]);

        $response = $this->get(route('public.map-data'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'locations' => [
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
            ]
        ]);

        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertCount(2, $responseData['data']['locations']);
    }

    /** @test */
    public function it_can_get_statistics_data()
    {
        // Create test data
        CaseModel::factory()->count(5)->create(['status' => 'investigasi']);
        CaseModel::factory()->count(3)->create(['status' => 'ditutup']);
        
        Location::factory()->count(8)->create();

        $response = $this->get(route('public.statistics-data'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'total_cases',
                'active_cases',
                'closed_cases',
                'total_locations',
                'monthly_stats',
                'case_status_distribution',
                'evidence_by_drug_type'
            ]
        ]);

        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertEquals(8, $responseData['data']['total_cases']);
        $this->assertEquals(5, $responseData['data']['active_cases']);
        $this->assertEquals(3, $responseData['data']['closed_cases']);
        $this->assertGreaterThanOrEqual(8, $responseData['data']['total_locations']);
    }

    /** @test */
    public function it_displays_correct_statistics_on_statistics_page()
    {
        CaseModel::factory()->count(10)->create();
        Location::factory()->count(15)->create();

        $response = $this->get(route('public.statistics'));

        $response->assertStatus(200);
        $response->assertSee('10'); // Total cases
        $response->assertSee('25'); // Total locations (includes seeded data)
    }

    /** @test */
    public function it_displays_monthly_statistics_chart()
    {
        $response = $this->get(route('public.statistics'));

        $response->assertStatus(200);
        $response->assertSee('monthlyStats'); // Chart data should be available
    }

    /** @test */
    public function it_displays_case_status_distribution_chart()
    {
        $response = $this->get(route('public.statistics'));

        $response->assertStatus(200);
        $response->assertSee('caseStatusDistribution'); // Chart data should be available
    }

    /** @test */
    public function it_displays_evidence_by_drug_type_chart()
    {
        $response = $this->get(route('public.statistics'));

        $response->assertStatus(200);
        $response->assertSee('evidenceByDrugType'); // Chart data should be available
    }

    /** @test */
    public function it_handles_empty_database_for_public_statistics()
    {
        $response = $this->get(route('public.statistics-data'));

        $response->assertStatus(200);
        $responseData = $response->json();
        $this->assertTrue($responseData['success']);
        $this->assertEquals(0, $responseData['data']['total_cases']);
        $this->assertEquals(0, $responseData['data']['total_locations']);
    }

    /** @test */
    public function it_displays_navigation_menu_on_all_public_pages()
    {
        $pages = [
            'home' => route('home'),
            'map' => route('public.map'),
            'statistics' => route('public.statistics'),
            'about' => route('public.about'),
            'contact' => route('public.contact')
        ];

        foreach ($pages as $pageName => $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('Beranda');
            $response->assertSee('Peta');
            $response->assertSee('Statistik');
            $response->assertSee('Tentang');
            $response->assertSee('Kontak');
        }
    }

    /** @test */
    public function it_displays_footer_on_all_public_pages()
    {
        $pages = [
            'home' => route('home'),
            'map' => route('public.map'),
            'statistics' => route('public.statistics'),
            'about' => route('public.about'),
            'contact' => route('public.contact')
        ];

        foreach ($pages as $pageName => $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('© 2025 NarcWatch');
            $response->assertSee('BNN Kalimantan Barat');
        }
    }

    /** @test */
    public function it_displays_login_and_register_links_for_guests()
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Login');
        $response->assertSee('Register');
    }

    /** @test */
    public function it_displays_dashboard_link_for_authenticated_users()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    /** @test */
    public function it_can_handle_ajax_requests_for_map_data()
    {
        Location::factory()->create([
            'location_name' => 'AJAX Test Location',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        $response = $this->get(route('public.map-data'), [
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
    }

    /** @test */
    public function it_can_handle_ajax_requests_for_statistics_data()
    {
        $response = $this->get(route('public.statistics-data'), [
            'HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
    }

    /** @test */
    public function it_displays_contact_information_on_contact_page()
    {
        $response = $this->get(route('public.contact'));

        $response->assertStatus(200);
        $response->assertSee('BNN Kalimantan Barat');
        $response->assertSee('Kontak');
    }

    /** @test */
    public function it_displays_about_information_on_about_page()
    {
        $response = $this->get(route('public.about'));

        $response->assertStatus(200);
        $response->assertSee('Tentang NarcWatch');
        $response->assertSee('Sistem Informasi Geografis');
    }
}
