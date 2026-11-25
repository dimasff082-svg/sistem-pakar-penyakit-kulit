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

class CareGuideEditor extends Component
{
    public ?int $selectedGuideId = null;

    public int $disease_id = 0;
    public string $title = '';
    public string $summary = '';
    public string $first_aid_steps_text = '';
    public string $avoid_steps_text = '';
    public string $seek_care_guidance = '';
    public string $emergency_notice = '';
    public array $source_ids = [];

    // Approval modal fields
    public bool $showApprovalModal = false;
    public int $approvingGuideId = 0;
    public string $reviewer_name = '';
    public string $reviewer_credentials = '';
    public string $reviewed_at = '';
    public string $approval_evidence_path = '';

    public bool $isEditing = false;

    public function selectGuide(int $id): void
    {
        $guide = CareGuide::with(['sources'])->findOrFail($id);
        $this->selectedGuideId = $guide->id;
        $this->disease_id = $guide->disease_id;
        $this->title = $guide->title;
        $this->summary = $guide->summary;
        $this->first_aid_steps_text = implode("\n", $guide->first_aid_steps ?? []);
        $this->avoid_steps_text = implode("\n", $guide->avoid_steps ?? []);
        $this->seek_care_guidance = $guide->seek_care_guidance;
        $this->emergency_notice = $guide->emergency_notice;
        $this->source_ids = $guide->sources->pluck('id')->all();
        $this->isEditing = true;
        $this->resetErrorBag();
    }

    public function cancelEdit(): void
    {
        $this->isEditing = false;
        $this->selectedGuideId = null;
        $this->reset(['title', 'summary', 'first_aid_steps_text', 'avoid_steps_text', 'seek_care_guidance', 'emergency_notice', 'source_ids']);
        $this->resetErrorBag();
    }

    public function saveDraft(CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        if ($user === null || !$user->isAdminPakar()) {
            abort(403);
        }

        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string'],
            'first_aid_steps_text' => ['required', 'string'],
            'avoid_steps_text' => ['required', 'string'],
            'seek_care_guidance' => ['required', 'string'],
            'emergency_notice' => ['required', 'string'],
            'source_ids' => ['array'],
        ]);

        $firstAidSteps = array_values(array_filter(array_map('trim', explode("\n", $this->first_aid_steps_text))));
        $avoidSteps = array_values(array_filter(array_map('trim', explode("\n", $this->avoid_steps_text))));

        $guide = CareGuide::findOrFail($this->selectedGuideId);

        $service->updateDraft($guide, $user, [
            'title' => $this->title,
            'summary' => $this->summary,
            'first_aid_steps' => $firstAidSteps,
            'avoid_steps' => $avoidSteps,
            'seek_care_guidance' => $this->seek_care_guidance,
            'emergency_notice' => $this->emergency_notice,
            'source_ids' => $this->source_ids,
        ]);

        session()->flash('success', 'Draf panduan berhasil diperbarui dan dicatat dalam audit log.');
        $this->isEditing = false;
    }

    public function submitForReview(int $guideId, CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        $guide = CareGuide::findOrFail($guideId);

        $service->submitForReview($guide, $user);
        session()->flash('success', 'Status panduan berhasil diubah menjadi: Menunggu Validasi Klinis.');
    }

    public function openApprovalModal(int $guideId): void
    {
        $guide = CareGuide::findOrFail($guideId);
        $this->approvingGuideId = $guide->id;
        $this->reviewer_name = $guide->reviewer_name ?? '';
        $this->reviewer_credentials = $guide->reviewer_credentials ?? 'Dokter Spesialis Dermatologi & Venereologi (Sp.D.V.E)';
        $this->reviewed_at = $guide->reviewed_at?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->approval_evidence_path = $guide->approval_evidence_path ?? 'Dokumen Telaah Klinis No: DTL-' . now()->format('Ymd') . '-' . $guide->id;
        $this->showApprovalModal = true;
    }

    public function closeApprovalModal(): void
    {
        $this->showApprovalModal = false;
        $this->reset(['approvingGuideId', 'reviewer_name', 'reviewer_credentials', 'reviewed_at', 'approval_evidence_path']);
        $this->resetErrorBag();
    }

    public function recordApproval(CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        $this->validate([
            'reviewer_name' => ['required', 'string', 'max:255'],
            'reviewer_credentials' => ['required', 'string', 'max:255'],
            'reviewed_at' => ['required', 'date'],
            'approval_evidence_path' => ['required', 'string', 'max:255'],
        ], [
            'reviewer_name.required' => 'Nama lengkap tenaga medis yang menelaah wajib diisi.',
            'reviewer_credentials.required' => 'Kredensial atau nomor registrasi dokter wajib diisi.',
            'reviewed_at.required' => 'Tanggal telaah klinis wajib diisi.',
            'approval_evidence_path.required' => 'Nomor berkas atau bukti telaah wajib dilampirkan.',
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

    public function publishGuide(int $guideId, CareGuidePublicationService $service): void
    {
        $user = Auth::user();
        $guide = CareGuide::findOrFail($guideId);

        try {
            $service->publish($guide, $user);
            session()->flash('success', "Panduan penanganan resmi berhasil dipublikasikan untuk {$guide->disease->name}!");
        } catch (ValidationException $e) {
            foreach ($e->errors() as $key => $msgs) {
                foreach ($msgs as $msg) {
                    $this->addError('publish_' . $guideId, $msg);
                }
            }
        }
    }

    public function render(): View
    {
        $careGuides = CareGuide::with(['disease', 'sources'])
            ->orderBy('disease_id')
            ->orderByDesc('version')
            ->get();

        $medicalSources = MedicalSource::orderBy('title')->get();
        $diseases = Disease::orderBy('original_number')->get();

        return view('livewire.admin.care-guide-editor', [
            'careGuides' => $careGuides,
            'medicalSources' => $medicalSources,
            'diseases' => $diseases,
        ]);
    }
}
