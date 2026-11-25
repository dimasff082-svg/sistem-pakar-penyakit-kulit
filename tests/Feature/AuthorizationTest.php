<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DiagnosisStatus;
use App\Enums\Role;
use App\Models\Diagnosis;
use App\Models\KnowledgeVersion;
use App\Models\User;
use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JournalKnowledgeSeeder::class);
    }

    /**
     * AUTH-03: USER membuka /admin -> 403 Forbidden
     */
    public function test_auth03_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);

        $response = $this->actingAs($user)->get('/admin');
        $response->assertForbidden();

        $responseDiseases = $this->actingAs($user)->get('/admin/penyakit');
        $responseDiseases->assertForbidden();

        $responseCareGuides = $this->actingAs($user)->get('/admin/penanganan');
        $responseCareGuides->assertForbidden();
    }

    /**
     * Admin/Pakar can access admin pages
     */
    public function test_admin_pakar_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Dr. Admin Pakar',
            'email' => 'admin@dermacare.test',
            'password' => bcrypt('AdminSecret123!'),
            'role' => Role::AdminPakar,
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertOk();
        $response->assertSee('Dashboard Pakar');

        $responseDiseases = $this->actingAs($admin)->get('/admin/penyakit');
        $responseDiseases->assertOk();
        $responseDiseases->assertSee('Data 5 Penyakit Kulit');
    }

    /**
     * AUTH-04: USER membuka diagnosis milik akun lain -> 403 Forbidden
     */
    public function test_auth04_user_cannot_view_another_users_diagnosis(): void
    {
        $userA = User::create([
            'name' => 'User A',
            'email' => 'usera@example.com',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);

        $userB = User::create([
            'name' => 'User B',
            'email' => 'userb@example.com',
            'password' => bcrypt('password123'),
            'role' => Role::User,
        ]);

        $version = KnowledgeVersion::where('is_baseline', true)->firstOrFail();

        $diagnosisUserA = Diagnosis::create([
            'user_id' => $userA->id,
            'knowledge_version_id' => $version->id,
            'status' => DiagnosisStatus::MatchSingle,
            'input_snapshot_json' => ['selected_symptom_codes' => ['G22', 'G27', 'G32', 'G37']],
            'result_snapshot_json' => ['status' => 'MATCH_SINGLE', 'knowledge_version' => $version->version_code],
        ]);

        // User B attempts to access User A's diagnosis result
        $response = $this->actingAs($userB)->get("/diagnosis/{$diagnosisUserA->id}/hasil");
        $response->assertForbidden();

        // User A accessing own diagnosis succeeds
        $responseOwner = $this->actingAs($userA)->get("/diagnosis/{$diagnosisUserA->id}/hasil");
        $responseOwner->assertOk();
    }

    /**
     * Test user:create-admin artisan command
     */
    public function test_artisan_user_create_admin_command(): void
    {
        $this->artisan('user:create-admin', [
            'email' => 'pakar.kulit@example.com',
            '--name' => 'dr. Pakar Dermatologi',
            '--password' => 'SecurePass123!',
        ])->assertSuccessful();

        $admin = User::where('email', 'pakar.kulit@example.com')->first();
        $this->assertNotNull($admin);
        $this->assertSame(Role::AdminPakar, $admin->role);
        $this->assertTrue($admin->isAdminPakar());
    }
}
