<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';

    // Modal: Create User
    public bool $showCreateModal = false;
    public string $create_name = '';
    public string $create_email = '';
    public string $create_password = '';
    public string $create_role = 'USER';

    // Modal: Edit Role
    public bool $showRoleModal = false;
    public ?int $selectedUserId = null;
    public string $selectedUserRole = '';
    public string $selectedUserName = '';

    // Modal: Reset Password
    public bool $showPasswordModal = false;
    public ?int $passwordUserId = null;
    public string $passwordUserName = '';
    public string $new_password = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['create_name', 'create_email', 'create_password']);
        $this->create_role = 'USER';
        $this->showCreateModal = true;
        $this->resetErrorBag();
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetErrorBag();
    }

    public function createUser(): void
    {
        $this->validate([
            'create_name' => ['required', 'string', 'max:255'],
            'create_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'create_password' => ['required', 'string', 'min:8'],
            'create_role' => ['required', ValidationRule::in(['USER', 'ADMIN_PAKAR'])],
        ], [
            'create_name.required' => 'Nama lengkap wajib diisi.',
            'create_email.required' => 'Email wajib diisi.',
            'create_email.unique' => 'Email ini sudah terdaftar.',
            'create_password.required' => 'Kata sandi wajib diisi (minimal 8 karakter).',
            'create_password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $roleEnum = $this->create_role === 'ADMIN_PAKAR' ? Role::AdminPakar : Role::User;

        $user = User::create([
            'name' => $this->create_name,
            'email' => $this->create_email,
            'password' => Hash::make($this->create_password),
            'role' => $roleEnum,
        ]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_CREATE_USER',
            'entity' => User::class,
            'entity_id' => (string) $user->id,
            'after_json' => ['email' => $user->email, 'role' => $user->role->value],
            'reason' => "Pembuatan akun baru oleh admin untuk: {$user->email} ({$user->role->value})",
        ]);

        session()->flash('success', "Akun baru untuk {$user->name} berhasil dibuat.");
        $this->closeCreateModal();
    }

    public function openRoleModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->selectedUserId = $user->id;
        $this->selectedUserName = $user->name;
        $this->selectedUserRole = $user->role->value;
        $this->showRoleModal = true;
        $this->resetErrorBag();
    }

    public function closeRoleModal(): void
    {
        $this->showRoleModal = false;
        $this->selectedUserId = null;
        $this->resetErrorBag();
    }

    public function updateRole(): void
    {
        $currentAdmin = Auth::user();

        if ($this->selectedUserId === $currentAdmin?->id && $this->selectedUserRole !== 'ADMIN_PAKAR') {
            $this->addError('selectedUserRole', 'Anda tidak dapat menurunkan hak akses admin Anda sendiri.');
            return;
        }

        $user = User::findOrFail($this->selectedUserId);
        $beforeRole = $user->role->value;
        $newRoleEnum = $this->selectedUserRole === 'ADMIN_PAKAR' ? Role::AdminPakar : Role::User;

        $user->update(['role' => $newRoleEnum]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_CHANGE_USER_ROLE',
            'entity' => User::class,
            'entity_id' => (string) $user->id,
            'before_json' => ['role' => $beforeRole],
            'after_json' => ['role' => $newRoleEnum->value],
            'reason' => "Perubahan role pengguna {$user->email} dari {$beforeRole} menjadi {$newRoleEnum->value}",
        ]);

        session()->flash('success', "Role untuk {$user->name} berhasil diperbarui menjadi {$newRoleEnum->label()}.");
        $this->closeRoleModal();
    }

    public function openPasswordModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->passwordUserId = $user->id;
        $this->passwordUserName = $user->name;
        $this->new_password = '';
        $this->showPasswordModal = true;
        $this->resetErrorBag();
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->passwordUserId = null;
        $this->new_password = '';
        $this->resetErrorBag();
    }

    public function resetPassword(): void
    {
        $this->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ], [
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user = User::findOrFail($this->passwordUserId);
        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_RESET_PASSWORD',
            'entity' => User::class,
            'entity_id' => (string) $user->id,
            'reason' => "Admin me-reset kata sandi untuk pengguna: {$user->email}",
        ]);

        session()->flash('success', "Kata sandi untuk {$user->name} berhasil diubah.");
        $this->closePasswordModal();
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === Auth::id()) {
            session()->flash('warning', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang masuk.');
            return;
        }

        $user = User::findOrFail($userId);
        $userName = $user->name;
        $userEmail = $user->email;

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_DELETE_USER',
            'entity' => User::class,
            'entity_id' => (string) $user->id,
            'before_json' => ['email' => $userEmail, 'name' => $userName],
            'reason' => "Penghapusan akun pengguna oleh admin: {$userEmail}",
        ]);

        $user->delete();

        session()->flash('success', "Akun pengguna {$userName} ({$userEmail}) berhasil dihapus.");
    }

    public function render(): View
    {
        $query = User::withCount('diagnoses')->latest();

        if ($this->search !== '') {
            $query->where(function ($q): void {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->roleFilter !== '') {
            $query->where('role', $this->roleFilter);
        }

        $users = $query->paginate(10);

        $totalUsers = User::count();
        $totalRegular = User::where('role', Role::User)->count();
        $totalAdmin = User::where('role', Role::AdminPakar)->count();

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'totalRegular' => $totalRegular,
            'totalAdmin' => $totalAdmin,
        ]);
    }
}
