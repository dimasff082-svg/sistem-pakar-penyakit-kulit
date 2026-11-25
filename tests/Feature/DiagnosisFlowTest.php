<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DiagnosisStatus;
use App\Enums\Role;
use App\Models\Diagnosis;
use App\Models\User;
use App\Services\ExpertSystem\DiagnosisService;
use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DiagnosisFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private DiagnosisService $diagnosisService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JournalKnowledgeSeeder::class);

        $this->user = User::create([
            'name' => 'Jane Patient',
            'email' => 'jane@example.com',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);

        $this->diagnosisService = app(DiagnosisService::class);
    }

    /**
     * Test successful diagnosis creation and result view
     */
    public function test_user_can_perform_diagnosis_and_view_results(): void
    {
        // G22, G27, G32, G37 -> Cacar (R01 / P01)
        $diagnosis = $this->diagnosisService->process(
            $this->user,
            ['G22', 'G27', 'G32', 'G37'],
            'token-uuid-1'
        );

        $this->assertInstanceOf(Diagnosis::class, $diagnosis);
        $this->assertSame(DiagnosisStatus::MatchSingle, $diagnosis->status);

        $response = $this->actingAs($this->user)->get("/diagnosis/{$diagnosis->id}/hasil");
        $response->assertOk();
        $response->assertSee('Cacar');
        $response->assertSee('Aturan R01');
        $response->assertSee('G22 AND G27 AND G32 AND G37');
    }

    /**
     * RES-01: Hasil tersimpan dan snapshot konsisten
     */
    public function test_res01_snapshot_consistency_after_persistence(): void
    {
        $diagnosis = $this->diagnosisService->process(
            $this->user,
            ['G20', 'G25', 'G30', 'G35'], // Bisul (R05 / P05)
            'token-bisul'
        );

        $reloaded = Diagnosis::findOrFail($diagnosis->id);

        $this->assertSame('MATCH_SINGLE', $reloaded->result_snapshot_json['status']);
        $this->assertSame('Bisul', $reloaded->result_snapshot_json['matched_rules'][0]['disease_name']);
        $this->assertSame(['G20', 'G25', 'G30', 'G35'], $reloaded->result_snapshot_json['matched_rules'][0]['required_symptoms']);
        $this->assertSame('journal-2025-v1', $reloaded->result_snapshot_json['knowledge_version']);
    }

    /**
     * RES-02: NO_MATCH tidak menampilkan penyakit spesifik palsu atau persentase palsu
     */
    public function test_res02_no_match_produces_no_false_disease(): void
    {
        $diagnosis = $this->diagnosisService->process(
            $this->user,
            ['G22', 'G23'], // Incomplete
            'token-no-match'
        );

        $this->assertSame(DiagnosisStatus::NoMatch, $diagnosis->status);
        $this->assertEmpty($diagnosis->result_snapshot_json['matched_rules']);
        $this->assertEmpty($diagnosis->result_snapshot_json['matched_diseases']);

        $response = $this->actingAs($this->user)->get("/diagnosis/{$diagnosis->id}/hasil");
        $response->assertOk();
        $response->assertSee('Tidak Ditemukan Indikasi Sesuai Aturan Jurnal');
        $response->assertDontSee('Cacar');
        $response->assertDontSee('Kudis');
        $response->assertDontSee('Bisul');
    }

    /**
     * Idempotency token prevents duplicate records on double click
     */
    public function test_idempotency_token_prevents_duplicate_records(): void
    {
        $first = $this->diagnosisService->process(
            $this->user,
            ['G23', 'G28', 'G33'], // Panu
            'duplicate-check-token'
        );

        $second = $this->diagnosisService->process(
            $this->user,
            ['G23', 'G28', 'G33'],
            'duplicate-check-token'
        );

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, Diagnosis::where('idempotency_token', 'duplicate-check-token')->count());
    }

    /**
     * Rejecting invalid / non-existent symptom codes
     */
    public function test_invalid_symptom_code_throws_validation_exception(): void
    {
        $this->expectException(ValidationException::class);

        $this->diagnosisService->process(
            $this->user,
            ['G99', 'G22'],
            'token-invalid'
        );
    }
}
