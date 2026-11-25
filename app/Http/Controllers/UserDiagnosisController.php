<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserDiagnosisController extends Controller
{
    /**
     * H05 - Form Diagnosis
     */
    public function index(): View
    {
        return view('pages.user.diagnosis');
    }

    /**
     * H06 - Hasil Diagnosis
     */
    public function show(Request $request, Diagnosis $diagnosis): View
    {
        // Enforce object-level owner check via DiagnosisPolicy
        Gate::authorize('view', $diagnosis);

        return view('pages.user.diagnosis-result', [
            'diagnosis' => $diagnosis,
            'inputSnapshot' => $diagnosis->input_snapshot_json,
            'resultSnapshot' => $diagnosis->result_snapshot_json,
        ]);
    }

    /**
     * H07 - Riwayat Diagnosis
     */
    public function history(): View
    {
        return view('pages.user.diagnosis-history');
    }

    /**
     * Soft delete diagnosis (user ownership verified via policy)
     */
    public function destroy(Diagnosis $diagnosis): RedirectResponse
    {
        Gate::authorize('delete', $diagnosis);

        $diagnosis->delete();

        return redirect()->route('diagnosis.history')
            ->with('success', 'Catatan riwayat diagnosis berhasil dihapus.');
    }
}
