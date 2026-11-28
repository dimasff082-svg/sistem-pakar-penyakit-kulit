<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Disease;
use App\Models\KnowledgeVersion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class DiseaseManager extends Component
{
    use WithPagination;

    public string $search = '';

    // Create Modal
    public bool $showCreateModal = false;
    public string $create_code = '';
    public int|string $create_original_number = '';
    public string $create_name = '';
    public string $create_description = '';

    // Edit Modal
    public bool $showEditModal = false;
    public ?int $selectedDiseaseId = null;
    public string $edit_code = '';
    public int|string $edit_original_number = '';
    public string $edit_name = '';
    public string $edit_description = '';

    // Detail Modal
    public bool $showDetailModal = false;
    public ?Disease $detailDisease = null;

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deleteDiseaseId = null;
    public string $deleteDiseaseName = '';
    public int $deleteRuleCount = 0;
    public int $deleteGuideCount = 0;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['create_code', 'create_original_number', 'create_name', 'create_description']);
        
        // Suggest next code & original_number
        $latest = Disease::orderBy('id', 'desc')->first();
        $nextNum = $latest ? $latest->original_number + 1 : 1;
        $this->create_original_number = $nextNum;
        $this->create_code = 'P' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);

        $this->showCreateModal = true;
        $this->resetErrorBag();
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetErrorBag();
    }

    public function createDisease(): void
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
                ValidationRule::unique('diseases', 'code')->where('knowledge_version_id', $activeVersion->id),
            ],
            'create_original_number' => ['required', 'integer', 'min:1'],
            'create_name' => ['required', 'string', 'max:255'],
            'create_description' => ['nullable', 'string'],
        ], [
            'create_code.required' => 'Kode penyakit wajib diisi (misal: P06).',
            'create_code.unique' => 'Kode penyakit ini sudah terdaftar pada versi ini.',
            'create_original_number.required' => 'Nomor urut asli wajib diisi.',
            'create_name.required' => 'Nama penyakit wajib diisi.',
        ]);

        $disease = Disease::create([
            'knowledge_version_id' => $activeVersion->id,
            'code' => strtoupper(trim($this->create_code)),
            'original_number' => (int) $this->create_original_number,
            'name' => trim($this->create_name),
            'description' => trim($this->create_description) ?: null,
        ]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_CREATE_DISEASE',
            'entity' => Disease::class,
            'entity_id' => (string) $disease->id,
            'after_json' => $disease->toArray(),
            'reason' => "Penambahan data penyakit baru: {$disease->code} - {$disease->name}",
        ]);

        session()->flash('success', "Penyakit {$disease->name} ({$disease->code}) berhasil ditambahkan.");
        $this->closeCreateModal();
    }

    public function openEditModal(int $id): void
    {
        $disease = Disease::findOrFail($id);
        $this->selectedDiseaseId = $disease->id;
        $this->edit_code = $disease->code;
        $this->edit_original_number = $disease->original_number;
        $this->edit_name = $disease->name;
        $this->edit_description = $disease->description ?? '';
        $this->showEditModal = true;
        $this->resetErrorBag();
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->selectedDiseaseId = null;
        $this->resetErrorBag();
    }

    public function updateDisease(): void
    {
        $disease = Disease::findOrFail($this->selectedDiseaseId);
        $activeVersion = $disease->knowledge_version_id;

        $this->validate([
            'edit_code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('diseases', 'code')
                    ->where('knowledge_version_id', $activeVersion)
                    ->ignore($disease->id),
            ],
            'edit_original_number' => ['required', 'integer', 'min:1'],
            'edit_name' => ['required', 'string', 'max:255'],
            'edit_description' => ['nullable', 'string'],
        ], [
            'edit_code.required' => 'Kode penyakit wajib diisi.',
            'edit_code.unique' => 'Kode penyakit sudah terpakai.',
            'edit_name.required' => 'Nama penyakit wajib diisi.',
        ]);

        $before = $disease->toArray();

        $disease->update([
            'code' => strtoupper(trim($this->edit_code)),
            'original_number' => (int) $this->edit_original_number,
            'name' => trim($this->edit_name),
            'description' => trim($this->edit_description) ?: null,
        ]);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_UPDATE_DISEASE',
            'entity' => Disease::class,
            'entity_id' => (string) $disease->id,
            'before_json' => $before,
            'after_json' => $disease->fresh()->toArray(),
            'reason' => "Pembaruan data penyakit: {$disease->code} - {$disease->name}",
        ]);

        session()->flash('success', "Data penyakit {$disease->name} berhasil diperbarui.");
        $this->closeEditModal();
    }

    public function openDetailModal(int $id): void
    {
        $this->detailDisease = Disease::with(['rules.symptoms', 'careGuides'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailDisease = null;
    }

    public function openDeleteModal(int $id): void
    {
        $disease = Disease::withCount(['rules', 'careGuides'])->findOrFail($id);
        $this->deleteDiseaseId = $disease->id;
        $this->deleteDiseaseName = $disease->name . ' (' . $disease->code . ')';
        $this->deleteRuleCount = $disease->rules_count;
        $this->deleteGuideCount = $disease->care_guides_count;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteDiseaseId = null;
    }

    public function deleteDisease(): void
    {
        $disease = Disease::findOrFail($this->deleteDiseaseId);
        $before = $disease->toArray();
        $name = $disease->name;
        $code = $disease->code;

        $disease->delete();

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_DELETE_DISEASE',
            'entity' => Disease::class,
            'entity_id' => (string) $this->deleteDiseaseId,
            'before_json' => $before,
            'reason' => "Penghapusan data penyakit: {$code} - {$name}",
        ]);

        session()->flash('success', "Penyakit {$name} ({$code}) beserta relasi aturan telah berhasil dihapus.");
        $this->closeDeleteModal();
    }

    public function render(): View
    {
        $diseases = Disease::with(['rules.symptoms', 'careGuides'])
            ->when($this->search, function ($query, $term): void {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            })
            ->orderBy('original_number')
            ->paginate(10);

        return view('livewire.admin.disease-manager', [
            'diseases' => $diseases,
        ]);
    }
}
