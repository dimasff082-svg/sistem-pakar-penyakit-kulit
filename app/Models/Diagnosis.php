<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DiagnosisStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Diagnosis extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'knowledge_version_id',
        'status',
        'input_snapshot_json',
        'result_snapshot_json',
        'idempotency_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => DiagnosisStatus::class,
            'input_snapshot_json' => 'array',
            'result_snapshot_json' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<KnowledgeVersion, $this>
     */
    public function knowledgeVersion(): BelongsTo
    {
        return $this->belongsTo(KnowledgeVersion::class);
    }

    /**
     * @return HasMany<DiagnosisSymptom, $this>
     */
    public function diagnosisSymptoms(): HasMany
    {
        return $this->hasMany(DiagnosisSymptom::class);
    }

    /**
     * @return HasMany<DiagnosisMatch, $this>
     */
    public function matches(): HasMany
    {
        return $this->hasMany(DiagnosisMatch::class);
    }
}
