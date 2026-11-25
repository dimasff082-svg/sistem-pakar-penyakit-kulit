<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\DiagnosisStatus;
use App\Services\ExpertSystem\ForwardChainingEngine;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ForwardChainingEngineTest extends TestCase
{
    private ForwardChainingEngine $engine;

    /**
     * Exact 5 rules from the journal baseline.
     *
     * @var list<array{
     *     rule_code: string,
     *     disease_code: string,
     *     disease_name: string,
     *     required_symptoms: list<string>
     * }>
     */
    private array $baselineRules;

    protected function setUp(): void
    {
        parent::setUp();

        $this->engine = new ForwardChainingEngine();
        $this->baselineRules = [
            [
                'rule_code' => 'R01',
                'disease_code' => 'P01',
                'disease_name' => 'Cacar',
                'required_symptoms' => ['G22', 'G27', 'G32', 'G37'],
            ],
            [
                'rule_code' => 'R02',
                'disease_code' => 'P02',
                'disease_name' => 'Kudis',
                'required_symptoms' => ['G21', 'G26', 'G24', 'G31', 'G36'],
            ],
            [
                'rule_code' => 'R03',
                'disease_code' => 'P03',
                'disease_name' => 'Panu',
                'required_symptoms' => ['G23', 'G28', 'G33'],
            ],
            [
                'rule_code' => 'R04',
                'disease_code' => 'P04',
                'disease_name' => 'Kutu air',
                'required_symptoms' => ['G29', 'G34', 'G38'],
            ],
            [
                'rule_code' => 'R05',
                'disease_code' => 'P05',
                'disease_name' => 'Bisul',
                'required_symptoms' => ['G20', 'G25', 'G30', 'G35'],
            ],
        ];
    }

    /**
     * FC-01: G22,G27,G32,G37 -> MATCH_SINGLE: P01/R01 (Cacar)
     */
    public function test_fc01_cacar_match_single(): void
    {
        $result = $this->engine->evaluate(['G22', 'G27', 'G32', 'G37'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame('R01', $result['matched'][0]['rule_code']);
        $this->assertSame('P01', $result['matched'][0]['disease_code']);
        $this->assertSame('Cacar', $result['matched'][0]['disease_name']);
    }

    /**
     * FC-02: G21,G24,G26,G31,G36 -> MATCH_SINGLE: P02/R02 (Kudis)
     */
    public function test_fc02_kudis_match_single(): void
    {
        $result = $this->engine->evaluate(['G21', 'G24', 'G26', 'G31', 'G36'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame('R02', $result['matched'][0]['rule_code']);
        $this->assertSame('P02', $result['matched'][0]['disease_code']);
        $this->assertSame('Kudis', $result['matched'][0]['disease_name']);
    }

    /**
     * FC-03: G23,G28,G33 -> MATCH_SINGLE: P03/R03 (Panu)
     */
    public function test_fc03_panu_match_single(): void
    {
        $result = $this->engine->evaluate(['G23', 'G28', 'G33'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame('R03', $result['matched'][0]['rule_code']);
        $this->assertSame('P03', $result['matched'][0]['disease_code']);
        $this->assertSame('Panu', $result['matched'][0]['disease_name']);
    }

    /**
     * FC-04: G29,G34,G38 -> MATCH_SINGLE: P04/R04 (Kutu air)
     */
    public function test_fc04_kutu_air_match_single(): void
    {
        $result = $this->engine->evaluate(['G29', 'G34', 'G38'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame('R04', $result['matched'][0]['rule_code']);
        $this->assertSame('P04', $result['matched'][0]['disease_code']);
        $this->assertSame('Kutu air', $result['matched'][0]['disease_name']);
    }

    /**
     * FC-05: G20,G25,G30,G35 -> MATCH_SINGLE: P05/R05 (Bisul)
     */
    public function test_fc05_bisul_match_single(): void
    {
        $result = $this->engine->evaluate(['G20', 'G25', 'G30', 'G35'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame('R05', $result['matched'][0]['rule_code']);
        $this->assertSame('P05', $result['matched'][0]['disease_code']);
        $this->assertSame('Bisul', $result['matched'][0]['disease_name']);
    }

    /**
     * FC-06: G22,G27,G32 -> NO_MATCH (R01 incomplete without G37)
     */
    public function test_fc06_partial_rule_results_in_no_match(): void
    {
        $result = $this->engine->evaluate(['G22', 'G27', 'G32'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::NoMatch, $result['status']);
        $this->assertEmpty($result['matched']);
        $this->assertEmpty($result['matched_diseases']);
    }

    /**
     * FC-07: G22,G27,G32,G37,G23 -> MATCH_SINGLE: P01 (extra input does not invalidate)
     */
    public function test_fc07_extra_symptom_does_not_invalidate_match(): void
    {
        $result = $this->engine->evaluate(['G22', 'G27', 'G32', 'G37', 'G23'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame('R01', $result['matched'][0]['rule_code']);
        $this->assertSame('P01', $result['matched'][0]['disease_code']);
    }

    /**
     * FC-08: G22,G27,G32,G37,G20,G25,G30,G35 -> MATCH_MULTIPLE: P01 + P05 (Cacar and Bisul)
     */
    public function test_fc08_multiple_matched_rules(): void
    {
        $result = $this->engine->evaluate([
            'G22', 'G27', 'G32', 'G37',
            'G20', 'G25', 'G30', 'G35',
        ], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::MatchMultiple, $result['status']);
        $this->assertCount(2, $result['matched']);
        $matchedCodes = array_column($result['matched'], 'rule_code');
        $this->assertContains('R01', $matchedCodes);
        $this->assertContains('R05', $matchedCodes);
        $diseaseCodes = array_column($result['matched_diseases'], 'code');
        $this->assertContains('P01', $diseaseCodes);
        $this->assertContains('P05', $diseaseCodes);
    }

    /**
     * FC-09: G22,G23 -> NO_MATCH
     */
    public function test_fc09_disjoint_symptoms_results_in_no_match(): void
    {
        $result = $this->engine->evaluate(['G22', 'G23'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::NoMatch, $result['status']);
        $this->assertEmpty($result['matched']);
    }

    /**
     * FC-10: Empty input -> throws InvalidArgumentException
     */
    public function test_fc10_empty_symptoms_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->engine->evaluate([], $this->baselineRules);
    }

    /**
     * FC-11: Unmatched non-existent symptom -> NO_MATCH
     */
    public function test_fc11_unknown_symptom_results_in_no_match(): void
    {
        $result = $this->engine->evaluate(['G99'], $this->baselineRules);

        $this->assertSame(DiagnosisStatus::NoMatch, $result['status']);
        $this->assertEmpty($result['matched']);
    }

    /**
     * FC-12: Duplicate symptoms in input are normalized; no duplicate rules created
     */
    public function test_fc12_duplicate_symptoms_normalized_cleanly(): void
    {
        $result = $this->engine->evaluate(
            ['G22', 'G22', 'G27', 'G32', 'G37', 'g37'],
            $this->baselineRules
        );

        $this->assertSame(DiagnosisStatus::MatchSingle, $result['status']);
        $this->assertCount(1, $result['matched']);
        $this->assertSame(['G22', 'G27', 'G32', 'G37'], $result['selected_symptoms']);
    }
}
