<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Enums\CareGuideStatus;
use App\Models\CareGuide;
use App\Models\Diagnosis;
use App\Models\DiagnosisMatch;
use App\Models\DiagnosisSymptom;
use App\Models\Disease;
use App\Models\KnowledgeVersion;
use App\Models\Rule;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DiagnosisService
{
    public function __construct(
        private readonly ForwardChainingEngine $engine
    ) {}

    /**
     * @param User $user
     * @param list<string> $selectedSymptomCodes
     * @param string|null $idempotencyToken
     * @param KnowledgeVersion|null $knowledgeVersion
     * @return Diagnosis
     * @throws ValidationException
     */
    public function process(
        User $user,
        array $selectedSymptomCodes,
        ?string $idempotencyToken = null,
        ?KnowledgeVersion $knowledgeVersion = null
    ): Diagnosis {
        // Prevent duplicate submissions via idempotency token
        if ($idempotencyToken !== null && $idempotencyToken !== '') {
            $existing = Diagnosis::where('user_id', $user->id)
                ->where('idempotency_token', $idempotencyToken)
                ->first();

            if ($existing !== null) {
                return $existing;
            }
        }

        $version = $knowledgeVersion ?? KnowledgeVersion::where('is_baseline', true)->firstOrFail();

        // Validate symptom codes against active version
        $validSymptoms = Symptom::where('knowledge_version_id', $version->id)->get()->keyBy('code');

        if (empty($selectedSymptomCodes)) {
            throw ValidationException::withMessages([
                'symptoms' => 'Silakan pilih setidaknya satu gejala untuk memulai diagnosis.',
            ]);
        }

        $invalidCodes = [];
        $selectedModels = [];
        foreach ($selectedSymptomCodes as $code) {
            $cleanCode = strtoupper(trim((string) $code));
            if (!isset($validSymptoms[$cleanCode])) {
                $invalidCodes[] = $code;
            } else {
                $selectedModels[$cleanCode] = $validSymptoms[$cleanCode];
            }
        }

        if (!empty($invalidCodes)) {
            throw ValidationException::withMessages([
                'symptoms' => 'Gejala berikut tidak valid atau tidak dikenali dalam basis pengetahuan: ' . implode(', ', $invalidCodes),
            ]);
        }

        // Load active rules and their required symptoms for this version
        $rules = Rule::with(['disease', 'symptoms'])
            ->where('knowledge_version_id', $version->id)
            ->where('is_active', true)
            ->get();

        $rulesPayload = $rules->map(static fn (Rule $rule): array => [
            'rule_code' => $rule->code,
            'disease_code' => $rule->disease->code,
            'disease_name' => $rule->disease->name,
            'required_symptoms' => $rule->symptoms->pluck('code')->all(),
        ])->values()->all();

        // Run pure forward chaining evaluation
        $evaluation = $this->engine->evaluate(
            array_keys($selectedModels),
            $rulesPayload,
            $version->version_code
        );

        // Fetch care guides for matched diseases (ONLY PUBLISHED ones)
        $matchedDiseaseCodes = array_column($evaluation['matched_diseases'], 'code');
        $publishedCareGuides = [];

        if (!empty($matchedDiseaseCodes)) {
            $diseases = Disease::where('knowledge_version_id', $version->id)
                ->whereIn('code', $matchedDiseaseCodes)
                ->with(['publishedCareGuide.sources'])
                ->get();

            foreach ($diseases as $disease) {
                $guide = $disease->publishedCareGuide;
                if ($guide !== null) {
                    $publishedCareGuides[$disease->code] = [
                        'title' => $guide->title,
                        'summary' => $guide->summary,
                        'first_aid_steps' => $guide->first_aid_steps,
                        'avoid_steps' => $guide->avoid_steps,
                        'seek_care_guidance' => $guide->seek_care_guidance,
                        'emergency_notice' => $guide->emergency_notice,
                        'reviewer_name' => $guide->reviewer_name,
                        'reviewer_credentials' => $guide->reviewer_credentials,
                        'reviewed_at' => $guide->reviewed_at?->toIso8601String(),
                        'published_at' => $guide->published_at?->toIso8601String(),
                        'sources' => $guide->sources->map(static fn ($source): array => [
                            'title' => $source->title,
                            'organization' => $source->organization,
                            'url' => $source->url,
                        ])->all(),
                    ];
                } else {
                    $publishedCareGuides[$disease->code] = [
                        'available' => false,
                        'notice' => 'Panduan penanganan untuk kondisi ini belum tersedia/tervalidasi oleh tenaga medis. Konsultasikan langsung dengan dokter atau tenaga kesehatan.',
                    ];
                }
            }
        }

        // Build input snapshot
        $inputSnapshot = [
            'selected_symptom_codes' => array_keys($selectedModels),
            'selected_symptoms_detail' => array_values(array_map(static fn (Symptom $s): array => [
                'code' => $s->code,
                'original_number' => $s->original_number,
                'description' => $s->description,
            ], $selectedModels)),
            'submitted_at' => now()->toIso8601String(),
        ];

        // Build result snapshot
        $resultSnapshot = [
            'status' => $evaluation['status']->value,
            'status_label' => $evaluation['status']->label(),
            'knowledge_version' => $version->version_code,
            'matched_rules' => $evaluation['matched'],
            'matched_diseases' => $evaluation['matched_diseases'],
            'care_guides' => $publishedCareGuides,
            'medical_disclaimer' => $evaluation['medical_disclaimer'],
        ];

        return DB::transaction(function () use (
            $user,
            $version,
            $evaluation,
            $inputSnapshot,
            $resultSnapshot,
            $idempotencyToken
        ): Diagnosis {
            $diagnosis = Diagnosis::create([
                'user_id' => $user->id,
                'knowledge_version_id' => $version->id,
                'status' => $evaluation['status'],
                'input_snapshot_json' => $inputSnapshot,
                'result_snapshot_json' => $resultSnapshot,
                'idempotency_token' => $idempotencyToken,
            ]);

            foreach ($inputSnapshot['selected_symptom_codes'] as $symptomCode) {
                DiagnosisSymptom::create([
                    'diagnosis_id' => $diagnosis->id,
                    'symptom_code' => $symptomCode,
                ]);
            }

            foreach ($evaluation['matched'] as $match) {
                DiagnosisMatch::create([
                    'diagnosis_id' => $diagnosis->id,
                    'rule_code' => $match['rule_code'],
                    'disease_code' => $match['disease_code'],
                ]);
            }

            return $diagnosis;
        });
    }
}
