<x-layouts.admin title="Data Diagnosis Anonim — Panel Admin & Pakar">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Data Diagnosis Anonim
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Log agregat penggunaan sistem pakar dan evaluasi aturan tanpa mengekspos identitas pribadi pasien (PRD §9 & §18)
                </p>
            </div>
        </div>

        {{-- Filter Toolbar --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.diagnoses') }}" class="flex flex-wrap items-center gap-2">
                <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="">Semua Status</option>
                    @foreach(\App\Enums\DiagnosisStatus::cases() as $st)
                        <option value="{{ $st->value }}" {{ ($statusFilter ?? '') === $st->value ? 'selected' : '' }}>
                            {{ $st->label() }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-1.5 text-xs text-slate-500">
                    <span>Dari:</span>
                    <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}"
                        class="px-2.5 py-1.5 rounded-xl border border-slate-300 text-xs">
                </div>

                <div class="flex items-center gap-1.5 text-xs text-slate-500">
                    <span>Sampai:</span>
                    <input type="date" name="date_to" value="{{ $dateTo ?? '' }}"
                        class="px-2.5 py-1.5 rounded-xl border border-slate-300 text-xs">
                </div>

                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-xl text-xs font-semibold hover:bg-primary-dark transition">
                    Filter
                </button>

                @if(!empty($statusFilter) || !empty($dateFrom) || !empty($dateTo))
                    <a href="{{ route('admin.diagnoses') }}" class="text-xs text-slate-500 hover:text-slate-800 underline px-2">
                        Reset
                    </a>
                @endif
            </form>

            <div class="text-xs text-slate-400 font-medium">
                Total: {{ $diagnoses->total() }} Record
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">ID Kasus</th>
                            <th class="py-3 px-4">Waktu Konsultasi</th>
                            <th class="py-3 px-4">Status Inferensi</th>
                            <th class="py-3 px-4">Gejala Terpilih</th>
                            <th class="py-3 px-4">Hasil Indikasi</th>
                            <th class="py-3 px-4">Versi Basis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($diagnoses as $diag)
                            @php
                                $res = $diag->result_snapshot_json ?? [];
                                $inp = $diag->input_snapshot_json ?? [];
                                $matchedDiseases = $res['matched_diseases'] ?? [];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 font-mono font-bold text-slate-500">
                                    #{{ $diag->id }}
                                </td>
                                <td class="py-3 px-4 text-slate-500">
                                    {{ $diag->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold border {{ $diag->status->badgeClasses() }}">
                                        {{ $diag->status->label() }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs">
                                    {{ implode(', ', $inp['selected_symptom_codes'] ?? []) }}
                                    <span class="text-slate-400 font-sans">({{ count($inp['selected_symptom_codes'] ?? []) }} gejala)</span>
                                </td>
                                <td class="py-3 px-4 font-medium">
                                    @if(!empty($matchedDiseases))
                                        <span class="text-primary font-bold">{{ implode(', ', array_column($matchedDiseases, 'name')) }}</span>
                                    @else
                                        <span class="text-slate-400 text-xs">Tidak ada aturan cocok</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-slate-500">
                                    {{ $res['knowledge_version'] ?? 'journal-2025-v1' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                    Belum ada catatan diagnosis yang sesuai dengan kriteria filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($diagnoses->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $diagnoses->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
