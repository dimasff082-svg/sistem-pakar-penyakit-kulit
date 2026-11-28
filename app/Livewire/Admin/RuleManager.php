<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Disease;
use App\Models\KnowledgeVersion;
use App\Models\Rule;
use App\Models\Symptom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class RuleManager extends Component
{
    use WithPagination;

    public string $search = '';

    // Create Modal
    public bool $showCreateModal = false;
    public string $create_code = '';
    public int|string $create_disease_id = '';
    public bool $create_is_active = true;
    public array $create_symptom_ids = [];

    // Edit Modal
    public bool $showEditModal = false;
    public ?int $selectedRuleId = null;
    public string $edit_code = '';
    public int|string $edit_disease_id = '';
    public bool $edit_is_active = true;
    public array $edit_symptom_ids = [];

    // Detail Modal
    public bool $showDetailModal = false;
    public ?Rule $detailRule = null;

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deleteRuleId = null;
    public string $deleteRuleCode = '';
    public string $deleteDiseaseName = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['create_code', 'create_disease_id', 'create_symptom_ids']);
        $this->create_is_active = true;

        $latest = Rule::orderBy('id', 'desc')->first();
        $nextNum = $latest ? (int) filter_var($latest->code, FILTER_SANITIZE_NUMBER_INT) + 1 : 1;
        $this->create_code = 'R' . str_pad((string) $nextNum, 2, '0', STR_PAD_LEFT);

        $this->showCreateModal = true;
        $this->resetErrorBag();
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetErrorBag();
    }

    public function createRule(): void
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
                ValidationRule::unique('rules', 'code')->where('knowledge_version_id', $activeVersion->id),
            ],
            'create_disease_id' => ['required', 'exists:diseases,id'],
            'create_symptom_ids' => ['required', 'array', 'min:1'],
        ], [
            'create_code.required' => 'Kode aturan wajib diisi (misal: R06).',
            'create_code.unique' => 'Kode aturan sudah terdaftar pada versi ini.',
            'create_disease_id.required' => 'Pilih target penyakit indikasi.',
            'create_symptom_ids.required' => 'Pilih minimal satu gejala prasyarat kondisi IF.',
            'create_symptom_ids.min' => 'Pilih minimal satu gejala prasyarat kondisi IF.',
        ]);

        $rule = Rule::create([
            'knowledge_version_id' => $activeVersion->id,
            'disease_id' => (int) $this->create_disease_id,
            'code' => strtoupper(trim($this->create_code)),
            'is_active' => $this->create_is_active,
        ]);

        $syncData = [];
        foreach ($this->create_symptom_ids as $index => $symptomId) {
            $syncData[$symptomId] = [
                'operator' => 'AND',
                'sort_order' => $index + 1,
            ];
        }
        $rule->symptoms()->sync($syncData);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_CREATE_RULE',
            'entity' => Rule::class,
            'entity_id' => (string) $rule->id,
            'after_json' => [
                'rule' => $rule->toArray(),
                'symptoms' => $this->create_symptom_ids,
            ],
            'reason' => "Penambahan aturan inferensi baru: {$rule->code} dengan " . count($this->create_symptom_ids) . " gejala prasyarat",
        ]);

        session()->flash('success', "Aturan {$rule->code} berhasil ditambahkan ke basis aturan.");
        $this->closeCreateModal();
    }

    public function openEditModal(int $id): void
    {
        $rule = Rule::with('symptoms')->findOrFail($id);
        $this->selectedRuleId = $rule->id;
        $this->edit_code = $rule->code;
        $this->edit_disease_id = $rule->disease_id;
        $this->edit_is_active = $rule->is_active;
        $this->edit_symptom_ids = $rule->symptoms->pluck('id')->map(fn ($id) => (string) $id)->all();
        $this->showEditModal = true;
        $this->resetErrorBag();
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->selectedRuleId = null;
        $this->resetErrorBag();
    }

    public function updateRule(): void
    {
        $rule = Rule::findOrFail($this->selectedRuleId);
        $activeVersion = $rule->knowledge_version_id;

        $this->validate([
            'edit_code' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('rules', 'code')
                    ->where('knowledge_version_id', $activeVersion)
                    ->ignore($rule->id),
            ],
            'edit_disease_id' => ['required', 'exists:diseases,id'],
            'edit_symptom_ids' => ['required', 'array', 'min:1'],
        ], [
            'edit_code.required' => 'Kode aturan wajib diisi.',
            'edit_code.unique' => 'Kode aturan sudah terpakai.',
            'edit_disease_id.required' => 'Pilih target penyakit.',
            'edit_symptom_ids.required' => 'Pilih minimal satu gejala prasyarat.',
            'edit_symptom_ids.min' => 'Pilih minimal satu gejala prasyarat.',
        ]);

        $before = [
            'rule' => $rule->toArray(),
            'symptoms' => $rule->symptoms->pluck('id')->all(),
        ];

        $rule->update([
            'disease_id' => (int) $this->edit_disease_id,
            'code' => strtoupper(trim($this->edit_code)),
            'is_active' => $this->edit_is_active,
        ]);

        $syncData = [];
        foreach ($this->edit_symptom_ids as $index => $symptomId) {
            $syncData[$symptomId] = [
                'operator' => 'AND',
                'sort_order' => $index + 1,
            ];
        }
        $rule->symptoms()->sync($syncData);

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_UPDATE_RULE',
            'entity' => Rule::class,
            'entity_id' => (string) $rule->id,
            'before_json' => $before,
            'after_json' => [
                'rule' => $rule->fresh()->toArray(),
                'symptoms' => $this->edit_symptom_ids,
            ],
            'reason' => "Pembaruan aturan inferensi: {$rule->code}",
        ]);

        session()->flash('success', "Aturan {$rule->code} berhasil diperbarui.");
        $this->closeEditModal();
    }

    public function openDetailModal(int $id): void
    {
        $this->detailRule = Rule::with(['disease', 'symptoms'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailRule = null;
    }

    public function openDeleteModal(int $id): void
    {
        $rule = Rule::with('disease')->findOrFail($id);
        $this->deleteRuleId = $rule->id;
        $this->deleteRuleCode = $rule->code;
        $this->deleteDiseaseName = $rule->disease->name ?? '-';
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteRuleId = null;
    }

    public function deleteRule(): void
    {
        $rule = Rule::findOrFail($this->deleteRuleId);
        $before = $rule->toArray();
        $code = $rule->code;

        $rule->delete();

        AuditLog::create([
            'actor_id' => Auth::id(),
            'action' => 'ADMIN_DELETE_RULE',
            'entity' => Rule::class,
            'entity_id' => (string) $this->deleteRuleId,
            'before_json' => $before,
            'reason' => "Penghapusan aturan inferensi: {$code}",
        ]);

        session()->flash('success', "Aturan {$code} berhasil dihapus dari basis pengetahuan.");
        $this->closeDeleteModal();
    }

    public function render(): View
    {
        $rules = Rule::with(['disease', 'symptoms'])
            ->when($this->search, function ($query, $term): void {
                $query->where('code', 'like', "%{$term}%")
                    ->orWhereHas('disease', fn ($q) => $q->where('name', 'like', "%{$term}%"));
            })
            ->orderBy('code')
            ->paginate(10);

        $diseases = Disease::orderBy('name')->get();
        $allSymptoms = Symptom::orderBy('original_number')->get();

        return view('livewire.admin.rule-manager', [
            'rules' => $rules,
            'diseases' => $diseases,
            'allSymptoms' => $allSymptoms,
        ]);
    }
}
