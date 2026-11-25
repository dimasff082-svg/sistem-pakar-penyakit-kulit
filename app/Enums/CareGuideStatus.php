<?php

declare(strict_types=1);

namespace App\Enums;

enum CareGuideStatus: string
{
    case Draft = 'DRAFT';
    case ReviewPending = 'REVIEW_PENDING';
    case Approved = 'APPROVED';
    case Published = 'PUBLISHED';
    case Rejected = 'REJECTED';
    case Archived = 'ARCHIVED';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::ReviewPending => 'Menunggu Validasi Klinis',
            self::Approved => 'Tervalidasi (Belum Terbit)',
            self::Published => 'Terpublikasi',
            self::Rejected => 'Ditolak / Perlu Revisi',
            self::Archived => 'Diarsipkan',
        };
    }

    public function isPublished(): bool
    {
        return $this === self::Published;
    }
}
