<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CareGuideStatus;
use App\Enums\Role;
use App\Models\CareGuide;
use App\Models\Disease;
use App\Models\User;
use App\Services\ExpertSystem\DiagnosisService;
use Database\Seeders\DiseaseSolutionSeeder;
use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiseaseSolutionSeederTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(JournalKnowledgeSeeder::class);
        $this->seed(DiseaseSolutionSeeder::class);

        $this->user = User::create([
            'name' => 'Pasien Pengguna',
            'email' => 'pasien@dermacare.test',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);
    }

    /**
     * Test all 5 disease solutions are seeded and published with exact user steps
     */
    public function test_all_five_disease_solutions_are_seeded_with_exact_steps(): void
    {
        // 1. Cacar (P01)
        $cacar = Disease::where('code', 'P01')->firstOrFail();
        $cacarGuide = CareGuide::where('disease_id', $cacar->id)->firstOrFail();
        $this->assertSame(CareGuideStatus::Published, $cacarGuide->status);
        $this->assertSame([
            'Kompres dingin',
            'Kenakan sarung tangan',
            'Tinggal dalam rumah',
            'Istirahat yang cukup',
            'Menjaga kebersihan',
        ], $cacarGuide->first_aid_steps);

        // 2. Kudis (P02)
        $kudis = Disease::where('code', 'P02')->firstOrFail();
        $kudisGuide = CareGuide::where('disease_id', $kudis->id)->firstOrFail();
        $this->assertSame(CareGuideStatus::Published, $kudisGuide->status);
        $this->assertSame([
            'Menjaga kesehatan pribadi',
            'Jaga kebersihan lingkungan',
        ], $kudisGuide->first_aid_steps);

        // 3. Panu (P03)
        $panu = Disease::where('code', 'P03')->firstOrFail();
        $panuGuide = CareGuide::where('disease_id', $panu->id)->firstOrFail();
        $this->assertSame(CareGuideStatus::Published, $panuGuide->status);
        $this->assertSame([
            'Mengeringkan tubuh dan rajin melap keringat',
            'Tidak berbagi barang pribadi',
            'Menggunakan alas kaki kalu berjalan',
            'Membilas tubuh dengan sabun antiseptik setelah selesai berenang',
        ], $panuGuide->first_aid_steps);

        // 4. Kutu air (P04)
        $kutuAir = Disease::where('code', 'P04')->firstOrFail();
        $kutuAirGuide = CareGuide::where('disease_id', $kutuAir->id)->firstOrFail();
        $this->assertSame(CareGuideStatus::Published, $kutuAirGuide->status);
        $this->assertSame([
            'Tetap Menjaga kaki dan sela kaki agar selalu kering',
            'Saat berapada di kamar mandi, kolam renang selalu menggunakan sendal.',
            'Kaus kaki diganti sekali sehari',
        ], $kutuAirGuide->first_aid_steps);

        // 5. Bisul (P05)
        $bisul = Disease::where('code', 'P05')->firstOrFail();
        $bisulGuide = CareGuide::where('disease_id', $bisul->id)->firstOrFail();
        $this->assertSame(CareGuideStatus::Published, $bisulGuide->status);
        $this->assertCount(4, $bisulGuide->first_aid_steps);
        $this->assertStringContainsString('Mengompres bisul dengan air hangat', $bisulGuide->first_aid_steps[0]);
        $this->assertStringContainsString('membungkus bisul yang pecah dengan kain kasa steril', $bisulGuide->first_aid_steps[1]);
        $this->assertStringContainsString('Gantilah perban sesering mungkin', $bisulGuide->first_aid_steps[2]);
        $this->assertStringContainsString('Cucilah tangan menggunakan sabun', $bisulGuide->first_aid_steps[3]);
    }

    /**
     * Test diagnosis result page displays the published solution steps to patient
     */
    public function test_diagnosis_result_page_displays_solutions_to_patient(): void
    {
        $service = app(DiagnosisService::class);

        // Diagnose Panu (G23, G28, G33)
        $diagnosis = $service->process($this->user, ['G23', 'G28', 'G33']);

        $response = $this->actingAs($this->user)->get("/diagnosis/{$diagnosis->id}/hasil");
        $response->assertOk();
        $response->assertSee('Indikasi: Panu');
        $response->assertSee('Mengeringkan tubuh dan rajin melap keringat');
        $response->assertSee('Tidak berbagi barang pribadi');
        $response->assertSee('Membilas tubuh dengan sabun antiseptik setelah selesai berenang');
    }

    /**
     * Test public diseases page displays the published solution steps
     */
    public function test_public_diseases_page_displays_solutions(): void
    {
        $response = $this->get('/penyakit');
        $response->assertOk();
        $response->assertSee('Langkah Penanganan Awal yang Dianjurkan:');
        $response->assertSee('Kompres dingin');
        $response->assertSee('Kenakan sarung tangan');
        $response->assertSee('Menjaga kesehatan pribadi');
        $response->assertSee('Jaga kebersihan lingkungan');
    }
}
