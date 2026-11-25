<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Disease;
use App\Models\KnowledgeVersion;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    /**
     * H01 - Beranda
     */
    public function home(): View
    {
        $baselineVersion = KnowledgeVersion::where('is_baseline', true)->first();
        $diseaseCount = $baselineVersion ? $baselineVersion->diseases()->count() : 5;
        $symptomCount = $baselineVersion ? $baselineVersion->symptoms()->count() : 19;
        $ruleCount = $baselineVersion ? $baselineVersion->rules()->count() : 5;

        return view('pages.public.home', [
            'diseaseCount' => $diseaseCount,
            'symptomCount' => $symptomCount,
            'ruleCount' => $ruleCount,
        ]);
    }

    /**
     * H02 - Informasi Penyakit
     */
    public function diseases(): View
    {
        $baselineVersion = KnowledgeVersion::where('is_baseline', true)->first();

        $diseases = Disease::query()
            ->when($baselineVersion, static fn ($query) => $query->where('knowledge_version_id', $baselineVersion->id))
            ->with(['rules.symptoms', 'publishedCareGuide.sources'])
            ->orderBy('original_number')
            ->get();

        return view('pages.public.diseases', [
            'diseases' => $diseases,
            'baselineVersion' => $baselineVersion,
        ]);
    }
}
