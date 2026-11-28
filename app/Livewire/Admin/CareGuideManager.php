<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\CareGuideStatus;
use App\Models\CareGuide;
use App\Models\Disease;
use App\Models\MedicalSource;
use App\Services\ExpertSystem\CareGuidePublicationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class CareGuideManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $diseaseFilter = '';
    public string $statusFilter = '';

    // Create Modal
    public bool $showCreateModal = false;
    public int|string $create_disease_id = '';
    public int $create_version = 1;
    public string $create_title = '';
    public string $create_summary = '';
    public string $create_first_aid_steps_text = '';
    public string $create_avoid_steps_text = '';
    public string $create_seek_care_guidance = '';
    public string $create_emergency_notice = '';
    public array $create_source_ids = [];

    // Edit Modal
    public bool $showEditModal = false;
    public ?int $selectedGuideId = null;
    public int|string $edit_disease_id = '';
    public int $edit_version = 1;
    public string $edit_title = '';
    public string $edit_summary = '';
    public string $edit_first_aid_steps_text = '';
    public string $edit_avoid_steps_text = '';
    public string $edit_seek_care_guidance = '';
    public string $edit_emergency_notice = '';
    public array $edit_source_ids = [];

    // Detail / Preview Modal
    public bool $showDetailModal = false;
    public ?CareGuide $detailGuide = null;

    // Approval Modal
    public bool $showApprovalModal = false;
    public int $approvingGuideId = 0;
    public string $reviewer_name = '';
    public string $reviewer_credentials = '';
    public string $reviewed_at = '';
    public string $approval_evidence_path = '';

    // Delete Modal
    public bool $showDeleteModal = false;
    public ?int $deleteGuideId = null;
    public string $deleteGuideTitle = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDiseaseFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset([
            'create_disease_id',
            'create_title',
            'create_summary',
            'create_first_aid_steps_text',
            'create_avoid_steps_text',
            'create_seek_care_guidance',
            'create_emergency_notice',
            'create_source_ids',
        ]);
        $this->create_version = 1;

        // Auto default to first disease if available
        $firstDisease = Disease::first();
        if ($firstDisease) {
            $this->create_disease_id = $firstDisease->id;
            $this->create_title = 'Panduan Edukasi & Penanganan Awal ' . $firstDisease->name;
            $this->updatedCreateDiseaseId((string) $firstDisease->id);
        }

        $this->create_emergency_notice = 'Bila timbul tanda bahaya seperti sesak napas, demam tinggi mendadak, atau ruam menyebar luas secara cepat dengan lepuhan hebat, segera hubungi Instalasi Gawat Darurat (IGD) atau fasilitas kesehatan terdekat.';
        $this->create_seek_care_guidance = 'Konsultasikan segera ke dokter spesialis dermatologi bila keluhan menetap lebih dari 3 hari, disertai nanah, atau bertambah parah.';

        $this->showCreateModal = true;
        $this->resetErrorBag();
    }

    public function updatedCreateDiseaseId(string $value): void
    {
        if (!empty($value)) {
            $disease = Disease::find((int) $value);
            if ($disease) {
                $latest = CareGuide::where('disease_id', $disease->id)->orderByDesc('version')->first();
                $this->create_version = $latest ? $latest->version + 1 : 1;
                if (empty($this->create_title) || str_starts_with($this->create_title, 'Panduan Edukasi')) {
                    $this->create_title = 'Panduan Edukasi & Penanganan Awal ' . $disease->name;
                }
            }
        }
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
        $this->resetErrorBag();
    }

    public function createGuide(CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $this->validate([
            'create_disease_id' => ['required', 'exists:diseases,id'],
            'create_version' => ['required', 'integer', 'min:1'],
            'create_title' => ['required', 'string', 'max:255'],
            'create_summary' => ['required', 'string'],
            'create_first_aid_steps_text' => ['required', 'string'],
            'create_avoid_steps_text' => ['required', 'string'],
            'create_seek_care_guidance' => ['required', 'string'],
            'create_emergency_notice' => ['required', 'string'],
            'create_source_ids' => ['array'],
        ], [
            'create_disease_id.required' => 'Pilih penyakit target.',
            'create_title.required' => 'Judul panduan solusi wajib diisi.',
            'create_summary.required' => 'Ringkasan edukasi klinis wajib diisi.',
            'create_first_aid_steps_text.required' => 'Langkah pertolongan pertama wajib diisi.',
            'create_avoid_steps_text.required' => 'Hal-hal yang harus dihindari wajib diisi.',
            'create_seek_care_guidance.required' => 'Petunjuk rujukan ke dokter wajib diisi.',
            'create_emergency_notice.required' => 'Peringatan tanda darurat wajib diisi.',
        ]);

        $firstAidSteps = array_values(array_filter(array_map('trim', explode("\n", $this->create_first_aid_steps_text))));
        $avoidSteps = array_values(array_filter(array_map('trim', explode("\n", $this->create_avoid_steps_text))));

        $sourceIds = array_map('intval', $this->create_source_ids);

        $guide = $service->createDraft($user, [
            'disease_id' => (int) $this->create_disease_id,
            'version' => (int) $this->create_version,
            'title' => trim($this->create_title),
            'summary' => trim($this->create_summary),
            'first_aid_steps' => $firstAidSteps,
            'avoid_steps' => $avoidSteps,
            'seek_care_guidance' => trim($this->create_seek_care_guidance),
            'emergency_notice' => trim($this->create_emergency_notice),
            'source_ids' => $sourceIds,
            'authored_by' => $user->name,
        ]);

        session()->flash('success', "Draf solusi penanganan untuk {$guide->disease->name} berhasil dibuat.");
        $this->closeCreateModal();
    }

    public function openEditModal(int $id): void
    {
        $guide = CareGuide::with(['sources'])->findOrFail($id);
        $this->selectedGuideId = $guide->id;
        $this->edit_disease_id = $guide->disease_id;
        $this->edit_version = $guide->version;
        $this->edit_title = $guide->title;
        $this->edit_summary = $guide->summary;
        $this->edit_first_aid_steps_text = implode("\n", $guide->first_aid_steps ?? []);
        $this->edit_avoid_steps_text = implode("\n", $guide->avoid_steps ?? []);
        $this->edit_seek_care_guidance = $guide->seek_care_guidance;
        $this->edit_emergency_notice = $guide->emergency_notice;
        $this->edit_source_ids = $guide->sources->pluck('id')->map(fn ($id) => (string) $id)->all();

        $this->showEditModal = true;
        $this->resetErrorBag();
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->selectedGuideId = null;
        $this->resetErrorBag();
    }

    public function updateGuide(CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $this->validate([
            'edit_title' => ['required', 'string', 'max:255'],
            'edit_summary' => ['required', 'string'],
            'edit_first_aid_steps_text' => ['required', 'string'],
            'edit_avoid_steps_text' => ['required', 'string'],
            'edit_seek_care_guidance' => ['required', 'string'],
            'edit_emergency_notice' => ['required', 'string'],
            'edit_source_ids' => ['array'],
        ], [
            'edit_title.required' => 'Judul panduan wajib diisi.',
            'edit_summary.required' => 'Ringkasan panduan wajib diisi.',
            'edit_first_aid_steps_text.required' => 'Langkah pertolongan pertama wajib diisi.',
            'edit_avoid_steps_text.required' => 'Hal-hal yang harus dihindari wajib diisi.',
        ]);

        $firstAidSteps = array_values(array_filter(array_map('trim', explode("\n", $this->edit_first_aid_steps_text))));
        $avoidSteps = array_values(array_filter(array_map('trim', explode("\n", $this->edit_avoid_steps_text))));
        $sourceIds = array_map('intval', $this->edit_source_ids);

        $guide = CareGuide::findOrFail($this->selectedGuideId);

        $service->updateDraft($guide, $user, [
            'title' => trim($this->edit_title),
            'summary' => trim($this->edit_summary),
            'first_aid_steps' => $firstAidSteps,
            'avoid_steps' => $avoidSteps,
            'seek_care_guidance' => trim($this->edit_seek_care_guidance),
            'emergency_notice' => trim($this->edit_emergency_notice),
            'source_ids' => $sourceIds,
        ]);

        session()->flash('success', "Draf solusi penanganan {$guide->title} berhasil diperbarui.");
        $this->closeEditModal();
    }

    public function openDetailModal(int $id): void
    {
        $this->detailGuide = CareGuide::with(['disease', 'sources'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->detailGuide = null;
    }

    public function submitForReview(int $id, CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $guide = CareGuide::findOrFail($id);
        $service->submitForReview($guide, $user);

        session()->flash('success', "Status panduan '{$guide->title}' berhasil diajukan untuk telaah klinis.");
    }

    public function openApprovalModal(int $id): void
    {
        $guide = CareGuide::findOrFail($id);
        $this->approvingGuideId = $guide->id;
        $this->reviewer_name = $guide->reviewer_name ?? '';
        $this->reviewer_credentials = $guide->reviewer_credentials ?? 'Dokter Spesialis Dermatologi & Venereologi (Sp.D.V.E)';
        $this->reviewed_at = $guide->reviewed_at?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->approval_evidence_path = $guide->approval_evidence_path ?? 'Dokumen Telaah Klinis No: DTL-' . now()->format('Ymd') . '-' . $guide->id;
        $this->showApprovalModal = true;
        $this->resetErrorBag();
    }

    public function closeApprovalModal(): void
    {
        $this->showApprovalModal = false;
        $this->approvingGuideId = 0;
        $this->resetErrorBag();
    }

    public function recordApproval(CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $this->validate([
            'reviewer_name' => ['required', 'string', 'max:255'],
            'reviewer_credentials' => ['required', 'string', 'max:255'],
            'reviewed_at' => ['required', 'date'],
            'approval_evidence_path' => ['required', 'string', 'max:255'],
        ], [
            'reviewer_name.required' => 'Nama dokter spesialis penelaah wajib diisi.',
            'reviewer_credentials.required' => 'Kredensial atau gelar profesi dokter wajib diisi.',
            'reviewed_at.required' => 'Tanggal telaah wajib diisi.',
            'approval_evidence_path.required' => 'Nomor berkas atau bukti telaah wajib diisi.',
        ]);

        $guide = CareGuide::findOrFail($this->approvingGuideId);

        $service->approve(
            $guide,
            $user,
            $this->reviewer_name,
            $this->reviewer_credentials,
            $this->reviewed_at,
            $this->approval_evidence_path
        );

        $this->closeApprovalModal();
        session()->flash('success', "Persetujuan klinis berhasil dicatat untuk panduan {$guide->title}.");
    }

    public function publishGuide(int $id, CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $guide = CareGuide::findOrFail($id);

        try {
            $service->publish($guide, $user);
            session()->flash('success', "Panduan resmi berhasil dipublikasikan untuk {$guide->disease->name}!");
        } catch (ValidationException $e) {
            foreach ($e->errors() as $msgs) {
                foreach ($msgs as $msg) {
                    session()->flash('error', $msg);
                }
            }
        }
    }

    public function openDeleteModal(int $id): void
    {
        $guide = CareGuide::findOrFail($id);
        $this->deleteGuideId = $guide->id;
        $this->deleteGuideTitle = $guide->title . ' (v' . $guide->version . ')';
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteGuideId = null;
    }

    public function deleteGuide(CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $guide = CareGuide::findOrFail($this->deleteGuideId);
        $title = $guide->title;

        $service->delete($guide, $user);

        session()->flash('success', "Panduan penanganan '{$title}' berhasil dihapus.");
        $this->closeDeleteModal();
    }

    public function render(): View
    {
        $careGuides = CareGuide::with(['disease', 'sources'])
            ->when($this->search, function ($query, $term): void {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('summary', 'like', "%{$term}%")
                    ->orWhereHas('disease', fn ($q) => $q->where('name', 'like', "%{$term}%"));
            })
            ->when($this->diseaseFilter, function ($query, $id): void {
                $query->where('disease_id', (int) $id);
            })
            ->when($this->statusFilter, function ($query, $status): void {
                $query->where('status', $status);
            })
            ->orderBy('disease_id')
            ->orderByDesc('version')
            ->paginate(10);

        $diseases = Disease::orderBy('original_number')->get();
        $medicalSources = MedicalSource::orderBy('title')->get();

        return view('livewire.admin.care-guide-manager', [
            'careGuides' => $careGuides,
            'diseases' => $diseases,
            'medicalSources' => $medicalSources,
        ]);
    }
}
