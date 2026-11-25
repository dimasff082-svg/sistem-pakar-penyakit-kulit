<x-layouts.admin title="Dashboard Admin & Pakar Medis">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Dashboard Pakar & Sistem Pengetahuan
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-600">
                Pemantauan statistik penggunaan, integritas basis pengetahuan baseline, dan status validasi klinis
            </p>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penyakit Baseline</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $diseaseCount }}</div>
                <div class="text-[11px] text-emerald-600 mt-1 font-medium">✓ Terkunci Sesuai Jurnal</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Gejala Baku</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $symptomCount }}</div>
                <div class="text-[11px] text-emerald-600 mt-1 font-medium">✓ G20 - G38 Terverifikasi</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Aturan IF-AND-THEN</div>
                <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $ruleCount }}</div>
                <div class="text-[11px] text-emerald-600 mt-1 font-medium">✓ 19 Relasi Kondisi</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Diagnosis</div>
                <div class="text-3xl font-extrabold text-primary mt-2">{{ $totalDiagnoses }}</div>
                <div class="text-[11px] text-slate-500 mt-1">Konsultasi Anonim</div>
            </div>
        </div>

        {{-- Inference Result Distribution --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Cocok Tunggal (Match Single)</span>
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                </div>
                <div class="text-2xl font-bold text-slate-900">{{ $matchSingleCount }}</div>
                <p class="text-xs text-slate-500 mt-1">Kasus memenuhi tepat 1 aturan penyakit</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-amber-800 uppercase tracking-wider">Cocok Ganda (Match Multiple)</span>
                    <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                </div>
                <div class="text-2xl font-bold text-slate-900">{{ $matchMultipleCount }}</div>
                <p class="text-xs text-slate-500 mt-1">Gejala melengkapi lebih dari 1 aturan penyakit</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Tidak Cocok (No Match)</span>
                    <span class="w-3 h-3 rounded-full bg-slate-400"></span>
                </div>
                <div class="text-2xl font-bold text-slate-900">{{ $noMatchCount }}</div>
                <p class="text-xs text-slate-500 mt-1">Gejala tidak melengkapi aturan penuh jurnal</p>
            </div>
        </div>

        {{-- Clinical Validation Notice & Workflow Status --}}
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Status Validasi Klinis Solusi Penanganan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tata kelola penerbitan konten penanganan awal sesuai kaidah medis</p>
                </div>
                <a href="{{ route('admin.care-guides') }}" class="text-xs font-semibold text-primary hover:underline">
                    Kelola Panduan di Modul Solusi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="text-xs text-slate-500">Draf Menunggu Validasi Klinis Dokter:</div>
                    <div class="text-xl font-bold text-slate-900 mt-1">{{ $pendingCareGuidesCount }} Panduan</div>
                </div>

                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                    <div class="text-xs text-emerald-700">Panduan Resmi Terpublikasi (Tayang ke Pasien):</div>
                    <div class="text-xl font-bold text-emerald-900 mt-1">{{ $publishedCareGuidesCount }} Panduan</div>
                </div>
            </div>
        </div>

        {{-- Recent Anonymous Inferences --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Aktivitas Inferensi Terbaru (Anonim)</h3>
                <a href="{{ route('admin.diagnoses') }}" class="text-xs font-semibold text-primary hover:underline">
                    Lihat Semua Log &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 px-3">Waktu</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3">Gejala Terpilih</th>
                            <th class="py-2.5 px-3">Hasil Indikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($recentDiagnoses as $diag)
                            @php
                                $res = $diag->result_snapshot_json ?? [];
                                $inp = $diag->input_snapshot_json ?? [];
                                $matchedDiseases = $res['matched_diseases'] ?? [];
                            @endphp
                            <tr>
                                <td class="py-2.5 px-3 text-slate-500 font-mono">
                                    {{ $diag->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold border {{ $diag->status->badgeClasses() }}">
                                        {{ $diag->status->label() }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 font-mono">
                                    {{ implode(', ', $inp['selected_symptom_codes'] ?? []) }}
                                </td>
                                <td class="py-2.5 px-3 font-medium">
                                    @if(!empty($matchedDiseases))
                                        <span class="text-primary">{{ implode(', ', array_column($matchedDiseases, 'name')) }}</span>
                                    @else
                                        <span class="text-slate-400">Tidak ada cocok</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada diagnosis yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
