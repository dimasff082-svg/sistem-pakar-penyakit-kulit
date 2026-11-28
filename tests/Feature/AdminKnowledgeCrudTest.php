<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\CareGuideStatus;
use App\Enums\DiagnosisStatus;
use App\Enums\Role;
use App\Livewire\Admin\CareGuideManager;
use App\Livewire\Admin\DiseaseManager;
use App\Livewire\Admin\RuleManager;
use App\Livewire\Admin\SymptomManager;
use App\Livewire\Admin\UserDiagnosisHistory;
use App\Models\CareGuide;
use App\Models\Diagnosis;
use App\Models\Disease;
use App\Models\KnowledgeVersion;
use App\Models\Rule;
use App\Models\Symptom;
use App\Models\User;
use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminKnowledgeCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JournalKnowledgeSeeder::class);

        $this->admin = User::create([
            'name' => 'Dr. Admin Pakar',
            'email' => 'admin.pakar@dermacare.test',
            'password' => bcrypt('password123'),
            'role' => Role::AdminPakar,
        ]);

        $this->user = User::create([
            'name' => 'Budi Pasien',
            'email' => 'budi@pasien.test',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);
    }

    /**
     * Test admin can view and CRUD diseases
     */
    public function test_admin_can_crud_disease(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/penyakit');
        $response->assertOk();
        $response->assertSee('Data 5 Penyakit Kulit');
        $response->assertSee('Tambah Penyakit');

        // Livewire CRUD
        Livewire::test(DiseaseManager::class)
            ->set('create_code', 'P06')
            ->set('create_original_number', 6)
            ->set('create_name', 'Dermatitis Numularis')
            ->set('create_description', 'Bercak koin merah gatal')
            ->call('createDisease')
            ->assertHasNoErrors()
            ->assertSee('Dermatitis Numularis');

        $this->assertDatabaseHas('diseases', [
            'code' => 'P06',
            'name' => 'Dermatitis Numularis',
        ]);

        $disease = Disease::where('code', 'P06')->firstOrFail();

        // Edit
        Livewire::test(DiseaseManager::class)
            ->call('openEditModal', $disease->id)
            ->set('edit_name', 'Dermatitis Numularis Kronis')
            ->call('updateDisease')
            ->assertHasNoErrors();

        $this->assertSame('Dermatitis Numularis Kronis', $disease->fresh()->name);

        // Delete
        Livewire::test(DiseaseManager::class)
            ->call('openDeleteModal', $disease->id)
            ->call('deleteDisease')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('diseases', ['id' => $disease->id]);
    }

    /**
     * Test admin can view and CRUD symptoms
     */
    public function test_admin_can_crud_symptom(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/gejala');
        $response->assertOk();
        $response->assertSee('Data Gejala Penyakit Kulit');
        $response->assertSee('Tambah Gejala');

        // Create
        Livewire::test(SymptomManager::class)
            ->set('create_code', 'G39')
            ->set('create_original_number', 39)
            ->set('create_description', 'Rasa perih menyengat pada kulit kepala')
            ->call('createSymptom')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('symptoms', [
            'code' => 'G39',
            'original_number' => 39,
        ]);

        $symptom = Symptom::where('code', 'G39')->firstOrFail();

        // Edit
        Livewire::test(SymptomManager::class)
            ->call('openEditModal', $symptom->id)
            ->set('edit_description', 'Rasa perih terbakar hebat pada area kulit')
            ->call('updateSymptom')
            ->assertHasNoErrors();

        $this->assertSame('Rasa perih terbakar hebat pada area kulit', $symptom->fresh()->description);

        // Delete
        Livewire::test(SymptomManager::class)
            ->call('openDeleteModal', $symptom->id)
            ->call('deleteSymptom')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('symptoms', ['id' => $symptom->id]);
    }

    /**
     * Test admin can view and CRUD rules with symptom conditions
     */
    public function test_admin_can_crud_rule(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/aturan');
        $response->assertOk();
        $response->assertSee('Basis Aturan Inferensi');
        $response->assertSee('Tambah Basis Aturan');

        $disease = Disease::where('code', 'P01')->firstOrFail();
        $symptoms = Symptom::take(3)->get();
        $symptomIds = $symptoms->pluck('id')->all();

        // Create
        Livewire::test(RuleManager::class)
            ->set('create_code', 'R06')
            ->set('create_disease_id', $disease->id)
            ->set('create_is_active', true)
            ->set('create_symptom_ids', $symptomIds)
            ->call('createRule')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('rules', [
            'code' => 'R06',
            'disease_id' => $disease->id,
        ]);

        $rule = Rule::where('code', 'R06')->firstOrFail();
        $this->assertCount(3, $rule->symptoms);

        // Edit
        $firstSymptomId = [(string) $symptomIds[0]];
        Livewire::test(RuleManager::class)
            ->call('openEditModal', $rule->id)
            ->set('edit_symptom_ids', $firstSymptomId)
            ->call('updateRule')
            ->assertHasNoErrors();

        $this->assertCount(1, $rule->fresh()->symptoms);

        // Delete
        Livewire::test(RuleManager::class)
            ->call('openDeleteModal', $rule->id)
            ->call('deleteRule')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('rules', ['id' => $rule->id]);
    }

    /**
     * Test admin can view care guides in table format and perform CRUD
     */
    public function test_admin_can_crud_care_guides_in_table(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/penanganan');
        $response->assertOk();
        $response->assertSee('Solusi Penanganan');
        $response->assertSee('Tambah Solusi Penanganan');

        $disease = Disease::where('code', 'P01')->firstOrFail();

        // Create new draft
        Livewire::test(CareGuideManager::class)
            ->set('create_disease_id', $disease->id)
            ->set('create_version', 2)
            ->set('create_title', 'Panduan Komprehensif Cacar Klinis v2')
            ->set('create_summary', 'Ringkasan panduan edukasi penanganan awal')
            ->set('create_first_aid_steps_text', "Kompres dingin\nMinum air putih cukup")
            ->set('create_avoid_steps_text', "Jangan digaruk\nHindari mandi air panas")
            ->set('create_seek_care_guidance', 'Periksa jika demam > 39C')
            ->set('create_emergency_notice', 'Waspada bila sesak napas')
            ->call('createGuide')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('care_guides', [
            'title' => 'Panduan Komprehensif Cacar Klinis v2',
            'version' => 2,
            'status' => CareGuideStatus::Draft->value,
        ]);

        $guide = CareGuide::where('title', 'Panduan Komprehensif Cacar Klinis v2')->firstOrFail();

        // Edit
        Livewire::test(CareGuideManager::class)
            ->call('openEditModal', $guide->id)
            ->set('edit_summary', 'Ringkasan yang diperbarui secara klinis')
            ->call('updateGuide')
            ->assertHasNoErrors();

        $this->assertSame('Ringkasan yang diperbarui secara klinis', $guide->fresh()->summary);

        // Delete
        Livewire::test(CareGuideManager::class)
            ->call('openDeleteModal', $guide->id)
            ->call('deleteGuide')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('care_guides', ['id' => $guide->id]);
    }

    /**
     * Test admin can view registered user diagnosis history and record details
     */
    public function test_admin_can_view_user_diagnosis_history(): void
    {
        $this->actingAs($this->admin);

        $activeVersion = KnowledgeVersion::firstOrFail();

        // Create a diagnosis record for Budi Pasien
        $diagnosis = Diagnosis::create([
            'user_id' => $this->user->id,
            'knowledge_version_id' => $activeVersion->id,
            'status' => DiagnosisStatus::MatchSingle,
            'input_snapshot_json' => [
                'selected_symptom_codes' => ['G22', 'G27', 'G32', 'G37'],
                'selected_symptoms' => [
                    ['code' => 'G22', 'description' => 'Bintik merah kecil mirip jerawat'],
                    ['code' => 'G27', 'description' => 'Gatal ringan hingga sedang'],
                    ['code' => 'G32', 'description' => 'Lenting berisi cairan bening'],
                    ['code' => 'G37', 'description' => 'Kulit kemerahan di sekitar lenting'],
                ],
            ],
            'result_snapshot_json' => [
                'status' => 'MATCH_SINGLE',
                'matched_diseases' => [
                    [
                        'code' => 'P01',
                        'name' => 'Cacar',
                        'description' => 'Infeksi virus yang menyebabkan ruam lenting gatal',
                        'matched_rule_code' => 'R01',
                    ],
                ],
                'knowledge_version' => 'journal-2025-v1',
            ],
        ]);

        $response = $this->get('/admin/riwayat-diagnosis');
        $response->assertOk();
        $response->assertSee('Riwayat Diagnosis Pengguna');
        $response->assertSee('Budi Pasien');
        $response->assertSee('budi@pasien.test');
        $response->assertSee('Cacar (P01)');

        // Test Livewire component search & detail modal
        Livewire::test(UserDiagnosisHistory::class)
            ->assertSee('Budi Pasien')
            ->call('openDetailModal', $diagnosis->id)
            ->assertSet('showDetailModal', true)
            ->assertSee('Lembar Rekam Hasil Konsultasi Pasien')
            ->call('closeDetailModal')
            ->assertSet('showDetailModal', false);

        // Delete diagnosis history
        Livewire::test(UserDiagnosisHistory::class)
            ->call('openDeleteModal', $diagnosis->id)
            ->call('deleteDiagnosis')
            ->assertHasNoErrors();

        $this->assertSoftDeleted('diagnoses', ['id' => $diagnosis->id]);
    }

    /**
     * Test regular user cannot access any admin knowledge management or diagnosis history routes
     */
    public function test_regular_user_cannot_access_admin_knowledge_routes(): void
    {
        $this->actingAs($this->user);

        $this->get('/admin/penyakit')->assertForbidden();
        $this->get('/admin/gejala')->assertForbidden();
        $this->get('/admin/aturan')->assertForbidden();
        $this->get('/admin/penanganan')->assertForbidden();
        $this->get('/admin/riwayat-diagnosis')->assertForbidden();
    }
}
