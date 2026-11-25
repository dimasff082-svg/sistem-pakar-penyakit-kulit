<div class="space-y-6">
    {{-- Filter Toolbar --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row gap-3 items-center justify-between">
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <select wire:model.live="statusFilter"
                class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                <option value="">Semua Status Hasil</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                @endforeach
            </select>

            <input type="date" wire:model.live="dateFilter"
                class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">

            @if($statusFilter !== '' || $dateFilter !== '')
                <button type="button" wire:click="$set('statusFilter', ''); $set('dateFilter', '')"
                    class="text-xs font-semibold text-slate-500 hover:text-slate-800 underline">
                    Reset Filter
                </button>
            @endif
        </div>

        <div class="text-xs text-slate-400 font-medium">
            Total: {{ $diagnoses->total() }} Catatan
        </div>
    </div>

    {{-- Diagnosis List --}}
    <div class="space-y-3">
        @forelse($diagnoses as $diagnosis)
            @php
                $res = $diagnosis->result_snapshot_json ?? [];
                $inp = $diagnosis->input_snapshot_json ?? [];
                $matchedDiseases = $res['matched_diseases'] ?? [];
            @endphp
            <div wire:key="history-{{ $diagnosis->id }}"
                class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5 grow">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $diagnosis->status->badgeClasses() }}">
                            {{ $diagnosis->status->label() }}
                        </span>
                        <span class="text-xs text-slate-400 font-mono">
                            #{{ $diagnosis->id }}
                        </span>
                        <span class="text-xs text-slate-500">
                            • {{ $diagnosis->created_at->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <div class="text-sm font-bold text-slate-900">
                        @if(!empty($matchedDiseases))
                            Indikasi: <span class="text-primary">{{ implode(', ', array_column($matchedDiseases, 'name')) }}</span>
                        @else
                            <span class="text-slate-500">Tidak ada aturan yang cocok</span>
                        @endif
                    </div>

                    <div class="text-xs text-slate-500 flex flex-wrap items-center gap-2">
                        <span>Gejala Dipilih: <strong>{{ count($inp['selected_symptom_codes'] ?? []) }}</strong></span>
                        <span>•</span>
                        <span>Versi: <code class="text-slate-600 font-mono">{{ $res['knowledge_version'] ?? 'journal-2025-v1' }}</code></span>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                    <a href="{{ route('diagnosis.show', $diagnosis) }}"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-primary/10 text-primary hover:bg-primary hover:text-white transition">
                        Buka Laporan
                    </a>

                    <button type="button"
                        wire:click="deleteDiagnosis({{ $diagnosis->id }})"
                        wire:confirm="Apakah Anda yakin ingin menghapus catatan riwayat diagnosis ini?"
                        class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
                        title="Hapus riwayat">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-2xl border border-slate-200/80 text-center text-slate-500">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <div class="text-sm font-bold text-slate-800">Belum ada riwayat identifikasi</div>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Anda belum pernah melakukan identifikasi gejala kulit atau catatan sebelumnya telah dihapus.
                </p>
                <div class="mt-4">
                    <a href="{{ route('diagnosis.index') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-primary text-white hover:bg-primary-dark transition shadow-sm">
                        Mulai Identifikasi Pertama
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $diagnoses->links() }}
    </div>
</div>
