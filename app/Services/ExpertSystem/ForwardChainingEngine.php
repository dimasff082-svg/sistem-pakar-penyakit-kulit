<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Enums\DiagnosisStatus;
use InvalidArgumentException;

/**
 * Pure PHP Forward Chaining Inference Engine.
 * Implements deterministic Rule-Based Reasoning (RBR) with IF-AND-THEN logic.
 * Independent of database queries for deterministic unit testing.
 */
class ForwardChainingEngine
{
    public const MEDICAL_DISCLAIMER = 'Hasil ini adalah indikasi awal berdasarkan aturan gejala dan bukan diagnosis medis. Konsultasikan dengan dokter atau tenaga kesehatan untuk pemeriksaan klinis definitif.';

    /**
     * @param list<string> $selectedSymptomCodes
     * @param list<array{
     *     rule_code: string,
     *     disease_code: string,
     *     disease_name: string,
     *     required_symptoms: list<string>
     * }> $rules
     * @param string $knowledgeVersionCode
     * @return array{
     *     status: DiagnosisStatus,
     *     knowledge_version: string,
     *     selected_symptoms: list<string>,
     *     matched: list<array{
     *         rule_code: string,
     *         disease_code: string,
     *         disease_name: string,
     *         required_symptoms: list<string>
     *     }>,
     *     matched_diseases: list<array{
     *         code: string,
     *         name: string
     *     }>,
     *     medical_disclaimer: string
     * }
     */
    public function evaluate(
        array $selectedSymptomCodes,
        array $rules,
        string $knowledgeVersionCode = 'journal-2025-v1'
    ): array {
        // Validate input: cannot be empty
        if (empty($selectedSymptomCodes)) {
            throw new InvalidArgumentException('Daftar gejala yang dipilih tidak boleh kosong.');
        }

        // Normalize facts: trim, uppercase, unique
        $normalizedFacts = array_values(array_unique(array_filter(array_map(
            static fn (mixed $code): string => strtoupper(trim((string) $code)),
            $selectedSymptomCodes
        ))));

        if (empty($normalizedFacts)) {
            throw new InvalidArgumentException('Daftar gejala tidak valid.');
        }

        $factsSet = array_flip($normalizedFacts);
        $matchedRules = [];
        $matchedDiseasesMap = [];

        foreach ($rules as $rule) {
            $required = $rule['required_symptoms'];

            if (empty($required)) {
                continue;
            }

            // Check IF required IS_SUBSET_OF facts (Strict AND logic)
            $isSubset = true;
            foreach ($required as $symptomCode) {
                if (!isset($factsSet[strtoupper(trim($symptomCode))])) {
                    $isSubset = false;
                    break;
                }
            }

            if ($isSubset) {
                $matchedRules[] = [
                    'rule_code' => $rule['rule_code'],
                    'disease_code' => $rule['disease_code'],
                    'disease_name' => $rule['disease_name'],
                    'required_symptoms' => $required,
                ];

                $matchedDiseasesMap[$rule['disease_code']] = [
                    'code' => $rule['disease_code'],
                    'name' => $rule['disease_name'],
                ];
            }
        }

        $matchedCount = count($matchedRules);
        $status = match (true) {
            $matchedCount === 0 => DiagnosisStatus::NoMatch,
            $matchedCount === 1 => DiagnosisStatus::MatchSingle,
            default => DiagnosisStatus::MatchMultiple,
        };

        return [
            'status' => $status,
            'knowledge_version' => $knowledgeVersionCode,
            'selected_symptoms' => $normalizedFacts,
            'matched' => $matchedRules,
            'matched_diseases' => array_values($matchedDiseasesMap),
            'medical_disclaimer' => self::MEDICAL_DISCLAIMER,
        ];
    }
}
