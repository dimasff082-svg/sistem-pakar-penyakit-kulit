<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CareGuideStatus;
use App\Enums\DiagnosisStatus;
use App\Http\Controllers\Controller;
use App\Models\CareGuide;
use App\Models\Diagnosis;
use App\Models\Disease;
use App\Models\KnowledgeVersion;
use App\Models\MedicalSource;
use App\Models\Rule;
use App\Models\Symptom;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * H08 - Dashboard Admin
     */
    public function dashboard(): View
    {
        $baselineVersion = KnowledgeVersion::where('is_baseline', true)->first();

        $diseaseCount = $baselineVersion ? $baselineVersion->diseases()->count() : 5;
        $symptomCount = $baselineVersion ? $baselineVersion->symptoms()->count() : 19;
        $ruleCount = $baselineVersion ? $baselineVersion->rules()->count() : 5;

        $totalDiagnoses = Diagnosis::count();
        $matchSingleCount = Diagnosis::where('status', DiagnosisStatus::MatchSingle)->count();
        $matchMultipleCount = Diagnosis::where('status', DiagnosisStatus::MatchMultiple)->count();
        $noMatchCount = Diagnosis::where('status', DiagnosisStatus::NoMatch)->count();

        $pendingCareGuidesCount = CareGuide::where('status', CareGuideStatus::ReviewPending)->count();
        $publishedCareGuidesCount = CareGuide::where('status', CareGuideStatus::Published)->count();

        // Recent anonymous diagnoses (protecting user personal data per PRD Section 9 & 12)
        $recentDiagnoses = Diagnosis::with(['knowledgeVersion'])
            ->latest()
            ->take(8)
            ->get();

        return view('pages.admin.dashboard', [
            'baselineVersion' => $baselineVersion,
            'diseaseCount' => $diseaseCount,
            'symptomCount' => $symptomCount,
            'ruleCount' => $ruleCount,
            'totalDiagnoses' => $totalDiagnoses,
            'matchSingleCount' => $matchSingleCount,
            'matchMultipleCount' => $matchMultipleCount,
            'noMatchCount' => $noMatchCount,
            'pendingCareGuidesCount' => $pendingCareGuidesCount,
            'publishedCareGuidesCount' => $publishedCareGuidesCount,
            'recentDiagnoses' => $recentDiagnoses,
        ]);
    }

    /**
     * H09 - Data Penyakit
     */
    public function diseases(): View
    {
        $baselineVersion = KnowledgeVersion::where('is_baseline', true)->first();
        $diseases = Disease::with(['rules.symptoms', 'careGuides'])
            ->orderBy('original_number')
            ->get();

        return view('pages.admin.diseases', [
            'baselineVersion' => $baselineVersion,
            'diseases' => $diseases,
        ]);
    }

    /**
     * H10 - Data Gejala
     */
    public function symptoms(Request $request): View
    {
        $baselineVersion = KnowledgeVersion::where('is_baseline', true)->first();
        $search = $request->input('search');

        $symptoms = Symptom::with(['rules'])
            ->when($search, static fn ($query, $term) => $query->where('description', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%"))
            ->orderBy('original_number')
            ->get();

        return view('pages.admin.symptoms', [
            'baselineVersion' => $baselineVersion,
            'symptoms' => $symptoms,
            'search' => $search,
        ]);
    }

    /**
     * H11 - Basis Aturan
     */
    public function rules(): View
    {
        $baselineVersion = KnowledgeVersion::where('is_baseline', true)->first();
        $rules = Rule::with(['disease', 'symptoms'])
            ->orderBy('code')
            ->get();

        return view('pages.admin.rules', [
            'baselineVersion' => $baselineVersion,
            'rules' => $rules,
        ]);
    }

    /**
     * H12 - Data Diagnosis (Agregat Anonim)
     */
    public function diagnoses(Request $request): View
    {
        $statusFilter = $request->input('status');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $query = Diagnosis::query()->latest();

        if ($statusFilter && in_array($statusFilter, array_column(DiagnosisStatus::cases(), 'value'), true)) {
            $query->where('status', $statusFilter);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $diagnoses = $query->paginate(15)->withQueryString();

        return view('pages.admin.diagnoses', [
            'diagnoses' => $diagnoses,
            'statusFilter' => $statusFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    /**
     * Riwayat Diagnosis Pengguna (Setiap Pengguna yang Memiliki Akun)
     */
    public function diagnosisHistory(): View
    {
        return view('pages.admin.diagnosis-history');
    }

    /**
     * H13 - Solusi Penanganan & Workflow
     */
    public function careGuides(): View
    {
        $careGuides = CareGuide::with(['disease', 'sources'])
            ->orderBy('disease_id')
            ->orderByDesc('version')
            ->get();

        $medicalSources = MedicalSource::orderBy('title')->get();
        $diseases = Disease::orderBy('original_number')->get();

        return view('pages.admin.care-guides', [
            'careGuides' => $careGuides,
            'medicalSources' => $medicalSources,
            'diseases' => $diseases,
        ]);
    }

    /**
     * Pengelolaan Pengguna (User Management)
     */
    public function users(): View
    {
        return view('pages.admin.users');
    }
}
