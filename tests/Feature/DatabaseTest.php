<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_correct_database_structure()
    {
        // Test users table
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasColumn('users', 'user_id'));
        $this->assertTrue(Schema::hasColumn('users', 'full_name'));
        $this->assertTrue(Schema::hasColumn('users', 'email'));
        $this->assertTrue(Schema::hasColumn('users', 'password'));
        $this->assertTrue(Schema::hasColumn('users', 'role'));
        $this->assertTrue(Schema::hasColumn('users', 'phone_number'));
        $this->assertTrue(Schema::hasColumn('users', 'profile_image'));
        $this->assertTrue(Schema::hasColumn('users', 'created_at'));
        $this->assertTrue(Schema::hasColumn('users', 'updated_at'));
        $this->assertTrue(Schema::hasColumn('users', 'deleted_at'));

        // Test cases table
        $this->assertTrue(Schema::hasTable('cases'));
        $this->assertTrue(Schema::hasColumn('cases', 'case_id'));
        $this->assertTrue(Schema::hasColumn('cases', 'case_number'));
        $this->assertTrue(Schema::hasColumn('cases', 'description'));
        $this->assertTrue(Schema::hasColumn('cases', 'status'));
        $this->assertTrue(Schema::hasColumn('cases', 'incident_date'));
        $this->assertTrue(Schema::hasColumn('cases', 'incident_time'));
        $this->assertTrue(Schema::hasColumn('cases', 'reported_by'));
        $this->assertTrue(Schema::hasColumn('cases', 'source'));
        $this->assertTrue(Schema::hasColumn('cases', 'location_id'));
        $this->assertTrue(Schema::hasColumn('cases', 'created_at'));
        $this->assertTrue(Schema::hasColumn('cases', 'updated_at'));
        $this->assertTrue(Schema::hasColumn('cases', 'deleted_at'));

        // Test suspects table
        $this->assertTrue(Schema::hasTable('suspects'));
        $this->assertTrue(Schema::hasColumn('suspects', 'suspect_id'));
        $this->assertTrue(Schema::hasColumn('suspects', 'full_name'));
        $this->assertTrue(Schema::hasColumn('suspects', 'nik'));
        $this->assertTrue(Schema::hasColumn('suspects', 'alias'));
        $this->assertTrue(Schema::hasColumn('suspects', 'father_name'));
        $this->assertTrue(Schema::hasColumn('suspects', 'nationality'));
        $this->assertTrue(Schema::hasColumn('suspects', 'age'));
        $this->assertTrue(Schema::hasColumn('suspects', 'gender'));
        $this->assertTrue(Schema::hasColumn('suspects', 'birth_place'));
        $this->assertTrue(Schema::hasColumn('suspects', 'birth_date'));
        $this->assertTrue(Schema::hasColumn('suspects', 'address'));
        $this->assertTrue(Schema::hasColumn('suspects', 'occupation'));
        $this->assertTrue(Schema::hasColumn('suspects', 'phone_number'));
        $this->assertTrue(Schema::hasColumn('suspects', 'original_name'));
        $this->assertTrue(Schema::hasColumn('suspects', 'created_at'));
        $this->assertTrue(Schema::hasColumn('suspects', 'updated_at'));
        $this->assertTrue(Schema::hasColumn('suspects', 'deleted_at'));

        // Test evidence table
        $this->assertTrue(Schema::hasTable('evidence'));
        $this->assertTrue(Schema::hasColumn('evidence', 'evidence_id'));
        $this->assertTrue(Schema::hasColumn('evidence', 'case_id'));
        $this->assertTrue(Schema::hasColumn('evidence', 'drug_type_id'));
        $this->assertTrue(Schema::hasColumn('evidence', 'quantity'));
        $this->assertTrue(Schema::hasColumn('evidence', 'description'));
        $this->assertTrue(Schema::hasColumn('evidence', 'location_id'));
        $this->assertTrue(Schema::hasColumn('evidence', 'collected_at'));
        $this->assertTrue(Schema::hasColumn('evidence', 'status'));
        $this->assertTrue(Schema::hasColumn('evidence', 'notes'));
        $this->assertTrue(Schema::hasColumn('evidence', 'photos'));
        $this->assertTrue(Schema::hasColumn('evidence', 'created_at'));
        $this->assertTrue(Schema::hasColumn('evidence', 'updated_at'));
        $this->assertTrue(Schema::hasColumn('evidence', 'deleted_at'));

        // Test reports table
        $this->assertTrue(Schema::hasTable('reports'));
        $this->assertTrue(Schema::hasColumn('reports', 'report_id'));
        $this->assertTrue(Schema::hasColumn('reports', 'case_id'));
        $this->assertTrue(Schema::hasColumn('reports', 'title'));
        $this->assertTrue(Schema::hasColumn('reports', 'report_type'));
        $this->assertTrue(Schema::hasColumn('reports', 'report_content'));
        $this->assertTrue(Schema::hasColumn('reports', 'status'));
        $this->assertTrue(Schema::hasColumn('reports', 'is_confidential'));
        $this->assertTrue(Schema::hasColumn('reports', 'is_anonymous'));
        $this->assertTrue(Schema::hasColumn('reports', 'reporter_id'));
        $this->assertTrue(Schema::hasColumn('reports', 'location_id'));
        $this->assertTrue(Schema::hasColumn('reports', 'incident_datetime'));
        $this->assertTrue(Schema::hasColumn('reports', 'latitude'));
        $this->assertTrue(Schema::hasColumn('reports', 'longitude'));
        $this->assertTrue(Schema::hasColumn('reports', 'detailed_address'));
        $this->assertTrue(Schema::hasColumn('reports', 'reporter_name'));
        $this->assertTrue(Schema::hasColumn('reports', 'reporter_phone'));
        $this->assertTrue(Schema::hasColumn('reports', 'reporter_email'));
        $this->assertTrue(Schema::hasColumn('reports', 'reporter_address'));
        $this->assertTrue(Schema::hasColumn('reports', 'reporter_relation'));
        $this->assertTrue(Schema::hasColumn('reports', 'attachment'));
        $this->assertTrue(Schema::hasColumn('reports', 'admin_notes'));
        $this->assertTrue(Schema::hasColumn('reports', 'rejection_reason'));
        $this->assertTrue(Schema::hasColumn('reports', 'requested_info'));
        $this->assertTrue(Schema::hasColumn('reports', 'report_number'));
        $this->assertTrue(Schema::hasColumn('reports', 'created_at'));
        $this->assertTrue(Schema::hasColumn('reports', 'updated_at'));
        $this->assertTrue(Schema::hasColumn('reports', 'deleted_at'));

        // Test locations table
        $this->assertTrue(Schema::hasTable('locations'));
        $this->assertTrue(Schema::hasColumn('locations', 'location_id'));
        $this->assertTrue(Schema::hasColumn('locations', 'location_name'));
        $this->assertTrue(Schema::hasColumn('locations', 'address'));
        $this->assertTrue(Schema::hasColumn('locations', 'district'));
        $this->assertTrue(Schema::hasColumn('locations', 'regency'));
        $this->assertTrue(Schema::hasColumn('locations', 'province'));
        $this->assertTrue(Schema::hasColumn('locations', 'latitude'));
        $this->assertTrue(Schema::hasColumn('locations', 'longitude'));
        $this->assertTrue(Schema::hasColumn('locations', 'created_at'));
        $this->assertTrue(Schema::hasColumn('locations', 'updated_at'));
        $this->assertTrue(Schema::hasColumn('locations', 'deleted_at'));

        // Test drug_types table
        $this->assertTrue(Schema::hasTable('drug_types'));
        $this->assertTrue(Schema::hasColumn('drug_types', 'drug_type_id'));
        $this->assertTrue(Schema::hasColumn('drug_types', 'drug_name'));
        $this->assertTrue(Schema::hasColumn('drug_types', 'drug_category'));
        $this->assertTrue(Schema::hasColumn('drug_types', 'description'));
        $this->assertTrue(Schema::hasColumn('drug_types', 'created_at'));
        $this->assertTrue(Schema::hasColumn('drug_types', 'updated_at'));

        // Test case_suspects table
        $this->assertTrue(Schema::hasTable('case_suspects'));
        $this->assertTrue(Schema::hasColumn('case_suspects', 'case_id'));
        $this->assertTrue(Schema::hasColumn('case_suspects', 'suspect_id'));
        $this->assertTrue(Schema::hasColumn('case_suspects', 'role_in_case'));
        $this->assertTrue(Schema::hasColumn('case_suspects', 'description'));
        $this->assertTrue(Schema::hasColumn('case_suspects', 'created_at'));
        $this->assertTrue(Schema::hasColumn('case_suspects', 'updated_at'));

        // Test case_locations table
        $this->assertTrue(Schema::hasTable('case_locations'));
        $this->assertTrue(Schema::hasColumn('case_locations', 'case_id'));
        $this->assertTrue(Schema::hasColumn('case_locations', 'location_id'));
        $this->assertTrue(Schema::hasColumn('case_locations', 'location_role'));
        $this->assertTrue(Schema::hasColumn('case_locations', 'description'));
        $this->assertTrue(Schema::hasColumn('case_locations', 'created_at'));
        $this->assertTrue(Schema::hasColumn('case_locations', 'updated_at'));

        // Test evidence_histories table
        $this->assertTrue(Schema::hasTable('evidence_histories'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'history_id'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'evidence_id'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'status'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'notes'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'updated_by'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'created_at'));
        $this->assertTrue(Schema::hasColumn('evidence_histories', 'updated_at'));

        // Test report_followups table
        $this->assertTrue(Schema::hasTable('report_followups'));
        $this->assertTrue(Schema::hasColumn('report_followups', 'followup_id'));
        $this->assertTrue(Schema::hasColumn('report_followups', 'report_id'));
        $this->assertTrue(Schema::hasColumn('report_followups', 'additional_info'));
        $this->assertTrue(Schema::hasColumn('report_followups', 'attachment'));
        $this->assertTrue(Schema::hasColumn('report_followups', 'created_at'));
        $this->assertTrue(Schema::hasColumn('report_followups', 'updated_at'));

        // Test case_status_logs table
        $this->assertTrue(Schema::hasTable('case_status_logs'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'log_id'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'case_id'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'status'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'notes'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'updated_by'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'created_at'));
        $this->assertTrue(Schema::hasColumn('case_status_logs', 'updated_at'));
    }

    /** @test */
    public function it_has_correct_foreign_key_constraints()
    {
        // Test foreign key constraints
        $foreignKeys = DB::select("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                CONSTRAINT_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM 
                INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE 
                REFERENCED_TABLE_SCHEMA = DATABASE()
                AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        $foreignKeyMap = [];
        foreach ($foreignKeys as $fk) {
            $foreignKeyMap[$fk->TABLE_NAME . '.' . $fk->COLUMN_NAME] = [
                'referenced_table' => $fk->REFERENCED_TABLE_NAME,
                'referenced_column' => $fk->REFERENCED_COLUMN_NAME
            ];
        }

        // Test cases table foreign keys
        $this->assertEquals('users', $foreignKeyMap['cases.reported_by']['referenced_table']);
        $this->assertEquals('user_id', $foreignKeyMap['cases.reported_by']['referenced_column']);
        $this->assertEquals('locations', $foreignKeyMap['cases.location_id']['referenced_table']);
        $this->assertEquals('location_id', $foreignKeyMap['cases.location_id']['referenced_column']);

        // Test evidence table foreign keys
        $this->assertEquals('cases', $foreignKeyMap['evidence.case_id']['referenced_table']);
        $this->assertEquals('case_id', $foreignKeyMap['evidence.case_id']['referenced_column']);
        $this->assertEquals('drug_types', $foreignKeyMap['evidence.drug_type_id']['referenced_table']);
        $this->assertEquals('drug_type_id', $foreignKeyMap['evidence.drug_type_id']['referenced_column']);
        $this->assertEquals('locations', $foreignKeyMap['evidence.location_id']['referenced_table']);
        $this->assertEquals('location_id', $foreignKeyMap['evidence.location_id']['referenced_column']);

        // Test reports table foreign keys
        $this->assertEquals('cases', $foreignKeyMap['reports.case_id']['referenced_table']);
        $this->assertEquals('case_id', $foreignKeyMap['reports.case_id']['referenced_column']);
        $this->assertEquals('users', $foreignKeyMap['reports.reporter_id']['referenced_table']);
        $this->assertEquals('user_id', $foreignKeyMap['reports.reporter_id']['referenced_column']);
        $this->assertEquals('locations', $foreignKeyMap['reports.location_id']['referenced_table']);
        $this->assertEquals('location_id', $foreignKeyMap['reports.location_id']['referenced_column']);

        // Test case_suspects table foreign keys
        $this->assertEquals('cases', $foreignKeyMap['case_suspects.case_id']['referenced_table']);
        $this->assertEquals('case_id', $foreignKeyMap['case_suspects.case_id']['referenced_column']);
        $this->assertEquals('suspects', $foreignKeyMap['case_suspects.suspect_id']['referenced_table']);
        $this->assertEquals('suspect_id', $foreignKeyMap['case_suspects.suspect_id']['referenced_column']);

        // Test case_locations table foreign keys
        $this->assertEquals('cases', $foreignKeyMap['case_locations.case_id']['referenced_table']);
        $this->assertEquals('case_id', $foreignKeyMap['case_locations.case_id']['referenced_column']);
        $this->assertEquals('locations', $foreignKeyMap['case_locations.location_id']['referenced_table']);
        $this->assertEquals('location_id', $foreignKeyMap['case_locations.location_id']['referenced_column']);

        // Test evidence_histories table foreign keys
        $this->assertEquals('evidence', $foreignKeyMap['evidence_histories.evidence_id']['referenced_table']);
        $this->assertEquals('evidence_id', $foreignKeyMap['evidence_histories.evidence_id']['referenced_column']);
        $this->assertEquals('users', $foreignKeyMap['evidence_histories.updated_by']['referenced_table']);
        $this->assertEquals('user_id', $foreignKeyMap['evidence_histories.updated_by']['referenced_column']);

        // Test report_followups table foreign keys
        $this->assertEquals('reports', $foreignKeyMap['report_followups.report_id']['referenced_table']);
        $this->assertEquals('report_id', $foreignKeyMap['report_followups.report_id']['referenced_column']);

        // Test case_status_logs table foreign keys
        $this->assertEquals('cases', $foreignKeyMap['case_status_logs.case_id']['referenced_table']);
        $this->assertEquals('case_id', $foreignKeyMap['case_status_logs.case_id']['referenced_column']);
        $this->assertEquals('users', $foreignKeyMap['case_status_logs.updated_by']['referenced_table']);
        $this->assertEquals('user_id', $foreignKeyMap['case_status_logs.updated_by']['referenced_column']);
    }

    /** @test */
    public function it_has_correct_indexes()
    {
        // Test indexes
        $indexes = DB::select("
            SELECT 
                TABLE_NAME,
                INDEX_NAME,
                COLUMN_NAME
            FROM 
                INFORMATION_SCHEMA.STATISTICS 
            WHERE 
                TABLE_SCHEMA = DATABASE()
                AND INDEX_NAME != 'PRIMARY'
        ");

        $indexMap = [];
        foreach ($indexes as $index) {
            $indexMap[$index->TABLE_NAME . '.' . $index->INDEX_NAME][] = $index->COLUMN_NAME;
        }

        // Test unique indexes
        $this->assertArrayHasKey('users.users_email_unique', $indexMap);
        $this->assertContains('email', $indexMap['users.users_email_unique']);

        $this->assertArrayHasKey('suspects.suspects_nik_unique', $indexMap);
        $this->assertContains('nik', $indexMap['suspects.suspects_nik_unique']);

        $this->assertArrayHasKey('cases.cases_case_number_unique', $indexMap);
        $this->assertContains('case_number', $indexMap['cases.cases_case_number_unique']);

        $this->assertArrayHasKey('reports.reports_report_number_unique', $indexMap);
        $this->assertContains('report_number', $indexMap['reports.reports_report_number_unique']);

        // Test foreign key indexes
        $this->assertArrayHasKey('cases.cases_reported_by_foreign', $indexMap);
        $this->assertContains('reported_by', $indexMap['cases.cases_reported_by_foreign']);

        $this->assertArrayHasKey('cases.cases_location_id_foreign', $indexMap);
        $this->assertContains('location_id', $indexMap['cases.cases_location_id_foreign']);

        $this->assertArrayHasKey('evidence.evidence_case_id_foreign', $indexMap);
        $this->assertContains('case_id', $indexMap['evidence.evidence_case_id_foreign']);

        $this->assertArrayHasKey('evidence.evidence_drug_type_id_foreign', $indexMap);
        $this->assertContains('drug_type_id', $indexMap['evidence.evidence_drug_type_id_foreign']);

        $this->assertArrayHasKey('evidence.evidence_location_id_foreign', $indexMap);
        $this->assertContains('location_id', $indexMap['evidence.evidence_location_id_foreign']);

        $this->assertArrayHasKey('reports.reports_case_id_foreign', $indexMap);
        $this->assertContains('case_id', $indexMap['reports.reports_case_id_foreign']);

        $this->assertArrayHasKey('reports.reports_reporter_id_foreign', $indexMap);
        $this->assertContains('reporter_id', $indexMap['reports.reports_reporter_id_foreign']);

        $this->assertArrayHasKey('reports.reports_location_id_foreign', $indexMap);
        $this->assertContains('location_id', $indexMap['reports.reports_location_id_foreign']);

        $this->assertArrayHasKey('case_suspects.case_suspects_case_id_foreign', $indexMap);
        $this->assertContains('case_id', $indexMap['case_suspects.case_suspects_case_id_foreign']);

        $this->assertArrayHasKey('case_suspects.case_suspects_suspect_id_foreign', $indexMap);
        $this->assertContains('suspect_id', $indexMap['case_suspects.case_suspects_suspect_id_foreign']);

        $this->assertArrayHasKey('case_locations.case_locations_case_id_foreign', $indexMap);
        $this->assertContains('case_id', $indexMap['case_locations.case_locations_case_id_foreign']);

        $this->assertArrayHasKey('case_locations.case_locations_location_id_foreign', $indexMap);
        $this->assertContains('location_id', $indexMap['case_locations.case_locations_location_id_foreign']);

        $this->assertArrayHasKey('evidence_histories.evidence_histories_evidence_id_foreign', $indexMap);
        $this->assertContains('evidence_id', $indexMap['evidence_histories.evidence_histories_evidence_id_foreign']);

        $this->assertArrayHasKey('evidence_histories.evidence_histories_updated_by_foreign', $indexMap);
        $this->assertContains('updated_by', $indexMap['evidence_histories.evidence_histories_updated_by_foreign']);

        $this->assertArrayHasKey('report_followups.report_followups_report_id_foreign', $indexMap);
        $this->assertContains('report_id', $indexMap['report_followups.report_followups_report_id_foreign']);

        $this->assertArrayHasKey('case_status_logs.case_status_logs_case_id_foreign', $indexMap);
        $this->assertContains('case_id', $indexMap['case_status_logs.case_status_logs_case_id_foreign']);

        $this->assertArrayHasKey('case_status_logs.case_status_logs_updated_by_foreign', $indexMap);
        $this->assertContains('updated_by', $indexMap['case_status_logs.case_status_logs_updated_by_foreign']);
    }

    /** @test */
    public function it_has_correct_data_types()
    {
        // Test data types
        $columns = DB::select("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                DATA_TYPE,
                IS_NULLABLE,
                COLUMN_DEFAULT
            FROM 
                INFORMATION_SCHEMA.COLUMNS 
            WHERE 
                TABLE_SCHEMA = DATABASE()
        ");

        $columnMap = [];
        foreach ($columns as $column) {
            $columnMap[$column->TABLE_NAME . '.' . $column->COLUMN_NAME] = [
                'data_type' => $column->DATA_TYPE,
                'is_nullable' => $column->IS_NULLABLE,
                'default' => $column->COLUMN_DEFAULT
            ];
        }

        // Test users table data types
        $this->assertEquals('bigint', $columnMap['users.user_id']['data_type']);
        $this->assertEquals('varchar', $columnMap['users.full_name']['data_type']);
        $this->assertEquals('varchar', $columnMap['users.email']['data_type']);
        $this->assertEquals('varchar', $columnMap['users.password']['data_type']);
        $this->assertEquals('varchar', $columnMap['users.role']['data_type']);
        $this->assertEquals('varchar', $columnMap['users.phone_number']['data_type']);
        $this->assertEquals('varchar', $columnMap['users.profile_image']['data_type']);
        $this->assertEquals('timestamp', $columnMap['users.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['users.updated_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['users.deleted_at']['data_type']);

        // Test cases table data types
        $this->assertEquals('bigint', $columnMap['cases.case_id']['data_type']);
        $this->assertEquals('varchar', $columnMap['cases.case_number']['data_type']);
        $this->assertEquals('text', $columnMap['cases.description']['data_type']);
        $this->assertEquals('varchar', $columnMap['cases.status']['data_type']);
        $this->assertEquals('date', $columnMap['cases.incident_date']['data_type']);
        $this->assertEquals('time', $columnMap['cases.incident_time']['data_type']);
        $this->assertEquals('bigint', $columnMap['cases.reported_by']['data_type']);
        $this->assertEquals('varchar', $columnMap['cases.source']['data_type']);
        $this->assertEquals('bigint', $columnMap['cases.location_id']['data_type']);
        $this->assertEquals('timestamp', $columnMap['cases.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['cases.updated_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['cases.deleted_at']['data_type']);

        // Test suspects table data types
        $this->assertEquals('bigint', $columnMap['suspects.suspect_id']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.full_name']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.nik']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.alias']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.father_name']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.nationality']['data_type']);
        $this->assertEquals('int', $columnMap['suspects.age']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.gender']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.birth_place']['data_type']);
        $this->assertEquals('date', $columnMap['suspects.birth_date']['data_type']);
        $this->assertEquals('text', $columnMap['suspects.address']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.occupation']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.phone_number']['data_type']);
        $this->assertEquals('varchar', $columnMap['suspects.original_name']['data_type']);
        $this->assertEquals('timestamp', $columnMap['suspects.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['suspects.updated_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['suspects.deleted_at']['data_type']);

        // Test evidence table data types
        $this->assertEquals('bigint', $columnMap['evidence.evidence_id']['data_type']);
        $this->assertEquals('bigint', $columnMap['evidence.case_id']['data_type']);
        $this->assertEquals('bigint', $columnMap['evidence.drug_type_id']['data_type']);
        $this->assertEquals('decimal', $columnMap['evidence.quantity']['data_type']);
        $this->assertEquals('text', $columnMap['evidence.description']['data_type']);
        $this->assertEquals('bigint', $columnMap['evidence.location_id']['data_type']);
        $this->assertEquals('date', $columnMap['evidence.collected_at']['data_type']);
        $this->assertEquals('varchar', $columnMap['evidence.status']['data_type']);
        $this->assertEquals('text', $columnMap['evidence.notes']['data_type']);
        $this->assertEquals('json', $columnMap['evidence.photos']['data_type']);
        $this->assertEquals('timestamp', $columnMap['evidence.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['evidence.updated_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['evidence.deleted_at']['data_type']);

        // Test reports table data types
        $this->assertEquals('bigint', $columnMap['reports.report_id']['data_type']);
        $this->assertEquals('bigint', $columnMap['reports.case_id']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.title']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.report_type']['data_type']);
        $this->assertEquals('longtext', $columnMap['reports.report_content']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.status']['data_type']);
        $this->assertEquals('tinyint', $columnMap['reports.is_confidential']['data_type']);
        $this->assertEquals('tinyint', $columnMap['reports.is_anonymous']['data_type']);
        $this->assertEquals('bigint', $columnMap['reports.reporter_id']['data_type']);
        $this->assertEquals('bigint', $columnMap['reports.location_id']['data_type']);
        $this->assertEquals('datetime', $columnMap['reports.incident_datetime']['data_type']);
        $this->assertEquals('decimal', $columnMap['reports.latitude']['data_type']);
        $this->assertEquals('decimal', $columnMap['reports.longitude']['data_type']);
        $this->assertEquals('text', $columnMap['reports.detailed_address']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.reporter_name']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.reporter_phone']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.reporter_email']['data_type']);
        $this->assertEquals('text', $columnMap['reports.reporter_address']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.reporter_relation']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.attachment']['data_type']);
        $this->assertEquals('text', $columnMap['reports.admin_notes']['data_type']);
        $this->assertEquals('text', $columnMap['reports.rejection_reason']['data_type']);
        $this->assertEquals('text', $columnMap['reports.requested_info']['data_type']);
        $this->assertEquals('varchar', $columnMap['reports.report_number']['data_type']);
        $this->assertEquals('timestamp', $columnMap['reports.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['reports.updated_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['reports.deleted_at']['data_type']);

        // Test locations table data types
        $this->assertEquals('bigint', $columnMap['locations.location_id']['data_type']);
        $this->assertEquals('varchar', $columnMap['locations.location_name']['data_type']);
        $this->assertEquals('text', $columnMap['locations.address']['data_type']);
        $this->assertEquals('varchar', $columnMap['locations.district']['data_type']);
        $this->assertEquals('varchar', $columnMap['locations.regency']['data_type']);
        $this->assertEquals('varchar', $columnMap['locations.province']['data_type']);
        $this->assertEquals('decimal', $columnMap['locations.latitude']['data_type']);
        $this->assertEquals('decimal', $columnMap['locations.longitude']['data_type']);
        $this->assertEquals('timestamp', $columnMap['locations.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['locations.updated_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['locations.deleted_at']['data_type']);

        // Test drug_types table data types
        $this->assertEquals('bigint', $columnMap['drug_types.drug_type_id']['data_type']);
        $this->assertEquals('varchar', $columnMap['drug_types.drug_name']['data_type']);
        $this->assertEquals('varchar', $columnMap['drug_types.drug_category']['data_type']);
        $this->assertEquals('text', $columnMap['drug_types.description']['data_type']);
        $this->assertEquals('timestamp', $columnMap['drug_types.created_at']['data_type']);
        $this->assertEquals('timestamp', $columnMap['drug_types.updated_at']['data_type']);
    }

    /** @test */
    public function it_has_correct_nullable_constraints()
    {
        // Test nullable constraints
        $columns = DB::select("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                IS_NULLABLE
            FROM 
                INFORMATION_SCHEMA.COLUMNS 
            WHERE 
                TABLE_SCHEMA = DATABASE()
        ");

        $nullableMap = [];
        foreach ($columns as $column) {
            $nullableMap[$column->TABLE_NAME . '.' . $column->COLUMN_NAME] = $column->IS_NULLABLE === 'YES';
        }

        // Test users table nullable constraints
        $this->assertFalse($nullableMap['users.user_id']);
        $this->assertFalse($nullableMap['users.full_name']);
        $this->assertFalse($nullableMap['users.email']);
        $this->assertFalse($nullableMap['users.password']);
        $this->assertFalse($nullableMap['users.role']);
        $this->assertTrue($nullableMap['users.phone_number']);
        $this->assertTrue($nullableMap['users.profile_image']);
        $this->assertFalse($nullableMap['users.created_at']);
        $this->assertFalse($nullableMap['users.updated_at']);
        $this->assertTrue($nullableMap['users.deleted_at']);

        // Test cases table nullable constraints
        $this->assertFalse($nullableMap['cases.case_id']);
        $this->assertFalse($nullableMap['cases.case_number']);
        $this->assertFalse($nullableMap['cases.description']);
        $this->assertFalse($nullableMap['cases.status']);
        $this->assertFalse($nullableMap['cases.incident_date']);
        $this->assertFalse($nullableMap['cases.incident_time']);
        $this->assertFalse($nullableMap['cases.reported_by']);
        $this->assertFalse($nullableMap['cases.source']);
        $this->assertTrue($nullableMap['cases.location_id']);
        $this->assertFalse($nullableMap['cases.created_at']);
        $this->assertFalse($nullableMap['cases.updated_at']);
        $this->assertTrue($nullableMap['cases.deleted_at']);

        // Test suspects table nullable constraints
        $this->assertFalse($nullableMap['suspects.suspect_id']);
        $this->assertFalse($nullableMap['suspects.full_name']);
        $this->assertFalse($nullableMap['suspects.nik']);
        $this->assertTrue($nullableMap['suspects.alias']);
        $this->assertTrue($nullableMap['suspects.father_name']);
        $this->assertTrue($nullableMap['suspects.nationality']);
        $this->assertFalse($nullableMap['suspects.age']);
        $this->assertFalse($nullableMap['suspects.gender']);
        $this->assertFalse($nullableMap['suspects.birth_place']);
        $this->assertFalse($nullableMap['suspects.birth_date']);
        $this->assertFalse($nullableMap['suspects.address']);
        $this->assertFalse($nullableMap['suspects.occupation']);
        $this->assertTrue($nullableMap['suspects.phone_number']);
        $this->assertTrue($nullableMap['suspects.original_name']);
        $this->assertFalse($nullableMap['suspects.created_at']);
        $this->assertFalse($nullableMap['suspects.updated_at']);
        $this->assertTrue($nullableMap['suspects.deleted_at']);

        // Test evidence table nullable constraints
        $this->assertFalse($nullableMap['evidence.evidence_id']);
        $this->assertFalse($nullableMap['evidence.case_id']);
        $this->assertFalse($nullableMap['evidence.drug_type_id']);
        $this->assertFalse($nullableMap['evidence.quantity']);
        $this->assertFalse($nullableMap['evidence.description']);
        $this->assertFalse($nullableMap['evidence.location_id']);
        $this->assertFalse($nullableMap['evidence.collected_at']);
        $this->assertFalse($nullableMap['evidence.status']);
        $this->assertTrue($nullableMap['evidence.notes']);
        $this->assertTrue($nullableMap['evidence.photos']);
        $this->assertFalse($nullableMap['evidence.created_at']);
        $this->assertFalse($nullableMap['evidence.updated_at']);
        $this->assertTrue($nullableMap['evidence.deleted_at']);

        // Test reports table nullable constraints
        $this->assertFalse($nullableMap['reports.report_id']);
        $this->assertTrue($nullableMap['reports.case_id']);
        $this->assertFalse($nullableMap['reports.title']);
        $this->assertFalse($nullableMap['reports.report_type']);
        $this->assertFalse($nullableMap['reports.report_content']);
        $this->assertFalse($nullableMap['reports.status']);
        $this->assertFalse($nullableMap['reports.is_confidential']);
        $this->assertFalse($nullableMap['reports.is_anonymous']);
        $this->assertTrue($nullableMap['reports.reporter_id']);
        $this->assertTrue($nullableMap['reports.location_id']);
        $this->assertTrue($nullableMap['reports.incident_datetime']);
        $this->assertTrue($nullableMap['reports.latitude']);
        $this->assertTrue($nullableMap['reports.longitude']);
        $this->assertTrue($nullableMap['reports.detailed_address']);
        $this->assertTrue($nullableMap['reports.reporter_name']);
        $this->assertTrue($nullableMap['reports.reporter_phone']);
        $this->assertTrue($nullableMap['reports.reporter_email']);
        $this->assertTrue($nullableMap['reports.reporter_address']);
        $this->assertTrue($nullableMap['reports.reporter_relation']);
        $this->assertTrue($nullableMap['reports.attachment']);
        $this->assertTrue($nullableMap['reports.admin_notes']);
        $this->assertTrue($nullableMap['reports.rejection_reason']);
        $this->assertTrue($nullableMap['reports.requested_info']);
        $this->assertTrue($nullableMap['reports.report_number']);
        $this->assertFalse($nullableMap['reports.created_at']);
        $this->assertFalse($nullableMap['reports.updated_at']);
        $this->assertTrue($nullableMap['reports.deleted_at']);

        // Test locations table nullable constraints
        $this->assertFalse($nullableMap['locations.location_id']);
        $this->assertFalse($nullableMap['locations.location_name']);
        $this->assertFalse($nullableMap['locations.address']);
        $this->assertFalse($nullableMap['locations.district']);
        $this->assertTrue($nullableMap['locations.regency']);
        $this->assertFalse($nullableMap['locations.province']);
        $this->assertTrue($nullableMap['locations.latitude']);
        $this->assertTrue($nullableMap['locations.longitude']);
        $this->assertFalse($nullableMap['locations.created_at']);
        $this->assertFalse($nullableMap['locations.updated_at']);
        $this->assertTrue($nullableMap['locations.deleted_at']);

        // Test drug_types table nullable constraints
        $this->assertFalse($nullableMap['drug_types.drug_type_id']);
        $this->assertFalse($nullableMap['drug_types.drug_name']);
        $this->assertFalse($nullableMap['drug_types.drug_category']);
        $this->assertTrue($nullableMap['drug_types.description']);
        $this->assertFalse($nullableMap['drug_types.created_at']);
        $this->assertFalse($nullableMap['drug_types.updated_at']);
    }

    /** @test */
    public function it_has_correct_default_values()
    {
        // Test default values
        $columns = DB::select("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                COLUMN_DEFAULT
            FROM 
                INFORMATION_SCHEMA.COLUMNS 
            WHERE 
                TABLE_SCHEMA = DATABASE()
        ");

        $defaultMap = [];
        foreach ($columns as $column) {
            $defaultMap[$column->TABLE_NAME . '.' . $column->COLUMN_NAME] = $column->COLUMN_DEFAULT;
        }

        // Test reports table default values
        $this->assertEquals('0', $defaultMap['reports.is_confidential']);
        $this->assertEquals('0', $defaultMap['reports.is_anonymous']);

        // Test evidence table default values
        $this->assertEquals('tersimpan', $defaultMap['evidence.status']);

        // Test cases table default values
        $this->assertEquals('dilaporkan', $defaultMap['cases.status']);

        // Test users table default values
        $this->assertEquals('public', $defaultMap['users.role']);
    }

    /** @test */
    public function it_has_correct_soft_deletes()
    {
        // Test soft deletes
        $softDeleteTables = [
            'users',
            'cases',
            'suspects',
            'evidence',
            'reports',
            'locations'
        ];

        foreach ($softDeleteTables as $table) {
            $this->assertTrue(Schema::hasColumn($table, 'deleted_at'));
        }

        // Test non-soft delete tables
        $nonSoftDeleteTables = [
            'drug_types',
            'case_suspects',
            'case_locations',
            'evidence_histories',
            'report_followups',
            'case_status_logs'
        ];

        foreach ($nonSoftDeleteTables as $table) {
            $this->assertFalse(Schema::hasColumn($table, 'deleted_at'));
        }
    }

    /** @test */
    public function it_has_correct_timestamps()
    {
        // Test timestamps
        $timestampTables = [
            'users',
            'cases',
            'suspects',
            'evidence',
            'reports',
            'locations',
            'drug_types',
            'case_suspects',
            'case_locations',
            'evidence_histories',
            'report_followups',
            'case_status_logs'
        ];

        foreach ($timestampTables as $table) {
            $this->assertTrue(Schema::hasColumn($table, 'created_at'));
            $this->assertTrue(Schema::hasColumn($table, 'updated_at'));
        }
    }
}
