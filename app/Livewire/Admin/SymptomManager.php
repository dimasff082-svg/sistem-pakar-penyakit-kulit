<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\KnowledgeVersion;
use App\Models\Symptom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class SymptomManager extends Component
{
    use WithPagination;

    public string $search = '';

    // Create Modal
    public bool $showCreateModal = false;
    public string $create_code = '';
    public int|string $create_original_number = '';
    public string $create_description = '';

    // Edit Modal
    public bool $showEditModal = false;
    public ?int $selectedSymptomId = null;
    public string $edit_code = '';
    public int|string $edit_original_number = '';
    public string $edit_description = '';

    // Detail Modal
    public bool $showDetailModal = false;
    public ?Symptom $detailSymptom = null;

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deleteSymptomId = null;
    public string $deleteSymptomDescription = '';
    public int $deleteRuleCount = 0;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['create_code', 'create_original_number', 'create_description']);

        $latest = Symptom::orderBy('id', 'desc')->first();
        $nextNum = $latest ? $latest->original_number + 1 : 20;
        $this->create_original_number = $nextNum;
        $this->create_code = 'G' . $nextNum;

        $this->showCreateModal = true;
        $this->resetErrorBag();
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetErrorBag();
    }

    public function createSymptom(): void
    {
        $activeVersion = KnowledgeVersion::where('is_baseline', true)->first() ?? KnowledgeVersion::first();
        if (!$activeVersion) {
            session()->flash('error', 'Versi basis pengetahuan aktif tidak ditemukan.');
            return;
        }

        $this->validate([
            'create_code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('symptoms', 'code')->where('knowledge_version_id', $activeVersion->id),
            ],
            'create_original_number' => ['required', 'integer', 'min:1'],
            'create_description' => ['required', 'string'],
        ], [
            'create_code.required' => 'Kode gejala wajib diisi (misal: G39).',
            'create_code.unique' => 'Kode gejala ini sudah terdaftar.',
            'create_original_number.required' => 'Nomor urut gejala wajib diisi.',
            'create_description.required' => 'Deskripsi gejala klinis wajib diisi.',
        ]);

        $symptom = Symptom::create([
            'knowledge_version_id' => $activeVersion->id,
            'code' => strtoupper(trim($this->create_code)),
            'original_number' => (int) $this->create_original_number,
            'description' => trim($this->create_description),
        ]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_CREATE_SYMPTOM',
            'entity' => Symptom::class,
            'entity_id' => (string) $symptom->id,
            'after_json' => $symptom->toArray(),
            'reason' => "Penambahan data gejala klinis baru: {$symptom->code} - {$symptom->description}",
        ]);

        session()->flash('success', "Gejala {$symptom->code} berhasil ditambahkan.");
        $this->closeCreateModal();
    }

    public function openEditModal(int $id): void
    {
        $symptom = Symptom::findOrFail($id);
        $this->selectedSymptomId = $symptom->id;
        $this->edit_code = $symptom->code;
        $this->edit_original_number = $symptom->original_number;
        $this->edit_description = $symptom->description;
        $this->showEditModal = true;
        $this->resetErrorBag();
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->selectedSymptomId = null;
        $this->resetErrorBag();
    }

    public function updateSymptom(): void
    {
        $symptom = Symptom::findOrFail($this->selectedSymptomId);
        $activeVersion = $symptom->knowledge_version_id;

        $this->validate([
            'edit_code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('symptoms', 'code')
                    ->where('knowledge_version_id', $activeVersion)
                    ->ignore($symptom->id),
            ],
            'edit_original_number' => ['required', 'integer', 'min:1'],
            'edit_description' => ['required', 'string'],
        ], [
            'edit_code.required' => 'Kode gejala wajib diisi.',
            'edit_code.unique' => 'Kode gejala sudah terpakai.',
            'edit_description.required' => 'Deskripsi gejala klinis wajib diisi.',
        ]);

        $before = $symptom->toArray();

        $symptom->update([
            'code' => strtoupper(trim($this->edit_code)),
            'original_number' => (int) $this->edit_original_number,
            'description' => trim($this->edit_description),
        ]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_UPDATE_SYMPTOM',
            'entity' => Symptom::class,
            'entity_id' => (string) $symptom->id,
            'before_json' => $before,
            'after_json' => $symptom->fresh()->toArray(),
            'reason' => "Pembaruan data gejala klinis: {$symptom->code}",
        ]);

        session()->flash('success', "Gejala {$symptom->code} berhasil diperbarui.");
        $this->closeEditModal();
    }

    public function openDetailModal(int $id): void
    {
        $this->detailSymptom = Symptom::with(['rules.disease'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailSymptom = null;
    }

    public function openDeleteModal(int $id): void
    {
        $symptom = Symptom::withCount('rules')->findOrFail($id);
        $this->deleteSymptomId = $symptom->id;
        $this->deleteSymptomDescription = $symptom->code . ' - ' . $symptom->description;
        $this->deleteRuleCount = $symptom->rules_count;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteSymptomId = null;
    }

    public function deleteSymptom(): void
    {
        $symptom = Symptom::findOrFail($this->deleteSymptomId);
        $before = $symptom->toArray();
        $code = $symptom->code;

        $symptom->delete();

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_DELETE_SYMPTOM',
            'entity' => Symptom::class,
            'entity_id' => (string) $this->deleteSymptomId,
            'before_json' => $before,
            'reason' => "Penghapusan data gejala klinis: {$code}",
        ]);

        session()->flash('success', "Gejala {$code} berhasil dihapus dari sistem.");
        $this->closeDeleteModal();
    }

    public function render(): View
    {
        $symptoms = Symptom::with(['rules'])
            ->when($this->search, function ($query, $term): void {
                $query->where('description', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%");
            })
            ->orderBy('original_number')
            ->paginate(10);

        return view('livewire.admin.symptom-manager', [
            'symptoms' => $symptoms,
        ]);
    }
}
