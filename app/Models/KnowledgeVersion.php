<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KnowledgeVersion extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'version_code',
        'label',
        'source_reference',
        'status',
        'checksum',
        'is_baseline',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_baseline' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Disease, $this>
     */
    public function diseases(): HasMany
    {
        return $this->hasMany(Disease::class);
    }

    /**
     * @return HasMany<Symptom, $this>
     */
    public function symptoms(): HasMany
    {
        return $this->hasMany(Symptom::class);
    }

    /**
     * @return HasMany<Rule, $this>
     */
    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    /**
     * @return HasMany<Diagnosis, $this>
     */
    public function diagnoses(): HasMany
    {
        return $this->hasMany(Diagnosis::class);
    }
}
