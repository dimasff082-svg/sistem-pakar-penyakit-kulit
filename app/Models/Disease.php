<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CareGuideStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Disease extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'knowledge_version_id',
        'code',
        'original_number',
        'name',
        'description',
    ];

    /**
     * @return BelongsTo<KnowledgeVersion, $this>
     */
    public function knowledgeVersion(): BelongsTo
    {
        return $this->belongsTo(KnowledgeVersion::class);
    }

    /**
     * @return HasMany<Rule, $this>
     */
    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    /**
     * @return HasMany<CareGuide, $this>
     */
    public function careGuides(): HasMany
    {
        return $this->hasMany(CareGuide::class);
    }

    /**
     * @return HasOne<CareGuide, $this>
     */
    public function publishedCareGuide(): HasOne
    {
        return $this->hasOne(CareGuide::class)
            ->where('status', CareGuideStatus::Published)
            ->latestOfMany('published_at');
    }
}
