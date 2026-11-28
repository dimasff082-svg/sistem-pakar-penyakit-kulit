<?php

declare(strict_types=1);

namespace App\Services\ExpertSystem;

use App\Enums\CareGuideStatus;
use App\Models\AuditLog;
use App\Models\CareGuide;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CareGuidePublicationService
{
    /**
     * @param User $actor
     * @param array{
     *     disease_id: int,
     *     version?: int,
     *     title: string,
     *     summary: string,
     *     first_aid_steps: list<string>,
     *     avoid_steps: list<string>,
     *     seek_care_guidance: string,
     *     emergency_notice: string,
     *     source_ids?: list<int>,
     *     authored_by?: string
     * } $data
     * @return CareGuide
     */
    public function createDraft(User $actor, array $data): CareGuide
    {
        return DB::transaction(function () use ($actor, $data): CareGuide {
            $sourceIds = $data['source_ids'] ?? [];
            unset($data['source_ids']);

            $guide = CareGuide::create(array_merge($data, [
                'status' => CareGuideStatus::Draft,
                'authored_by' => $data['authored_by'] ?? $actor->name,
            ]));

            if (!empty($sourceIds)) {
                $guide->sources()->sync($sourceIds);
            }

            AuditLog::create([
                'actor_id' => $actor->id,
                'action' => 'CREATE_CARE_GUIDE',
                'entity' => CareGuide::class,
                'entity_id' => (string) $guide->id,
                'after_json' => $guide->fresh()->toArray(),
                'reason' => "Pembuatan draf panduan penanganan awal untuk penyakit ID: {$guide->disease_id}",
            ]);

            return $guide;
        });
    }

    /**
     * @param CareGuide $guide
     * @param User $actor
     * @param array{
     *     title?: string,
     *     summary?: string,
     *     first_aid_steps?: list<string>,
     *     avoid_steps?: list<string>,
     *     seek_care_guidance?: string,
     *     emergency_notice?: string,
     *     source_ids?: list<int>,
     *     reviewer_name?: string|null,
     *     reviewer_credentials?: string|null,
     *     reviewed_at?: string|null,
     *     approval_evidence_path?: string|null
     * } $data
     * @return CareGuide
     */
    public function updateDraft(CareGuide $guide, User $actor, array $data): CareGuide
    {
        return DB::transaction(function () use ($guide, $actor, $data): CareGuide {
            $before = $guide->toArray();

            $sourceIds = $data['source_ids'] ?? null;
            unset($data['source_ids']);

            $guide->update(array_filter($data, static fn ($v): bool => $v !== null));

            if ($sourceIds !== null) {
                $guide->sources()->sync($sourceIds);
            }

            AuditLog::create([
                'actor_id' => $actor->id,
                'action' => 'UPDATE_CARE_GUIDE',
                'entity' => CareGuide::class,
                'entity_id' => (string) $guide->id,
                'before_json' => $before,
                'after_json' => $guide->fresh()->toArray(),
                'reason' => 'Pembaruan konten draf panduan penanganan awal.',
            ]);

            return $guide;
        });
    }

    /**
     * Submit draft for clinical review.
     */
    public function submitForReview(CareGuide $guide, User $actor): CareGuide
    {
        return DB::transaction(function () use ($guide, $actor): CareGuide {
            $before = $guide->toArray();
            $guide->update(['status' => CareGuideStatus::ReviewPending]);

            AuditLog::create([
                'actor_id' => $actor->id,
                'action' => 'SUBMIT_FOR_REVIEW_CARE_GUIDE',
                'entity' => CareGuide::class,
                'entity_id' => (string) $guide->id,
                'before_json' => $before,
                'after_json' => $guide->fresh()->toArray(),
                'reason' => 'Pengajuan panduan penanganan untuk proses telaah klinis oleh pakar.',
            ]);

            return $guide;
        });
    }

    /**
     * Record clinical approval from medical expert.
     */
    public function approve(
        CareGuide $guide,
        User $actor,
        string $reviewerName,
        string $reviewerCredentials,
        string $reviewedAt,
        string $approvalEvidence
    ): CareGuide {
        if (trim($reviewerName) === '' || trim($reviewerCredentials) === '' || trim($approvalEvidence) === '') {
            throw ValidationException::withMessages([
                'reviewer' => 'Nama reviewer, kredensial tenaga medis, dan bukti persetujuan wajib diisi secara lengkap.',
            ]);
        }

        return DB::transaction(function () use (
            $guide,
            $actor,
            $reviewerName,
            $reviewerCredentials,
            $reviewedAt,
            $approvalEvidence
        ): CareGuide {
            $before = $guide->toArray();

            $guide->update([
                'status' => CareGuideStatus::Approved,
                'reviewer_name' => $reviewerName,
                'reviewer_credentials' => $reviewerCredentials,
                'reviewed_at' => $reviewedAt,
                'approval_evidence_path' => $approvalEvidence,
            ]);

            AuditLog::create([
                'actor_id' => $actor->id,
                'action' => 'APPROVE_CARE_GUIDE',
                'entity' => CareGuide::class,
                'entity_id' => (string) $guide->id,
                'before_json' => $before,
                'after_json' => $guide->fresh()->toArray(),
                'reason' => "Persetujuan klinis dicatat oleh reviewer: {$reviewerName} ({$reviewerCredentials})",
            ]);

            return $guide;
        });
    }

    /**
     * Publish care guide.
     * Enforces strict validation: Cannot publish without complete medical reviewer credentials and evidence.
     */
    public function publish(CareGuide $guide, User $actor): CareGuide
    {
        // Enforce PRD rule: Cannot publish without medical review validation evidence
        if (
            empty($guide->reviewer_name) ||
            empty($guide->reviewer_credentials) ||
            empty($guide->reviewed_at) ||
            empty($guide->approval_evidence_path)
        ) {
            throw ValidationException::withMessages([
                'publish' => 'Panduan penanganan medis tidak dapat dipublikasikan tanpa bukti validasi klinis lengkap (nama reviewer medis, kredensial profesi, tanggal telaah, dan dokumen bukti persetujuan).',
            ]);
        }

        return DB::transaction(function () use ($guide, $actor): CareGuide {
            // Unpublish previous active guides for the same disease
            CareGuide::where('disease_id', $guide->disease_id)
                ->where('id', '!=', $guide->id)
                ->where('status', CareGuideStatus::Published)
                ->update(['status' => CareGuideStatus::Archived]);

            $before = $guide->toArray();

            $guide->update([
                'status' => CareGuideStatus::Published,
                'published_at' => now(),
            ]);

            AuditLog::create([
                'actor_id' => $actor->id,
                'action' => 'PUBLISH_CARE_GUIDE',
                'entity' => CareGuide::class,
                'entity_id' => (string) $guide->id,
                'before_json' => $before,
                'after_json' => $guide->fresh()->toArray(),
                'reason' => "Publikasi panduan edukasi penanganan awal untuk penyakit ID {$guide->disease_id}",
            ]);

            return $guide;
        });
    }

    /**
     * Delete care guide.
     */
    public function delete(CareGuide $guide, User $actor): void
    {
        DB::transaction(function () use ($guide, $actor): void {
            $before = $guide->toArray();
            $guideId = $guide->id;
            $guide->delete();

            AuditLog::create([
                'actor_id' => $actor->id,
                'action' => 'DELETE_CARE_GUIDE',
                'entity' => CareGuide::class,
                'entity_id' => (string) $guideId,
                'before_json' => $before,
                'reason' => "Penghapusan panduan penanganan ID {$guideId}",
            ]);
        });
    }
}
