<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\CaseModel;
use App\Models\Evidence;
use App\Models\DrugType;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class EvidenceControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $case;
    protected $drugType;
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

        // Create test drug type
        $this->drugType = DrugType::factory()->create([
            'drug_name' => 'Ganja',
            'category' => 'Narkotika'
        ]);

        // Create test location
        $this->location = Location::factory()->create([
            'location_name' => 'Test Storage Location'
        ]);

        Storage::fake('public');
    }

    /** @test */
    public function it_can_display_evidence_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.evidence.index');
        $response->assertSee('Barang Bukti');
    }

    /** @test */
    public function it_can_display_create_evidence_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.create'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.evidence.create');
        $response->assertSee('Tambah Barang Bukti');
    }

    /** @test */
    public function it_can_store_a_new_evidence()
    {
        $evidenceData = [
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 100.5,
            'description' => 'Test evidence description',
            'location_id' => $this->location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'notes' => 'Test notes'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang bukti berhasil ditambahkan');

        $this->assertDatabaseHas('evidence', [
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 100.5,
            'description' => 'Test evidence description'
        ]);
    }

    /** @test */
    public function it_can_store_evidence_with_photos()
    {
        $photo1 = UploadedFile::fake()->create('evidence1.jpg', 1000, 'image/jpeg');
        $photo2 = UploadedFile::fake()->create('evidence2.jpg', 1000, 'image/jpeg');

        $evidenceData = [
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Evidence with photos',
            'location_id' => $this->location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$photo1, $photo2]
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang bukti berhasil ditambahkan');

        $evidence = Evidence::where('description', 'Evidence with photos')->first();
        $this->assertNotNull($evidence);
        
        $photos = json_decode($evidence->photos, true);
        $this->assertCount(2, $photos);
        
        // Verify files were stored
        foreach ($photos as $photo) {
            Storage::disk('public')->assertExists($photo);
        }
    }

    /** @test */
    public function it_validates_required_fields_when_storing_evidence()
    {
        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), []);

        $response->assertSessionHasErrors([
            'case_id',
            'drug_type_id',
            'quantity',
            'description',
            'location_id',
            'collected_at',
            'status'
        ]);
    }

    /** @test */
    public function it_validates_quantity_is_numeric_and_positive()
    {
        $evidenceData = [
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => -10, // Negative quantity
            'description' => 'Test evidence',
            'location_id' => $this->location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['quantity']);
    }

    /** @test */
    public function it_validates_photo_file_types()
    {
        $invalidFile = UploadedFile::fake()->create('document.pdf', 1000);

        $evidenceData = [
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Evidence with invalid photo',
            'location_id' => $this->location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan',
            'photos' => [$invalidFile]
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors(['photos.0']);
    }

    /** @test */
    public function it_can_display_evidence_show_page()
    {
        $evidence = Evidence::factory()->create([
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'description' => 'Test evidence for show page'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.show', $evidence->evidence_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.evidence.show');
        $response->assertSee('Test evidence for show page');
    }

    /** @test */
    public function it_can_display_edit_evidence_page()
    {
        $evidence = Evidence::factory()->create([
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.edit', $evidence->evidence_id));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.evidence.edit');
        $response->assertSee('Edit Barang Bukti');
    }

    /** @test */
    public function it_can_update_evidence()
    {
        $evidence = Evidence::factory()->create([
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Original description'
        ]);

        $updateData = [
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 75.0,
            'description' => 'Updated description',
            'location_id' => $this->location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'diproses',
            'notes' => 'Updated notes'
        ];

        $response = $this->actingAs($this->user)
            ->put(route('dashboard.evidence.update', $evidence->evidence_id), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang bukti berhasil diperbarui');

        $this->assertDatabaseHas('evidence', [
            'evidence_id' => $evidence->evidence_id,
            'quantity' => 75.0,
            'description' => 'Updated description',
            'status' => 'diproses'
        ]);
    }

    /** @test */
    public function it_can_delete_evidence()
    {
        $evidence = Evidence::factory()->create([
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id,
            'description' => 'Evidence to be deleted'
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('dashboard.evidence.destroy', $evidence->evidence_id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Barang bukti berhasil dihapus');

        $this->assertDatabaseMissing('evidence', [
            'evidence_id' => $evidence->evidence_id
        ]);
    }

    /** @test */
    public function it_can_perform_bulk_update_status()
    {
        $evidence1 = Evidence::factory()->create(['status' => 'tersimpan']);
        $evidence2 = Evidence::factory()->create(['status' => 'tersimpan']);

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.bulk-action'), [
                'action' => 'update_status',
                'evidence_ids' => [$evidence1->evidence_id, $evidence2->evidence_id],
                'status' => 'diproses'
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('evidence', [
            'evidence_id' => $evidence1->evidence_id,
            'status' => 'diproses'
        ]);

        $this->assertDatabaseHas('evidence', [
            'evidence_id' => $evidence2->evidence_id,
            'status' => 'diproses'
        ]);
    }

    /** @test */
    public function it_can_perform_bulk_delete()
    {
        $evidence1 = Evidence::factory()->create();
        $evidence2 = Evidence::factory()->create();

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.bulk-action'), [
                'action' => 'delete',
                'evidence_ids' => [$evidence1->evidence_id, $evidence2->evidence_id]
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('evidence', [
            'evidence_id' => $evidence1->evidence_id
        ]);

        $this->assertDatabaseMissing('evidence', [
            'evidence_id' => $evidence2->evidence_id
        ]);
    }

    /** @test */
    public function it_can_export_evidence()
    {
        Evidence::factory()->count(3)->create();

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.export'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_generate_evidence_label()
    {
        $evidence = Evidence::factory()->create([
            'case_id' => $this->case->case_id,
            'drug_type_id' => $this->drugType->drug_type_id
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.label', $evidence->evidence_id));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    /** @test */
    public function it_can_filter_evidence_by_status()
    {
        Evidence::factory()->create(['status' => 'tersimpan']);
        Evidence::factory()->create(['status' => 'diproses']);
        Evidence::factory()->create(['status' => 'dihancurkan']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.index', ['status' => 'diproses']));

        $response->assertStatus(200);
        $response->assertSee('diproses');
    }

    /** @test */
    public function it_can_search_evidence()
    {
        Evidence::factory()->create(['description' => 'Ganja kering']);
        Evidence::factory()->create(['description' => 'Sabu kristal']);

        $response = $this->actingAs($this->user)
            ->get(route('dashboard.evidence.index', ['search' => 'Ganja']));

        $response->assertStatus(200);
        $response->assertSee('Ganja kering');
    }

    /** @test */
    public function it_requires_authentication_for_evidence_operations()
    {
        $evidence = Evidence::factory()->create();

        $this->get(route('dashboard.evidence.index'))->assertRedirect('/login');
        $this->get(route('dashboard.evidence.create'))->assertRedirect('/login');
        $this->post(route('dashboard.evidence.store'), [])->assertRedirect('/login');
        $this->get(route('dashboard.evidence.show', $evidence->evidence_id))->assertRedirect('/login');
        $this->get(route('dashboard.evidence.edit', $evidence->evidence_id))->assertRedirect('/login');
        $this->put(route('dashboard.evidence.update', $evidence->evidence_id), [])->assertRedirect('/login');
        $this->delete(route('dashboard.evidence.destroy', $evidence->evidence_id))->assertRedirect('/login');
    }

    /** @test */
    public function it_handles_database_transaction_rollback_on_error()
    {
        $evidenceData = [
            'case_id' => 99999, // Non-existent case
            'drug_type_id' => $this->drugType->drug_type_id,
            'quantity' => 50.0,
            'description' => 'Test evidence',
            'location_id' => $this->location->location_id,
            'collected_at' => '2025-01-15',
            'status' => 'tersimpan'
        ];

        $response = $this->actingAs($this->user)
            ->post(route('dashboard.evidence.store'), $evidenceData);

        $response->assertSessionHasErrors();
        
        // Verify no evidence was created due to rollback
        $this->assertDatabaseMissing('evidence', [
            'description' => 'Test evidence'
        ]);
    }
}
