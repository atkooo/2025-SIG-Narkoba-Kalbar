<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Suspect;
use App\Models\CaseModel;
use App\Models\CaseSuspect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class SuspectsControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $case;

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

        // Create test case
        $this->case = CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'status' => 'investigasi',
            'description' => 'Test case for suspect testing'
        ]);
    }

    /** @test */
    public function it_can_display_suspects_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.index');
        $response->assertSee('Tersangka');
    }

    /** @test */
    public function it_can_display_create_suspect_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.create'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.create');
        $response->assertSee('Tambah Tersangka');
    }

    /** @test */
    public function it_can_store_a_new_suspect()
    {
        $suspectData = [
            'full_name' => 'John Doe',
            'nik' => '1234567890123456',
            'alias' => 'Johnny',
            'father_name' => 'Robert Doe',
            'nationality' => 'Indonesia',
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'phone_number' => '081234567890',
            'case_id' => $this->case->case_id,
            'role_in_case' => 'pelaku_utama'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Tersangka berhasil ditambahkan');

        $this->assertDatabaseHas('suspects', [
            'full_name' => 'John Doe',
            'nik' => '1234567890123456'
        ]);

        $this->assertDatabaseHas('case_suspects', [
            'case_id' => $this->case->case_id,
            'role_in_case' => 'pelaku_utama'
        ]);
    }

    /** @test */
    public function it_validates_required_fields_when_storing_suspect()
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
    public function it_validates_nik_length_when_storing_suspect()
    {
        $suspectData = [
            'full_name' => 'John Doe',
            'nik' => '123456789012345', // 15 digits instead of 16
            'age' => 25,
            'gender' => 'laki-laki',
            'birth_place' => 'Jakarta',
            'birth_date' => '1998-01-01',
            'address' => 'Jl. Test No. 123',
            'occupation' => 'Karyawan',
            'case_id' => $this->case->case_id,
            'role_in_case' => 'pelaku_utama'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.store'), $suspectData);

        $response->assertSessionHasErrors(['nik']);
    }

    /** @test */
    public function it_can_display_suspect_show_page()
    {
        $suspect = Suspect::factory()->create([
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456'
        ]);

        CaseSuspect::create([
            'suspect_id' => $suspect->suspect_id,
            'case_id' => $this->case->case_id,
            'role_in_case' => 'pelaku_utama'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.show', $suspect->suspect_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.show');
        $response->assertSee('Test Suspect');
        
        // Clean up any output buffers
        if (ob_get_level()) {
            ob_end_clean();
        }
    }

    /** @test */
    public function it_can_display_edit_suspect_page()
    {
        $suspect = Suspect::factory()->create([
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.edit', $suspect->suspect_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.suspects.edit');
        $response->assertSee('Edit Tersangka');
    }

    /** @test */
    public function it_can_update_suspect()
    {
        $suspect = Suspect::factory()->create([
            'full_name' => 'Original Name',
            'nik' => '1234567890123456'
        ]);

        $updateData = [
            'full_name' => 'Updated Name',
            'nik' => '1234567890123456',
            'alias' => 'Updated Alias',
            'father_name' => 'Updated Father',
            'nationality' => 'Indonesia',
            'age' => 30,
            'gender' => 'laki-laki',
            'birth_place' => 'Bandung',
            'birth_date' => '1993-01-01',
            'address' => 'Jl. Updated No. 456',
            'occupation' => 'Updated Occupation',
            'phone_number' => '081234567890'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('dashboard.suspects.update', $suspect->suspect_id), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Data tersangka berhasil diperbarui');

        $this->assertDatabaseHas('suspects', [
            'suspect_id' => $suspect->suspect_id,
            'full_name' => 'Updated Name',
            'alias' => 'Updated Alias'
        ]);
    }

    /** @test */
    public function it_can_delete_suspect()
    {
        $suspect = Suspect::factory()->create([
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456'
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('dashboard.suspects.destroy', $suspect->suspect_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Tersangka Test Suspect berhasil dihapus');

        $this->assertDatabaseMissing('suspects', [
            'suspect_id' => $suspect->suspect_id
        ]);
    }

    /** @test */
    public function it_can_export_suspects()
    {
        Suspect::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.suspects.export'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_perform_bulk_delete_action()
    {
        $suspects = Suspect::factory()->count(3)->create();
        $suspectIds = $suspects->pluck('suspect_id')->toArray();

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.suspects.bulk-action'), [
                'action' => 'delete',
                'suspect_ids' => $suspectIds
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', '3 tersangka berhasil dihapus');

        foreach ($suspectIds as $id) {
            $this->assertDatabaseMissing('suspects', ['suspect_id' => $id]);
        }
    }

    /** @test */
    public function it_can_perform_bulk_export_action()
    {
        $suspects = Suspect::factory()->count(2)->create();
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
    public function it_requires_authentication_for_suspect_operations()
    {
        $suspect = Suspect::factory()->create();

        $this->get(route('dashboard.suspects.index'))->assertRedirect('/login');
        $this->get(route('dashboard.suspects.create'))->assertRedirect('/login');
        $this->post(route('dashboard.suspects.store'), [])->assertRedirect('/login');
        $this->get(route('dashboard.suspects.show', $suspect->suspect_id))->assertRedirect('/login');
        $this->get(route('dashboard.suspects.edit', $suspect->suspect_id))->assertRedirect('/login');
        $this->put(route('dashboard.suspects.update', $suspect->suspect_id), [])->assertRedirect('/login');
        $this->delete(route('dashboard.suspects.destroy', $suspect->suspect_id))->assertRedirect('/login');
    }
}
