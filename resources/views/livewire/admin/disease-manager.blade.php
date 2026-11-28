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

    @if(session()->has('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- Top Action Toolbar (Search + Tambah Penyakit outside table) --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:max-w-md relative">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari kode, nama, atau deskripsi penyakit..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        {{-- Button Tambah Penyakit (diletakkan di toolbar atas, bukan di kolom aksi) --}}
        <div class="w-full sm:w-auto flex items-center justify-end gap-3">
            <button type="button" wire:click="openCreateModal"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs sm:text-sm font-bold shadow-sm hover:bg-primary-dark transition active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Penyakit</span>
            </button>
        </div>
    </div>

    {{-- Table Penyakit dengan Kolom Aksi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4 font-mono">Kode</th>
                        <th class="py-3.5 px-4">No.</th>
                        <th class="py-3.5 px-4">Nama Penyakit</th>
                        <th class="py-3.5 px-4">Aturan IF-AND-THEN</th>
                        <th class="py-3.5 px-4">Status Solusi</th>
                        <th class="py-3.5 px-4 text-center font-bold text-slate-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($diseases as $disease)
                        @php
                            $rule = $disease->rules->first();
                            $guide = $disease->careGuides->where('status', \App\Enums\CareGuideStatus::Published)->first();
                        @endphp
                        <tr wire:key="disease-{{ $disease->id }}" class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-primary">
                                {{ $disease->code }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 font-mono">
                                #{{ $disease->original_number }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $disease->name }}</div>
                                <div class="text-xs text-slate-500 max-w-sm line-clamp-1 mt-0.5">{{ $disease->description ?? 'Belum ada deskripsi klinis' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($rule)
                                    <div class="font-mono text-xs font-semibold text-slate-800">
                                        {{ $rule->code }}: {{ implode(' & ', $rule->symptoms->pluck('code')->all()) }}
                                    </div>
                                    <div class="text-[11px] text-slate-400">({{ $rule->symptoms->count() }} syarat gejala)</div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum ada aturan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($guide)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Terpublikasi (v{{ $guide->version }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                        Menunggu Telaah
                                    </span>
                                @endif
                            </td>
                            {{-- Kolom Aksi (CRUD: Detail, Edit, Hapus) --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openDetailModal({{ $disease->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition" title="Lihat Detail">
                                        Detail
                                    </button>
                                    <button type="button" wire:click="openEditModal({{ $disease->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition" title="Edit Penyakit">
                                        Edit
                                    </button>
                                    <button type="button" wire:click="openDeleteModal({{ $disease->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition" title="Hapus Penyakit">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 text-xs sm:text-sm">
                                Tidak ada data penyakit yang sesuai dengan kata kunci pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($diseases->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $diseases->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL TAMBAH PENYAKIT --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                        Tambah Data Penyakit Kulit Baru
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="createDisease" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Penyakit *</label>
                            <input type="text" wire:model="create_code" placeholder="Misal: P06"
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
                        <label class="block font-semibold text-slate-700 mb-1">Nama Penyakit Kulit *</label>
                        <input type="text" wire:model="create_name" placeholder="Misal: Dermatitis Kontak"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                        @error('create_name') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Medis / Klinis</label>
                        <textarea wire:model="create_description" rows="3" placeholder="Penjelasan umum penyakit, karakteristik ruam, dsb."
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
                            Simpan Penyakit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL EDIT PENYAKIT --}}
    @if($showEditModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4 my-8">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        Edit Data Penyakit Kulit
                    </h3>
                    <button type="button" wire:click="closeEditModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="updateDisease" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kode Penyakit *</label>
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
                        <label class="block font-semibold text-slate-700 mb-1">Nama Penyakit Kulit *</label>
                        <input type="text" wire:model="edit_name"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                        @error('edit_name') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Deskripsi Medis / Klinis</label>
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

    {{-- MODAL DETAIL PENYAKIT --}}
    @if($showDetailModal && $detailDisease)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-xl w-full p-6 space-y-4 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-md bg-primary text-white font-mono font-bold text-xs">
                            {{ $detailDisease->code }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900">
                            {{ $detailDisease->name }}
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDetailModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <div class="space-y-4 text-xs sm:text-sm text-slate-700">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Deskripsi Medis</div>
                        <p class="mt-1 leading-relaxed text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            {{ $detailDisease->description ?: 'Belum ada penjelasan detail.' }}
                        </p>
                    </div>

                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Aturan Inferensi Forward Chaining Terkait</div>
                        @if($detailDisease->rules->isNotEmpty())
                            <div class="space-y-2">
                                @foreach($detailDisease->rules as $r)
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                        <div class="font-mono font-bold text-primary text-xs mb-1">{{ $r->code }} (Status: {{ $r->is_active ? 'Aktif' : 'Nonaktif' }})</div>
                                        <div class="text-xs text-slate-600 font-mono">
                                            IF {{ implode(' AND ', $r->symptoms->pluck('code')->all()) }} THEN {{ $detailDisease->name }}
                                        </div>
                                        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-[11px] text-slate-700">
                                            @foreach($r->symptoms as $sym)
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-mono font-bold text-primary">{{ $sym->code }}:</span>
                                                    <span>{{ $sym->description }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-slate-400 italic">Belum ada aturan yang mengarah ke penyakit ini.</div>
                        @endif
                    </div>

                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Panduan Edukasi & Penanganan Awal</div>
                        @if($detailDisease->careGuides->isNotEmpty())
                            <div class="space-y-1.5">
                                @foreach($detailDisease->careGuides as $cg)
                                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                                        <div class="font-semibold text-slate-800">{{ $cg->title }} (v{{ $cg->version }})</div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $cg->status === \App\Enums\CareGuideStatus::Published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $cg->status->label() }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-slate-400 italic">Belum ada dokumen solusi penanganan.</div>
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

    {{-- MODAL HAPUS PENYAKIT --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center gap-3 text-rose-600">
                    <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center font-bold">
                        !
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Data Penyakit?</h3>
                        <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus penyakit <strong class="text-slate-900">{{ $deleteDiseaseName }}</strong>?
                </p>

                @if($deleteRuleCount > 0 || $deleteGuideCount > 0)
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 space-y-1">
                        <div class="font-bold">Perhatian: Entitas Terkait Terdeteksi!</div>
                        <div>Penyakit ini memiliki <strong>{{ $deleteRuleCount }} aturan</strong> dan <strong>{{ $deleteGuideCount }} panduan penanganan</strong> yang juga akan terhapus secara beruntun (*cascade delete*).</div>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDeleteModal"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteDisease"
                        class="px-5 py-2 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700 transition text-xs shadow-xs">
                        Ya, Hapus Penyakit
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
