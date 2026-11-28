<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\DiagnosisStatus;
use App\Models\AuditLog;
use App\Models\Diagnosis;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class UserDiagnosisHistory extends Component
{
    use WithPagination;

    public string $search = '';
    public string $userFilter = '';
    public string $statusFilter = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    // Detail Modal
    public bool $showDetailModal = false;
    public ?Diagnosis $detailDiagnosis = null;

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deleteDiagnosisId = null;
    public string $deleteDiagnosisInfo = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedUserFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'userFilter', 'statusFilter', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function openDetailModal(int $id): void
    {
        $this->detailDiagnosis = Diagnosis::with(['user', 'knowledgeVersion'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailDiagnosis = null;
    }

    public function openDeleteModal(int $id): void
    {
        $diag = Diagnosis::with('user')->findOrFail($id);
        $this->deleteDiagnosisId = $diag->id;
        $this->deleteDiagnosisInfo = "Kasus #{$diag->id} milik " . ($diag->user->name ?? 'Pengguna') . ' (' . $diag->created_at->format('d/m/Y H:i') . ')';
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteDiagnosisId = null;
    }

    public function deleteDiagnosis(): void
    {
        $diag = Diagnosis::findOrFail($this->deleteDiagnosisId);
        $before = $diag->toArray();
        $id = $diag->id;

        $diag->delete();

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_DELETE_DIAGNOSIS',
            'entity' => Diagnosis::class,
            'entity_id' => (string) $id,
            'before_json' => $before,
            'reason' => "Penghapusan riwayat diagnosis kasus #{$id} oleh admin",
        ]);

        session()->flash('success', "Riwayat diagnosis kasus #{$id} berhasil dihapus.");
        $this->closeDeleteModal();
    }

    public function render(): View
    {
        $query = Diagnosis::with(['user', 'knowledgeVersion'])
            ->when($this->search, function ($q, $term): void {
                $q->where(function ($sub) use ($term): void {
                    $sub->where('id', 'like', "%{$term}%")
                        ->orWhereHas('user', function ($userQ) use ($term): void {
                            $userQ->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%");
                        });
                });
            })
            ->when($this->userFilter, function ($q, $userId): void {
                $q->where('user_id', (int) $userId);
            })
            ->when($this->statusFilter, function ($q, $status): void {
                $q->where('status', $status);
            })
            ->when($this->dateFrom, function ($q, $from): void {
                $q->whereDate('created_at', '>=', $from);
            })
            ->when($this->dateTo, function ($q, $to): void {
                $q->whereDate('created_at', '<=', $to);
            })
            ->latest();

        $diagnoses = $query->paginate(12);

        // Stats calculation
        $totalCount = Diagnosis::count();
        $matchedCount = Diagnosis::whereIn('status', [DiagnosisStatus::MatchSingle, DiagnosisStatus::MatchMultiple])->count();
        $noMatchCount = Diagnosis::where('status', DiagnosisStatus::NoMatch)->count();
        $distinctUsersCount = Diagnosis::distinct('user_id')->count('user_id');

        $users = User::orderBy('name')->get();

        return view('livewire.admin.user-diagnosis-history', [
            'diagnoses' => $diagnoses,
            'totalCount' => $totalCount,
            'matchedCount' => $matchedCount,
            'noMatchCount' => $noMatchCount,
            'distinctUsersCount' => $distinctUsersCount,
            'users' => $users,
        ]);
    }
}
