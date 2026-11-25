<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CareGuideStatus;
use App\Enums\Role;
use App\Models\CareGuide;
use App\Models\Disease;
use App\Models\User;
use App\Services\ExpertSystem\CareGuidePublicationService;
use App\Services\ExpertSystem\DiagnosisService;
use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CareGuidePublishingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private CareGuidePublicationService $pubService;
    private DiagnosisService $diagnosisService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JournalKnowledgeSeeder::class);

        $this->admin = User::create([
            'name' => 'Dr. Admin Pakar',
            'email' => 'admin@dermacare.test',
            'password' => bcrypt('password123'),
            'role' => Role::AdminPakar,
        ]);

        $this->user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);

        $this->pubService = app(CareGuidePublicationService::class);
        $this->diagnosisService = app(DiagnosisService::class);
    }

    /**
     * CARE-01: Panduan status DRAFT -> tidak tampil untuk USER
     */
    public function test_care01_draft_care_guide_does_not_appear_to_user(): void
    {
        // P01 (Cacar) has care guide in DRAFT status from seeder
        $diseaseP01 = Disease::where('code', 'P01')->firstOrFail();
        $draftGuide = CareGuide::where('disease_id', $diseaseP01->id)->firstOrFail();
        $this->assertSame(CareGuideStatus::Draft, $draftGuide->status);

        // Run diagnosis for Cacar
        $diagnosis = $this->diagnosisService->process(
            $this->user,
            ['G22', 'G27', 'G32', 'G37']
        );

        $response = $this->actingAs($this->user)->get("/diagnosis/{$diagnosis->id}/hasil");
        $response->assertOk();
        $response->assertSee('Panduan Edukasi Belum Tersedia / Menunggu Validasi Klinis');
        $response->assertDontSee($draftGuide->title);
    }

    /**
     * CARE-02: Panduan APPROVED tanpa published -> tidak tampil untuk USER
     */
    public function test_care02_approved_but_unpublished_care_guide_does_not_appear(): void
    {
        $diseaseP02 = Disease::where('code', 'P02')->firstOrFail();
        $guide = CareGuide::where('disease_id', $diseaseP02->id)->firstOrFail();

        // Admin records approval, setting status to APPROVED (not yet PUBLISHED)
        $this->pubService->approve(
            $guide,
            $this->admin,
            'dr. Sarah Sp.D.V.E',
            'Dokter Spesialis Kulit',
            '2026-11-20',
            'Dokumen No: DTL-2026-001'
        );

        $this->assertSame(CareGuideStatus::Approved, $guide->fresh()->status);

        // User diagnoses Kudis (G21, G26, G24, G31, G36)
        $diagnosis = $this->diagnosisService->process(
            $this->user,
            ['G21', 'G26', 'G24', 'G31', 'G36']
        );

        $response = $this->actingAs($this->user)->get("/diagnosis/{$diagnosis->id}/hasil");
        $response->assertOk();
        // Since it's not yet published, the user sees fallback notice
        $response->assertSee('Panduan Edukasi Belum Tersedia / Menunggu Validasi Klinis');
        $response->assertDontSee('Telah divalidasi oleh: dr. Sarah Sp.D.V.E');
    }

    /**
     * CARE-03: Publish tanpa bukti reviewer medis -> Ditolak dengan ValidationException
     */
    public function test_care03_publish_without_medical_reviewer_is_rejected(): void
    {
        $diseaseP03 = Disease::where('code', 'P03')->firstOrFail();
        $guide = CareGuide::where('disease_id', $diseaseP03->id)->firstOrFail();

        // Attempting to publish without reviewer details
        $this->expectException(ValidationException::class);
        $this->pubService->publish($guide, $this->admin);
    }

    /**
     * CARE-04: Panduan PUBLISHED -> Tampil dengan sumber dan tanggal review
     */
    public function test_care04_published_care_guide_appears_to_user_with_reviewer_details(): void
    {
        $diseaseP05 = Disease::where('code', 'P05')->firstOrFail();
        $guide = CareGuide::where('disease_id', $diseaseP05->id)->firstOrFail();

        // 1. Approve with medical reviewer
        $this->pubService->approve(
            $guide,
            $this->admin,
            'dr. Budi Santoso, Sp.D.V.E',
            'Spesialis Dermatologi dan Venereologi',
            '2026-11-20',
            'Berkas Telaah Medis No: 882/KLINIK/2026'
        );

        // 2. Publish
        $this->pubService->publish($guide, $this->admin);
        $this->assertSame(CareGuideStatus::Published, $guide->fresh()->status);

        // 3. User diagnoses Bisul (G20, G25, G30, G35)
        $diagnosis = $this->diagnosisService->process(
            $this->user,
            ['G20', 'G25', 'G30', 'G35']
        );

        $response = $this->actingAs($this->user)->get("/diagnosis/{$diagnosis->id}/hasil");
        $response->assertOk();
        $response->assertSee('dr. Budi Santoso, Sp.D.V.E');
        $response->assertSee('Spesialis Dermatologi dan Venereologi');
        $response->assertSee($guide->title);
    }
}
