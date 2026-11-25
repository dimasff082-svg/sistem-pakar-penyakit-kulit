<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\Admin\UserManager;
use App\Models\User;
use Database\Seeders\JournalKnowledgeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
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
            'email' => 'admin@dermacare.test',
            'password' => bcrypt('AdminPassword123!'),
            'role' => Role::AdminPakar,
        ]);

        $this->user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => bcrypt('UserPassword123!'),
            'role' => Role::User,
        ]);
    }

    /**
     * Regular user cannot access /admin/pengguna
     */
    public function test_regular_user_cannot_access_user_management(): void
    {
        $response = $this->actingAs($this->user)->get('/admin/pengguna');
        $response->assertForbidden();
    }

    /**
     * Admin can view user management page
     */
    public function test_admin_can_access_user_management(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/pengguna');
        $response->assertOk();
        $response->assertSee('Pengelolaan Pengguna');
    }

    /**
     * Admin can create a new user via UserManager Livewire component
     */
    public function test_admin_can_create_new_user(): void
    {
        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->set('create_name', 'Dokter Baru')
            ->set('create_email', 'dokter.baru@dermacare.test')
            ->set('create_password', 'NewDoctorPass123!')
            ->set('create_role', 'ADMIN_PAKAR')
            ->call('createUser')
            ->assertHasNoErrors();

        $newUser = User::where('email', 'dokter.baru@dermacare.test')->first();
        $this->assertNotNull($newUser);
        $this->assertSame(Role::AdminPakar, $newUser->role);
        $this->assertTrue(Hash::check('NewDoctorPass123!', $newUser->password));
    }

    /**
     * Admin can update user role
     */
    public function test_admin_can_update_user_role(): void
    {
        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->set('selectedUserId', $this->user->id)
            ->set('selectedUserRole', 'ADMIN_PAKAR')
            ->call('updateRole')
            ->assertHasNoErrors();

        $this->assertSame(Role::AdminPakar, $this->user->fresh()->role);
    }

    /**
     * Admin cannot demote themselves
     */
    public function test_admin_cannot_demote_themselves(): void
    {
        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->set('selectedUserId', $this->admin->id)
            ->set('selectedUserRole', 'USER')
            ->call('updateRole')
            ->assertHasErrors(['selectedUserRole']);

        $this->assertSame(Role::AdminPakar, $this->admin->fresh()->role);
    }

    /**
     * Admin can reset a user password
     */
    public function test_admin_can_reset_user_password(): void
    {
        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->set('passwordUserId', $this->user->id)
            ->set('new_password', 'BrandNewPassword123!')
            ->call('resetPassword')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('BrandNewPassword123!', $this->user->fresh()->password));
    }

    /**
     * Admin can delete a user (but cannot delete self)
     */
    public function test_admin_can_delete_user_and_cannot_delete_self(): void
    {
        // Admin deletes another user
        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->call('deleteUser', $this->user->id);

        $this->assertDatabaseMissing('users', ['id' => $this->user->id]);

        // Admin attempts to delete self
        Livewire::actingAs($this->admin)
            ->test(UserManager::class)
            ->call('deleteUser', $this->admin->id);

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }
}
