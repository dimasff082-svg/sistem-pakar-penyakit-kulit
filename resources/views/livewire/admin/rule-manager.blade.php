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

    {{-- Top Action Toolbar (Search + Tambah Basis Aturan outside table) --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:max-w-md relative">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari kode aturan atau nama penyakit..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        {{-- Button Tambah Aturan (diletakkan di toolbar atas, bukan di kolom aksi) --}}
        <div class="w-full sm:w-auto flex items-center justify-end gap-3">
            <button type="button" wire:click="openCreateModal"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs sm:text-sm font-bold shadow-sm hover:bg-primary-dark transition active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Basis Aturan</span>
            </button>
        </div>
    </div>

    {{-- Table Basis Aturan dengan Kolom Aksi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4 font-mono">Kode Aturan</th>
                        <th class="py-3.5 px-4">Target Penyakit (THEN)</th>
                        <th class="py-3.5 px-4">Kondisi Gejala (IF ... AND)</th>
                        <th class="py-3.5 px-4 text-center">Syarat</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-center font-bold text-slate-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($rules as $rule)
                        <tr wire:key="rule-{{ $rule->id }}" class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-primary">
                                {{ $rule->code }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $rule->disease->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $rule->disease->code ?? '' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-mono text-xs text-slate-800 bg-slate-50 px-2.5 py-1.5 rounded-lg border border-slate-200/70 max-w-md">
                                    IF
                                    @foreach($rule->symptoms as $index => $sym)
                                        <span class="font-bold text-primary">{{ $sym->code }}</span>
                                        @if(!$loop->last)
                                            <span class="text-slate-500 font-semibold"> AND </span>
                                        @endif
                                    @endforeach
                                    <span class="text-slate-500 font-semibold"> THEN </span>
                                    <span class="font-bold text-emerald-700">{{ $rule->disease->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-semibold text-slate-600">
                                {{ $rule->symptoms->count() }} Gejala
                            </td>
                            <td class="py-3.5 px-4">
                                @if($rule->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            {{-- Kolom Aksi (CRUD: Detail, Edit, Hapus) --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openDetailModal({{ $rule->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition" title="Lihat Detail Logika">
                                        Detail
                                    </button>
                                    <button type="button" wire:click="openEditModal({{ $rule->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition" title="Edit Aturan">
                                        Edit
                                    </button>
                                    <button type="button" wire:click="openDeleteModal({{ $rule->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition" title="Hapus Aturan">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 text-xs sm:text-sm">
                                Tidak ada data aturan inferensi yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rules->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $rules->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL TAMBAH ATURAN --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-4 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                        Tambah Basis Aturan Baru (IF-AND-THEN)
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="createRule" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Aturan *</label>
                            <input type="text" wire:model="create_code" placeholder="Misal: R06"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('create_code') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Target Penyakit (THEN) *</label>
                            <select wire:model="create_disease_id"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                                <option value="">-- Pilih Penyakit Target --</option>
                                @foreach($diseases as $d)
                                    <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                @endforeach
                            </select>
                            @error('create_disease_id') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                            <input type="checkbox" wire:model="create_is_active" class="rounded text-primary focus:ring-primary">
                            <span>Status Aturan Aktif (Dapat dievaluasi oleh mesin inferensi)</span>
                        </label>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block font-semibold text-slate-700">Pilih Gejala Prasyarat (Kondisi AND) *</label>
                            <span class="text-xs text-primary font-bold">{{ count($create_symptom_ids) }} gejala dipilih</span>
                        </div>
                        <div class="max-h-56 overflow-y-auto p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            @foreach($allSymptoms as $sym)
                                <label class="flex items-start gap-2.5 p-1.5 rounded-lg hover:bg-white transition cursor-pointer">
                                    <input type="checkbox" wire:model="create_symptom_ids" value="{{ $sym->id }}"
                                        class="mt-0.5 rounded text-primary focus:ring-primary">
                                    <div class="text-xs leading-tight">
                                        <span class="font-mono font-bold text-primary">{{ $sym->code }}</span>:
                                        <span class="text-slate-800">{{ $sym->description }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('create_symptom_ids') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeCreateModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-primary text-white font-bold hover:bg-primary-dark transition text-xs shadow-xs">
                            Simpan Aturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL EDIT ATURAN --}}
    @if($showEditModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-4 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        Edit Basis Aturan Inferensi
                    </h3>
                    <button type="button" wire:click="closeEditModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="updateRule" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Aturan *</label>
                            <input type="text" wire:model="edit_code"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('edit_code') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Target Penyakit (THEN) *</label>
                            <select wire:model="edit_disease_id"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                                <option value="">-- Pilih Penyakit Target --</option>
                                @foreach($diseases as $d)
                                    <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                @endforeach
                            </select>
                            @error('edit_disease_id') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                            <input type="checkbox" wire:model="edit_is_active" class="rounded text-primary focus:ring-primary">
                            <span>Status Aturan Aktif</span>
                        </label>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block font-semibold text-slate-700">Pilih Gejala Prasyarat (Kondisi AND) *</label>
                            <span class="text-xs text-primary font-bold">{{ count($edit_symptom_ids) }} gejala dipilih</span>
                        </div>
                        <div class="max-h-56 overflow-y-auto p-3 rounded-xl border border-slate-200 bg-slate-50 space-y-2">
                            @foreach($allSymptoms as $sym)
                                <label class="flex items-start gap-2.5 p-1.5 rounded-lg hover:bg-white transition cursor-pointer">
                                    <input type="checkbox" wire:model="edit_symptom_ids" value="{{ (string) $sym->id }}"
                                        class="mt-0.5 rounded text-primary focus:ring-primary">
                                    <div class="text-xs leading-tight">
                                        <span class="font-mono font-bold text-primary">{{ $sym->code }}</span>:
                                        <span class="text-slate-800">{{ $sym->description }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('edit_symptom_ids') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeEditModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition text-xs shadow-xs">
                            Perbarui Aturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL DETAIL ATURAN --}}
    @if($showDetailModal && $detailRule)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-xl w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-md bg-primary text-white font-mono font-bold text-xs">
                            {{ $detailRule->code }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900">
                            Detail Logika Aturan IF–AND–THEN
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDetailModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <div class="space-y-4 text-xs sm:text-sm text-slate-700">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Target Indikasi Penyakit:</div>
                        <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between">
                            <span class="font-bold text-emerald-900 text-sm">{{ $detailRule->disease->name ?? '-' }} ({{ $detailRule->disease->code ?? '' }})</span>
                            <span class="text-xs px-2 py-0.5 rounded font-mono font-semibold {{ $detailRule->is_active ? 'bg-emerald-200 text-emerald-900' : 'bg-slate-200 text-slate-700' }}">
                                {{ $detailRule->is_active ? 'Status: Aktif' : 'Status: Nonaktif' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pernyataan Logika Lengkap:</div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 font-mono text-xs text-slate-800 leading-relaxed overflow-x-auto">
                            IF
                            @foreach($detailRule->symptoms as $sym)
                                <span class="font-bold text-primary">{{ $sym->code }}</span>
                                @if(!$loop->last)
                                    <span class="text-slate-500 font-semibold"> AND </span>
                                @endif
                            @endforeach
                            <span class="text-slate-500 font-semibold"> THEN </span>
                            <span class="font-bold text-emerald-700">{{ $detailRule->disease->name ?? '-' }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Daftar {{ $detailRule->symptoms->count() }} Gejala Wajib Terpenuhi:</div>
                        <div class="space-y-1.5 max-h-48 overflow-y-auto">
                            @foreach($detailRule->symptoms as $sym)
                                <div class="flex items-start gap-2 p-2 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                                    <span class="font-mono font-bold text-primary shrink-0">{{ $sym->code }}</span>
                                    <span class="text-slate-800">{{ $sym->description }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDetailModal"
                        class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition text-xs">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL HAPUS ATURAN --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center gap-3 text-rose-600">
                    <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center font-bold">
                        !
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Basis Aturan?</h3>
                        <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus aturan <strong class="text-slate-900">{{ $deleteRuleCode }}</strong> yang mengarah ke penyakit <strong class="text-slate-900">{{ $deleteDiseaseName }}</strong>?
                </p>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDeleteModal"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteRule"
                        class="px-5 py-2 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700 transition text-xs shadow-xs">
                        Ya, Hapus Aturan
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
