<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareGuideSource extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'care_guide_id',
        'medical_source_id',
    ];

    /**
     * @return BelongsTo<CareGuide, $this>
     */
    public function careGuide(): BelongsTo
    {
        return $this->belongsTo(CareGuide::class);
    }

    /**
     * @return BelongsTo<MedicalSource, $this>
     */
    public function medicalSource(): BelongsTo
    {
        return $this->belongsTo(MedicalSource::class);
    }
}
