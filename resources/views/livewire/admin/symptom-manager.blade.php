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

    {{-- Top Action Toolbar (Search + Tambah Gejala outside table) --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:max-w-md relative">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari kode atau deskripsi gejala..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        {{-- Button Tambah Gejala (diletakkan di toolbar atas, bukan di kolom aksi) --}}
        <div class="w-full sm:w-auto flex items-center justify-end gap-3">
            <button type="button" wire:click="openCreateModal"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs sm:text-sm font-bold shadow-sm hover:bg-primary-dark transition active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Gejala</span>
            </button>
        </div>
    </div>

    {{-- Table Gejala dengan Kolom Aksi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4 font-mono">Kode</th>
                        <th class="py-3.5 px-4">No.</th>
                        <th class="py-3.5 px-4">Deskripsi Gejala Klinis</th>
                        <th class="py-3.5 px-4">Digunakan dalam Aturan</th>
                        <th class="py-3.5 px-4 text-center font-bold text-slate-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($symptoms as $symptom)
                        <tr wire:key="symptom-{{ $symptom->id }}" class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-primary">
                                {{ $symptom->code }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 font-mono">
                                #{{ $symptom->original_number }}
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-900">
                                {{ $symptom->description }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if($symptom->rules->isNotEmpty())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($symptom->rules as $r)
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-mono text-[11px] font-semibold border border-slate-200">
                                                {{ $r->code }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs italic">-</span>
                                @endif
                            </td>
                            {{-- Kolom Aksi (CRUD: Detail, Edit, Hapus) --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openDetailModal({{ $symptom->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition" title="Lihat Detail">
                                        Detail
                                    </button>
                                    <button type="button" wire:click="openEditModal({{ $symptom->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition" title="Edit Gejala">
                                        Edit
                                    </button>
                                    <button type="button" wire:click="openDeleteModal({{ $symptom->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition" title="Hapus Gejala">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 text-xs sm:text-sm">
                                Tidak ada data gejala yang sesuai dengan kata kunci pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($symptoms->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $symptoms->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL TAMBAH GEJALA --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                        Tambah Data Gejala Klinis Baru
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="createSymptom" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Gejala *</label>
                            <input type="text" wire:model="create_code" placeholder="Misal: G39"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-mono focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('create_code') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nomor Urut *</label>
                            <input type="number" wire:model="create_original_number"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-mono focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('create_original_number') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Gejala Klinis *</label>
                        <textarea wire:model="create_description" rows="3" placeholder="Deskripsi keluhan klinis yang dialami pasien..."
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        @error('create_description') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeCreateModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-primary text-white font-bold hover:bg-primary-dark transition text-xs shadow-xs">
                            Simpan Gejala
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL EDIT GEJALA --}}
    @if($showEditModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        Edit Data Gejala Klinis
                    </h3>
                    <button type="button" wire:click="closeEditModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="updateSymptom" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Gejala *</label>
                            <input type="text" wire:model="edit_code"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-mono focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('edit_code') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nomor Urut *</label>
                            <input type="number" wire:model="edit_original_number"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-mono focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('edit_original_number') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Gejala Klinis *</label>
                        <textarea wire:model="edit_description" rows="3"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        @error('edit_description') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeEditModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition text-xs shadow-xs">
                            Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL DETAIL GEJALA --}}
    @if($showDetailModal && $detailSymptom)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-md bg-primary text-white font-mono font-bold text-xs">
                            {{ $detailSymptom->code }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900">
                            Detail Gejala Klinis
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDetailModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <div class="space-y-4 text-xs sm:text-sm text-slate-700">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Deskripsi Klinis</div>
                        <p class="mt-1 leading-relaxed text-slate-900 bg-slate-50 p-3 rounded-xl border border-slate-100 font-medium">
                            {{ $detailSymptom->description }}
                        </p>
                    </div>

                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Digunakan pada Aturan Inferensi:</div>
                        @if($detailSymptom->rules->isNotEmpty())
                            <div class="space-y-1.5">
                                @foreach($detailSymptom->rules as $r)
                                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-100">
                                        <div class="font-mono font-bold text-primary">{{ $r->code }}</div>
                                        <div class="text-slate-800">Menghasilkan indikasi: <strong class="text-emerald-700">{{ $r->disease->name }}</strong></div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-slate-400 italic">Gejala ini belum dikaitkan dengan aturan manapun.</div>
                        @endif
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

    {{-- MODAL HAPUS GEJALA --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center gap-3 text-rose-600">
                    <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center font-bold">
                        !
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Data Gejala?</h3>
                        <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus gejala <strong class="text-slate-900">{{ $deleteSymptomDescription }}</strong>?
                </p>

                @if($deleteRuleCount > 0)
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 space-y-1">
                        <div class="font-bold">Peringatan: Gejala Digunakan dalam Basis Aturan!</div>
                        <div>Gejala ini merupakan syarat kondisi pada <strong>{{ $deleteRuleCount }} aturan inferensi</strong> aktif. Menghapusnya akan menghapus relasi syarat kondisi pada aturan tersebut.</div>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDeleteModal"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteSymptom"
                        class="px-5 py-2 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700 transition text-xs shadow-xs">
                        Ya, Hapus Gejala
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
