<div class="space-y-6">
    {{-- Flash Message --}}
    @if(session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" wire:click="$refresh" class="text-emerald-600 hover:text-emerald-900 text-xs">✕</button>
        </div>
    @endif

    {{-- Widget Statistik Konsultasi Pengguna --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Konsultasi</div>
            <div class="mt-1 flex items-baseline gap-2">
                <div class="text-2xl font-black text-slate-900">{{ number_format($totalCount) }}</div>
                <div class="text-xs text-slate-500">catatan</div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pengguna Berkonsultasi</div>
            <div class="mt-1 flex items-baseline gap-2">
                <div class="text-2xl font-black text-primary">{{ number_format($distinctUsersCount) }}</div>
                <div class="text-xs text-slate-500">akun aktif</div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Terindikasi Penyakit</div>
            <div class="mt-1 flex items-baseline gap-2">
                <div class="text-2xl font-black text-emerald-600">{{ number_format($matchedCount) }}</div>
                <div class="text-xs text-emerald-700">aturan cocok</div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tanpa Indikasi</div>
            <div class="mt-1 flex items-baseline gap-2">
                <div class="text-2xl font-black text-amber-600">{{ number_format($noMatchCount) }}</div>
                <div class="text-xs text-amber-700">tidak cocok</div>
            </div>
        </div>
    </div>

    {{-- Toolbar Filter & Pencarian Pengguna --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5 grow">
            {{-- Cari Nama / Email / ID --}}
            <div class="w-full sm:w-60 relative">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari pengguna, email, #ID..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            {{-- Filter Akun Pengguna --}}
            <select wire:model.live="userFilter"
                class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                <option value="">Semua Akun Pasien</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>

            {{-- Filter Status --}}
            <select wire:model.live="statusFilter"
                class="px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                <option value="">Semua Status Hasil</option>
                @foreach(\App\Enums\DiagnosisStatus::cases() as $st)
                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                @endforeach
            </select>

            {{-- Filter Tanggal --}}
            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                <span>Dari:</span>
                <input type="date" wire:model.live="dateFrom"
                    class="px-2.5 py-1.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-primary focus:outline-none">
            </div>

            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                <span>Sampai:</span>
                <input type="date" wire:model.live="dateTo"
                    class="px-2.5 py-1.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-primary focus:outline-none">
            </div>

            @if(!empty($search) || !empty($userFilter) || !empty($statusFilter) || !empty($dateFrom) || !empty($dateTo))
                <button type="button" wire:click="resetFilters"
                    class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-semibold transition">
                    Reset Filter
                </button>
            @endif
        </div>

        <div class="text-xs text-slate-400 font-medium">
            Total Ditemukan: {{ $diagnoses->total() }} Catatan
        </div>
    </div>

    {{-- Tabel Riwayat Diagnosis Pengguna --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4 font-mono">ID</th>
                        <th class="py-3.5 px-4">Pengguna / Pasien</th>
                        <th class="py-3.5 px-4">Waktu Konsultasi</th>
                        <th class="py-3.5 px-4">Status Hasil</th>
                        <th class="py-3.5 px-4">Gejala Dipilih</th>
                        <th class="py-3.5 px-4">Hasil Indikasi Penyakit</th>
                        <th class="py-3.5 px-4 text-center font-bold text-slate-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($diagnoses as $diag)
                        @php
                            $res = $diag->result_snapshot_json ?? [];
                            $inp = $diag->input_snapshot_json ?? [];
                            $matchedDiseases = $res['matched_diseases'] ?? [];
                            $user = $diag->user;
                        @endphp
                        <tr wire:key="diag-{{ $diag->id }}" class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-500">
                                #{{ $diag->id }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-primary/10 text-primary font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ $user ? strtoupper(substr($user->name, 0, 2)) : '?' }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $user->name ?? 'Pengguna Dihapus' }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">{{ $user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 text-xs">
                                <div>{{ $diag->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-slate-400 font-mono text-[11px]">{{ $diag->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $diag->status->badgeClasses() }}">
                                    {{ $diag->status->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-mono text-xs font-semibold text-slate-800">
                                    {{ implode(', ', $inp['selected_symptom_codes'] ?? []) }}
                                </div>
                                <div class="text-[11px] text-slate-400">({{ count($inp['selected_symptom_codes'] ?? []) }} keluhan dipilih)</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if(!empty($matchedDiseases))
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($matchedDiseases as $md)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold bg-primary/10 text-primary">
                                                {{ $md['name'] }} ({{ $md['code'] }})
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs italic">Tidak ada aturan cocok</span>
                                @endif
                            </td>
                            {{-- Kolom Aksi --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openDetailModal({{ $diag->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-primary/10 text-primary hover:bg-primary/20 text-xs font-semibold transition" title="Lihat Rekam Medis Lengkap">
                                        Detail
                                    </button>
                                    <button type="button" wire:click="openDeleteModal({{ $diag->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition" title="Hapus Riwayat">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400 text-xs sm:text-sm">
                                Belum ada riwayat diagnosis pengguna yang sesuai dengan filter pencarian.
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

    {{-- MODAL DETAIL KONSULTASI PENGGUNA --}}
    @if($showDetailModal && $detailDiagnosis)
        @php
            $res = $detailDiagnosis->result_snapshot_json ?? [];
            $inp = $detailDiagnosis->input_snapshot_json ?? [];
            $matchedDiseases = $res['matched_diseases'] ?? [];
            $careGuides = $res['care_guides'] ?? [];
            $evaluatedRules = $res['evaluated_rules'] ?? [];
        @endphp
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-5 my-8 max-h-[90vh] overflow-y-auto">
                {{-- Header Modal --}}
                <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-bold">
                                Kasus #{{ $detailDiagnosis->id }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $detailDiagnosis->status->badgeClasses() }}">
                                {{ $detailDiagnosis->status->label() }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mt-1">
                            Lembar Rekam Hasil Konsultasi Pasien
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDetailModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                {{-- Detail Pasien & Waktu --}}
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Identitas Pasien / Pengguna</div>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $detailDiagnosis->user->name ?? 'Pengguna Dihapus' }}</div>
                        <div class="text-slate-600 font-mono">{{ $detailDiagnosis->user->email ?? '-' }}</div>
                        <div class="mt-1">
                            <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 font-semibold text-[10px]">
                                Peran: {{ $detailDiagnosis->user?->role?->label() ?? 'Pasien' }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Waktu Konsultasi</div>
                        <div class="font-bold text-slate-800 text-sm mt-0.5">{{ $detailDiagnosis->created_at->translatedFormat('l, d F Y') }}</div>
                        <div class="text-slate-600 font-mono">{{ $detailDiagnosis->created_at->format('H:i:s') }} WIB</div>
                        <div class="text-[11px] text-slate-400 mt-1 font-mono">Versi Basis: {{ $res['knowledge_version'] ?? 'journal-2025-v1' }}</div>
                    </div>
                </div>

                {{-- Gejala Klinis yang Dipilih --}}
                <div>
                    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Gejala Klinis yang Dialami Pasien ({{ count($inp['selected_symptom_codes'] ?? []) }} Gejala):
                    </div>
                    <div class="space-y-1.5 max-h-40 overflow-y-auto p-3 bg-slate-50 rounded-xl border border-slate-200">
                        @foreach($inp['selected_symptoms'] ?? [] as $sym)
                            <div class="flex items-start gap-2 text-xs text-slate-800">
                                <span class="font-mono font-bold text-primary shrink-0">{{ $sym['code'] ?? '-' }}</span>
                                <span>{{ $sym['description'] ?? '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Hasil Inferensi & Aturan Cocok --}}
                <div>
                    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Hasil Evaluasi Mesin Inferensi Forward Chaining:
                    </div>
                    @if(!empty($matchedDiseases))
                        <div class="space-y-2">
                            @foreach($matchedDiseases as $md)
                                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200">
                                    <div class="flex items-center justify-between">
                                        <div class="font-bold text-emerald-900 text-sm">
                                            {{ $md['name'] }} ({{ $md['code'] }})
                                        </div>
                                        <span class="px-2 py-0.5 rounded bg-emerald-200 text-emerald-900 text-[10px] font-mono font-bold">
                                            Aturan: {{ $md['matched_rule_code'] ?? '-' }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-emerald-800 mt-1">
                                        {{ $md['description'] ?? 'Indikasi terdeteksi memenuhi seluruh kondisi konjungtif (AND) pada aturan.' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                            <strong>Tidak Ada Aturan yang Terpenuhi Secara Penuh:</strong> Kombinasi gejala yang dipilih pasien tidak memenuhi seluruh kondisi konjungtif (AND) dari 5 aturan deterministik baseline. Pasien disarankan melakukan konsultasi langsung dengan dokter spesialis kulit.
                        </div>
                    @endif
                </div>

                {{-- Rekomendasi Solusi Penanganan Medis --}}
                @if(!empty($careGuides))
                    <div>
                        <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                            Panduan Solusi Penanganan yang Ditampilkan ke Pasien:
                        </div>
                        <div class="space-y-3">
                            @foreach($careGuides as $cg)
                                <div class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-200 text-xs text-slate-800 space-y-2">
                                    <div class="font-bold text-blue-900 text-sm flex items-center justify-between">
                                        <span>{{ $cg['title'] }}</span>
                                        <span class="text-[10px] font-mono text-blue-700 bg-blue-100 px-2 py-0.5 rounded">v{{ $cg['version'] }}</span>
                                    </div>
                                    <p class="text-slate-600">{{ $cg['summary'] }}</p>
                                    @if(!empty($cg['reviewer_name']))
                                        <div class="text-[11px] text-slate-500 pt-1.5 border-t border-blue-200/60">
                                            Penelaah Medis: <strong class="text-slate-700">{{ $cg['reviewer_name'] }}</strong> ({{ $cg['reviewer_credentials'] }})
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Footer Modal --}}
                <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDetailModal"
                        class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition text-xs">
                        Tutup Lembar Rekam
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL HAPUS RIWAYAT --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center gap-3 text-rose-600">
                    <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center font-bold">
                        !
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Riwayat Diagnosis?</h3>
                        <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus catatan riwayat diagnosis <strong class="text-slate-900">{{ $deleteDiagnosisInfo }}</strong>?
                </p>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDeleteModal"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteDiagnosis"
                        class="px-5 py-2 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700 transition text-xs shadow-xs">
                        Ya, Hapus Riwayat
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
