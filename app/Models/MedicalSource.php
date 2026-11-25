<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MedicalSource extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'organization',
        'url',
        'accessed_at',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accessed_at' => 'date',
        ];
    }

    /**
     * @return BelongsToMany<CareGuide, $this>
     */
    public function careGuides(): BelongsToMany
    {
        return $this->belongsToMany(CareGuide::class, 'care_guide_sources');
    }
}
