<?php

declare(strict_types=1);

namespace App\Livewire\User;

use App\Models\KnowledgeVersion;
use App\Models\Symptom;
use App\Services\ExpertSystem\DiagnosisService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Component;

class DiagnosisForm extends Component
{
    /**
     * @var list<string>
     */
    public array $selectedSymptoms = [];

    public string $search = '';

    public string $idempotencyToken = '';

    public function mount(): void
    {
        $this->idempotencyToken = Str::uuid()->toString();
    }

    public function clearSelection(): void
    {
        $this->selectedSymptoms = [];
        $this->resetErrorBag();
    }

    public function selectAllFiltered(): void
    {
        $filteredCodes = $this->filteredSymptoms()->pluck('code')->all();
        $this->selectedSymptoms = array_values(array_unique(array_merge($this->selectedSymptoms, $filteredCodes)));
    }

    public function submit(DiagnosisService $diagnosisService)
    {
        $user = Auth::user();
        if ($user === null) {
            return redirect()->route('login');
        }

        if (empty($this->selectedSymptoms)) {
            $this->addError('selectedSymptoms', 'Silakan pilih setidaknya satu gejala yang Anda alami sebelum memproses identifikasi.');
            return;
        }

        try {
            $diagnosis = $diagnosisService->process(
                user: $user,
                selectedSymptomCodes: $this->selectedSymptoms,
                idempotencyToken: $this->idempotencyToken
            );

            return redirect()->route('diagnosis.show', $diagnosis);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $key => $messages) {
                foreach ($messages as $msg) {
                    $this->addError($key, $msg);
                }
            }
        }
    }

    public function render(): View
    {
        return view('livewire.user.diagnosis-form', [
            'symptoms' => $this->filteredSymptoms(),
            'totalCount' => Symptom::count(),
            'selectedCount' => count($this->selectedSymptoms),
        ]);
    }

    private function filteredSymptoms()
    {
        $baseline = KnowledgeVersion::where('is_baseline', true)->first();

        return Symptom::query()
            ->when($baseline, static fn ($q) => $q->where('knowledge_version_id', $baseline->id))
            ->when($this->search !== '', function ($q): void {
                $q->where(function ($sub): void {
                    $sub->where('description', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('original_number')
            ->get();
    }
}
