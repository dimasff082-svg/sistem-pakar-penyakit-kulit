<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CareGuideStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CareGuide extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'disease_id',
        'version',
        'title',
        'summary',
        'first_aid_steps',
        'avoid_steps',
        'seek_care_guidance',
        'emergency_notice',
        'status',
        'authored_by',
        'reviewer_name',
        'reviewer_credentials',
        'reviewed_at',
        'approval_evidence_path',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => CareGuideStatus::class,
            'first_aid_steps' => 'array',
            'avoid_steps' => 'array',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Disease, $this>
     */
    public function disease(): BelongsTo
    {
        return $this->belongsTo(Disease::class);
    }

    /**
     * @return BelongsToMany<MedicalSource, $this>
     */
    public function sources(): BelongsToMany
    {
        return $this->belongsToMany(MedicalSource::class, 'care_guide_sources');
    }
}
