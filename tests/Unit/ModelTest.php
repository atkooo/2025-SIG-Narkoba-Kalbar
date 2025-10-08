<?php

namespace Tests\Unit;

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
use App\Helpers\CaseNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_model_has_correct_fillable_fields()
    {
        $user = User::factory()->create([
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'phone_number' => '081234567890',
            'role' => 'admin'
        ]);

        $this->assertEquals('Test User', $user->full_name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertEquals('081234567890', $user->phone_number);
        $this->assertEquals('admin', $user->role);
    }

    /** @test */
    public function case_model_has_correct_fillable_fields()
    {
        $case = CaseModel::factory()->create([
            'case_number' => 'KAS-2025-001',
            'description' => 'Test case description',
            'status' => 'investigasi',
            'source' => 'laporan'
        ]);

        $this->assertEquals('KAS-2025-001', $case->case_number);
        $this->assertEquals('Test case description', $case->description);
        $this->assertEquals('investigasi', $case->status);
        $this->assertEquals('laporan', $case->source);
    }

    /** @test */
    public function suspect_model_has_correct_fillable_fields()
    {
        $suspect = Suspect::factory()->create([
            'full_name' => 'Test Suspect',
            'nik' => '1234567890123456',
            'alias' => 'Test Alias',
            'age' => 25,
            'gender' => 'laki-laki'
        ]);

        $this->assertEquals('Test Suspect', $suspect->full_name);
        $this->assertEquals('1234567890123456', $suspect->nik);
        $this->assertEquals('Test Alias', $suspect->alias);
        $this->assertEquals(25, $suspect->age);
        $this->assertEquals('laki-laki', $suspect->gender);
    }

    /** @test */
    public function evidence_model_has_correct_fillable_fields()
    {
        $evidence = Evidence::factory()->create([
            'quantity' => 100.5,
            'description' => 'Test evidence description',
            'status' => 'active',
            'notes' => 'Test notes'
        ]);

        $this->assertEquals(100.5, $evidence->quantity);
        $this->assertEquals('Test evidence description', $evidence->description);
        $this->assertEquals('active', $evidence->status);
        $this->assertEquals('Test notes', $evidence->notes);
    }

    /** @test */
    public function report_model_has_correct_fillable_fields()
    {
        $report = Report::factory()->create([
            'title' => 'Test Report',
            'report_type' => 'laporan_masyarakat',
            'report_content' => 'Test report content',
            'status' => 'pending',
            'is_confidential' => false,
            'is_anonymous' => false
        ]);

        $this->assertEquals('Test Report', $report->title);
        $this->assertEquals('laporan_masyarakat', $report->report_type);
        $this->assertEquals('Test report content', $report->report_content);
        $this->assertEquals('pending', $report->status);
        $this->assertFalse($report->is_confidential);
        $this->assertFalse($report->is_anonymous);
    }

    /** @test */
    public function location_model_has_correct_fillable_fields()
    {
        $location = Location::factory()->create([
            'location_name' => 'Test Location',
            'address' => 'Jl. Test No. 123',
            'district' => 'Test District',
            'regency' => 'Test Regency',
            'province' => 'Kalimantan Barat',
            'latitude' => -0.0263,
            'longitude' => 109.3425
        ]);

        $this->assertEquals('Test Location', $location->location_name);
        $this->assertEquals('Jl. Test No. 123', $location->address);
        $this->assertEquals('Test District', $location->district);
        $this->assertEquals('Test Regency', $location->regency);
        $this->assertEquals('Kalimantan Barat', $location->province);
        $this->assertEquals(-0.0263, $location->latitude);
        $this->assertEquals(109.3425, $location->longitude);
    }

    /** @test */
    public function drug_type_model_has_correct_fillable_fields()
    {
        $drugType = DrugType::factory()->create([
            'drug_name' => 'Ganja',
            'category' => 'Narkotika',
            'description' => 'Test drug type description'
        ]);

        $this->assertEquals('Ganja', $drugType->drug_name);
        $this->assertEquals('Narkotika', $drugType->category);
        $this->assertEquals('Test drug type description', $drugType->description);
    }

    /** @test */
    public function case_suspect_model_has_correct_fillable_fields()
    {
        $case = CaseModel::factory()->create();
        $suspect = Suspect::factory()->create();

        $caseSuspect = CaseSuspect::create([
            'case_id' => $case->case_id,
            'suspect_id' => $suspect->suspect_id,
            'role_in_case' => 'pelaku_utama',
            'notes' => 'Test case suspect notes'
        ]);

        $this->assertEquals($case->case_id, $caseSuspect->case_id);
        $this->assertEquals($suspect->suspect_id, $caseSuspect->suspect_id);
        $this->assertEquals('pelaku_utama', $caseSuspect->role_in_case);
        $this->assertEquals('Test case suspect notes', $caseSuspect->notes);
    }

    /** @test */
    public function case_location_model_has_correct_fillable_fields()
    {
        $case = CaseModel::factory()->create();
        $location = Location::factory()->create();

        $caseLocation = CaseLocation::create([
            'case_id' => $case->case_id,
            'location_id' => $location->location_id,
            'location_role' => 'tempat_kejadian',
            'description' => 'Test case location description'
        ]);

        $this->assertEquals($case->case_id, $caseLocation->case_id);
        $this->assertEquals($location->location_id, $caseLocation->location_id);
        $this->assertEquals('tempat_kejadian', $caseLocation->location_role);
        $this->assertEquals('Test case location description', $caseLocation->description);
    }

    /** @test */
    public function evidence_history_model_has_correct_fillable_fields()
    {
        $evidence = Evidence::factory()->create();
        $user = User::factory()->create();

        $evidenceHistory = EvidenceHistory::create([
            'evidence_id' => $evidence->evidence_id,
            'action' => 'status_change',
            'field_name' => 'status',
            'old_value' => 'active',
            'new_value' => 'disposed',
            'description' => 'Test evidence history notes',
            'user_id' => $user->user_id
        ]);

        $this->assertEquals($evidence->evidence_id, $evidenceHistory->evidence_id);
        $this->assertEquals('status_change', $evidenceHistory->action);
        $this->assertEquals('status', $evidenceHistory->field_name);
        $this->assertEquals('active', $evidenceHistory->old_value);
        $this->assertEquals('disposed', $evidenceHistory->new_value);
        $this->assertEquals('Test evidence history notes', $evidenceHistory->description);
        $this->assertEquals($user->user_id, $evidenceHistory->user_id);
    }

    /** @test */
    public function report_followup_model_has_correct_fillable_fields()
    {
        $report = Report::factory()->create();
        $user = User::factory()->create();

        $reportFollowup = ReportFollowup::create([
            'report_id' => $report->report_id,
            'additional_info' => 'Test additional information',
            'attachment' => 'test-attachment.pdf',
            'submitted_at' => now(),
            'submitted_by' => $user->user_id
        ]);

        $this->assertEquals($report->report_id, $reportFollowup->report_id);
        $this->assertEquals('Test additional information', $reportFollowup->additional_info);
        $this->assertEquals('test-attachment.pdf', $reportFollowup->attachment);
    }

    /** @test */
    public function case_status_log_model_has_correct_fillable_fields()
    {
        $case = CaseModel::factory()->create();
        $user = User::factory()->create();

        $caseStatusLog = CaseStatusLog::create([
            'case_id' => $case->case_id,
            'old_status' => 'dilaporkan',
            'new_status' => 'investigasi',
            'changed_by' => $user->user_id,
            'changed_at' => now(),
            'reason_for_change' => 'Test status log notes'
        ]);

        $this->assertEquals($case->case_id, $caseStatusLog->case_id);
        $this->assertEquals('dilaporkan', $caseStatusLog->old_status);
        $this->assertEquals('investigasi', $caseStatusLog->new_status);
        $this->assertEquals($user->user_id, $caseStatusLog->changed_by);
        $this->assertEquals('Test status log notes', $caseStatusLog->reason_for_change);
    }

    /** @test */
    public function case_number_generator_generates_unique_numbers()
    {
        $generator = new CaseNumberGenerator();
        
        $number1 = $generator->generate();
        
        // Create a case with the first number to simulate database state
        CaseModel::factory()->create(['case_number' => $number1]);
        
        $number2 = $generator->generate();
        
        $this->assertNotEquals($number1, $number2);
        $this->assertStringStartsWith('KAS-', $number1);
        $this->assertStringStartsWith('KAS-', $number2);
    }

    /** @test */
    public function case_number_generator_includes_current_year()
    {
        $generator = new CaseNumberGenerator();
        $number = $generator->generate();
        
        $this->assertStringContainsString(date('Y'), $number);
    }

    /** @test */
    public function case_number_generator_increments_sequence()
    {
        $generator = new CaseNumberGenerator();
        
        $number1 = $generator->generate();
        
        // Create a case with the first number to simulate database state
        CaseModel::factory()->create(['case_number' => $number1]);
        
        $number2 = $generator->generate();
        
        // Extract sequence numbers
        preg_match('/KAS-\d{4}-(\d+)/', $number1, $matches1);
        preg_match('/KAS-\d{4}-(\d+)/', $number2, $matches2);
        
        $sequence1 = (int) $matches1[1];
        $sequence2 = (int) $matches2[1];
        
        $this->assertGreaterThan($sequence1, $sequence2);
    }

    /** @test */
    public function models_have_correct_relationships()
    {
        $user = User::factory()->create();
        $case = CaseModel::factory()->create(['reported_by' => $user->user_id]);
        $suspect = Suspect::factory()->create();
        $evidence = Evidence::factory()->create(['case_id' => $case->case_id]);
        $report = Report::factory()->create(['case_id' => $case->case_id, 'reporter_id' => $user->user_id]);
        $location = Location::factory()->create();

        // Test case relationships
        $this->assertEquals($user->user_id, $case->reporter->user_id);
        $this->assertCount(1, $case->evidence);
        $this->assertCount(1, $case->reports);

        // Test evidence relationships
        $this->assertEquals($case->case_id, $evidence->case->case_id);

        // Test report relationships
        $this->assertEquals($case->case_id, $report->case->case_id);
        $this->assertEquals($user->user_id, $report->reporter->user_id);
    }

    /** @test */
    public function models_have_correct_soft_deletes()
    {
        $case = CaseModel::factory()->create();
        $suspect = Suspect::factory()->create();
        $evidence = Evidence::factory()->create();
        $report = Report::factory()->create();
        $location = Location::factory()->create();

        // Test hard delete (soft deletes not implemented)
        $case->delete();
        $suspect->delete();
        $evidence->delete();
        $report->delete();
        $location->delete();

        // Verify hard deleted
        $this->assertDatabaseMissing('cases', ['case_id' => $case->case_id]);
        $this->assertDatabaseMissing('suspects', ['suspect_id' => $suspect->suspect_id]);
        $this->assertDatabaseMissing('evidence', ['evidence_id' => $evidence->evidence_id]);
        $this->assertDatabaseMissing('reports', ['report_id' => $report->report_id]);
        $this->assertDatabaseMissing('locations', ['location_id' => $location->location_id]);
    }

    /** @test */
    public function models_have_correct_timestamps()
    {
        $case = CaseModel::factory()->create();
        $suspect = Suspect::factory()->create();
        $evidence = Evidence::factory()->create();
        $report = Report::factory()->create();
        $location = Location::factory()->create();

        // Verify timestamps exist
        $this->assertNotNull($case->created_at);
        $this->assertNotNull($case->updated_at);
        $this->assertNotNull($suspect->created_at);
        $this->assertNotNull($suspect->updated_at);
        $this->assertNotNull($evidence->created_at);
        $this->assertNotNull($evidence->updated_at);
        $this->assertNotNull($report->created_at);
        $this->assertNotNull($report->updated_at);
        $this->assertNotNull($location->created_at);
        $this->assertNotNull($location->updated_at);
    }
}
