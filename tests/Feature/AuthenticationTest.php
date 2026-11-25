<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * AUTH-01: Pengunjung membuka /diagnosis -> Redirect login
     */
    public function test_auth01_guest_is_redirected_to_login_from_diagnosis(): void
    {
        $response = $this->get('/diagnosis');
        $response->assertRedirect('/login');
    }

    /**
     * AUTH-02: Registrasi memakai role admin di payload -> Ditolak/diabaikan; tetap USER
     */
    public function test_auth02_registration_payload_cannot_grant_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'role' => 'ADMIN_PAKAR', // Malicious payload attempting escalation
            'agree_terms' => '1',
            'agree_medical_disclaimer' => '1',
        ]);

        $response->assertRedirect('/diagnosis');

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'role' => 'USER',
        ]);

        $user = User::where('email', 'john@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(Role::User, $user->role);
        $this->assertFalse($user->isAdminPakar());
    }

    /**
     * AUTH-05: Password salah berulang memicu rate limit
     */
    public function test_auth05_repeated_failed_logins_trigger_rate_limiter(): void
    {
        User::create([
            'name' => 'Target User',
            'email' => 'victim@example.com',
            'password' => bcrypt('correct-password'),
            'role' => Role::User,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'victim@example.com',
                'password' => 'wrong-password',
            ]);
        }

        // The 6th attempt should fail with rate limit error message
        $response = $this->post('/login', [
            'email' => 'victim@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', $errors[0]);
    }
}
