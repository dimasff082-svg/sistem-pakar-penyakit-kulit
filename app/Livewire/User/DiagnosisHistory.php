<?php

declare(strict_types=1);

namespace App\Livewire\User;

use App\Enums\DiagnosisStatus;
use App\Models\Diagnosis;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DiagnosisHistory extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public string $dateFilter = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedDateFilter(): void
    {
        $this->resetPage();
    }

    public function deleteDiagnosis(int $id): void
    {
        $diagnosis = Diagnosis::where('user_id', Auth::id())->findOrFail($id);
        Gate::authorize('delete', $diagnosis);

        $diagnosis->delete();

        session()->flash('success', 'Riwayat diagnosis berhasil dihapus.');
    }

    public function render(): View
    {
        $user = Auth::user();

        $query = Diagnosis::query()
            ->where('user_id', $user?->id)
            ->latest();

        if ($this->statusFilter !== '' && in_array($this->statusFilter, array_column(DiagnosisStatus::cases(), 'value'), true)) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->dateFilter !== '') {
            $query->whereDate('created_at', $this->dateFilter);
        }

        $diagnoses = $query->paginate(10);

        return view('livewire.user.diagnosis-history', [
            'diagnoses' => $diagnoses,
            'statuses' => DiagnosisStatus::cases(),
        ]);
    }
}
