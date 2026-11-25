<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Symptom extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'knowledge_version_id',
        'code',
        'original_number',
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
     * @return HasMany<RuleCondition, $this>
     */
    public function ruleConditions(): HasMany
    {
        return $this->hasMany(RuleCondition::class);
    }

    /**
     * @return BelongsToMany<Rule, $this>
     */
    public function rules(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class, 'rule_conditions');
    }
}
