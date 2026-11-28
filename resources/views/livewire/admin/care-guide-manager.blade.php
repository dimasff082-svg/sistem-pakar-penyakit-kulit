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

    {{-- Top Action Toolbar (Search + Filter + Tambah Solusi outside table) --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <div class="flex flex-col sm:flex-row items-center gap-2.5 grow">
            <div class="w-full sm:max-w-xs relative">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari judul atau ringkasan solusi..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select wire:model.live="diseaseFilter"
                class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                <option value="">Semua Penyakit</option>
                @foreach($diseases as $d)
                    <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                @endforeach
            </select>

            <select wire:model.live="statusFilter"
                class="w-full sm:w-auto px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                <option value="">Semua Status</option>
                @foreach(\App\Enums\CareGuideStatus::cases() as $st)
                    <option value="{{ $st->value }}">{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>

        {{-- Button Tambah Solusi (diletakkan di toolbar atas, bukan di kolom aksi) --}}
        <div class="flex items-center justify-end shrink-0">
            <button type="button" wire:click="openCreateModal"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs sm:text-sm font-bold shadow-sm hover:bg-primary-dark transition active:scale-95">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Solusi Penanganan</span>
            </button>
        </div>
    </div>

    {{-- Tabel Solusi Penanganan dengan Kolom Aksi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Penyakit Target</th>
                        <th class="py-3.5 px-4">Judul Solusi Edukasi</th>
                        <th class="py-3.5 px-4 text-center font-mono">Versi</th>
                        <th class="py-3.5 px-4">Status Validasi</th>
                        <th class="py-3.5 px-4">Penelaah / Penulis</th>
                        <th class="py-3.5 px-4 text-center font-bold text-slate-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($careGuides as $guide)
                        @php
                            $statusBadge = match($guide->status) {
                                \App\Enums\CareGuideStatus::Draft => 'bg-slate-100 text-slate-700 border-slate-300',
                                \App\Enums\CareGuideStatus::ReviewPending => 'bg-amber-100 text-amber-800 border-amber-300',
                                \App\Enums\CareGuideStatus::Approved => 'bg-blue-100 text-blue-800 border-blue-300',
                                \App\Enums\CareGuideStatus::Published => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                default => 'bg-slate-100 text-slate-700 border-slate-300',
                            };
                        @endphp
                        <tr wire:key="guide-{{ $guide->id }}" class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-primary/10 text-primary font-mono text-xs font-bold">
                                        {{ $guide->disease->code ?? '-' }}
                                    </span>
                                    <span class="font-bold text-slate-900">{{ $guide->disease->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $guide->title }}</div>
                                <div class="text-xs text-slate-500 max-w-sm line-clamp-1 mt-0.5">{{ $guide->summary }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-semibold text-slate-600">
                                v{{ $guide->version }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                                    {{ $guide->status->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if($guide->reviewer_name)
                                    <div class="font-semibold text-slate-800">{{ $guide->reviewer_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $guide->reviewer_credentials }}</div>
                                @else
                                    <div class="text-slate-500">Penulis: {{ $guide->authored_by }}</div>
                                    <div class="text-[11px] text-amber-600 font-medium">Belum ditelaah dokter</div>
                                @endif
                            </td>
                            {{-- Kolom Aksi (CRUD: Detail, Edit, Workflow Actions, Hapus) --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
                                    <button type="button" wire:click="openDetailModal({{ $guide->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition" title="Pratinjau Lembar Edukasi">
                                        Pratinjau
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $guide->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold transition" title="Edit Konten Panduan">
                                        Edit
                                    </button>

                                    {{-- Workflow status action buttons --}}
                                    @if($guide->status === \App\Enums\CareGuideStatus::Draft)
                                        <button type="button" wire:click="submitForReview({{ $guide->id }})"
                                            class="px-2.5 py-1.5 rounded-lg bg-amber-500 text-white hover:bg-amber-600 text-xs font-semibold transition" title="Ajukan Telaah Klinis">
                                            Ajukan
                                        </button>
                                    @endif

                                    @if($guide->status === \App\Enums\CareGuideStatus::ReviewPending || $guide->status === \App\Enums\CareGuideStatus::Draft)
                                        <button type="button" wire:click="openApprovalModal({{ $guide->id }})"
                                            class="px-2.5 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-xs font-semibold transition" title="Catat Persetujuan Medis">
                                            Validasi
                                        </button>
                                    @endif

                                    @if($guide->status === \App\Enums\CareGuideStatus::Approved)
                                        <button type="button" wire:click="publishGuide({{ $guide->id }})"
                                            class="px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 text-xs font-semibold transition" title="Terbitkan ke Laporan Pasien">
                                            Publish
                                        </button>
                                    @endif

                                    <button type="button" wire:click="openDeleteModal({{ $guide->id }})"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition" title="Hapus Panduan">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 text-xs sm:text-sm">
                                Tidak ada data solusi penanganan yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($careGuides->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $careGuides->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL TAMBAH SOLUSI PENANGANAN --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-4 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                        Tambah Solusi Penanganan & Panduan Edukasi Baru
                    </h3>
                    <button type="button" wire:click="closeCreateModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="createGuide" class="space-y-4 text-xs sm:text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-700 mb-1">Penyakit Target *</label>
                            <select wire:model.live="create_disease_id"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                                <option value="">-- Pilih Penyakit --</option>
                                @foreach($diseases as $d)
                                    <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                @endforeach
                            </select>
                            @error('create_disease_id') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Versi Dokumen *</label>
                            <input type="number" wire:model="create_version" min="1"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('create_version') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Judul Panduan Edukasi *</label>
                        <input type="text" wire:model="create_title" placeholder="Misal: Panduan Edukasi & Penanganan Awal Cacar"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                        @error('create_title') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Ringkasan Medis / Edukasi Pasien *</label>
                        <textarea wire:model="create_summary" rows="2" placeholder="Penjelasan singkat dan padat mengenai penyakit ini bagi pasien..."
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        @error('create_summary') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Pertolongan Pertama (1 langkah per baris) *</label>
                            <textarea wire:model="create_first_aid_steps_text" rows="4" placeholder="Kompres dingin area ruam&#10;Jaga kebersihan kulit&#10;Gunakan pakaian longgar"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                            @error('create_first_aid_steps_text') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Hal yang Harus Dihindari (1 per baris) *</label>
                            <textarea wire:model="create_avoid_steps_text" rows="4" placeholder="Hindari menggaruk bintil&#10;Jangan memecahkan lenting air&#10;Hindari berbagi handuk"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                            @error('create_avoid_steps_text') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Petunjuk Kapan Harus ke Dokter *</label>
                        <textarea wire:model="create_seek_care_guidance" rows="2"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        @error('create_seek_care_guidance') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-rose-700 mb-1">Peringatan Tanda Bahaya / Kedaruratan Medis *</label>
                        <textarea wire:model="create_emergency_notice" rows="2"
                            class="w-full px-3 py-2 rounded-xl border border-rose-300 bg-rose-50/40 text-xs sm:text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"></textarea>
                        @error('create_emergency_notice') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    @if($medicalSources->isNotEmpty())
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tautkan Sumber Rujukan Medis</label>
                            <div class="max-h-32 overflow-y-auto p-2.5 rounded-xl border border-slate-200 bg-slate-50 space-y-1.5 text-xs">
                                @foreach($medicalSources as $src)
                                    <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-1 rounded">
                                        <input type="checkbox" wire:model="create_source_ids" value="{{ $src->id }}"
                                            class="rounded text-primary focus:ring-primary">
                                        <span class="text-slate-800 font-medium">{{ $src->title }}</span>
                                        <span class="text-slate-400">({{ $src->organization }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeCreateModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-primary text-white font-bold hover:bg-primary-dark transition text-xs shadow-xs">
                            Simpan Draf Panduan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL EDIT SOLUSI PENANGANAN --}}
    @if($showEditModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-4 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        Edit Draf Solusi Penanganan & Panduan Edukasi
                    </h3>
                    <button type="button" wire:click="closeEditModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <form wire:submit="updateGuide" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Judul Panduan Edukasi *</label>
                        <input type="text" wire:model="edit_title"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                        @error('edit_title') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Ringkasan Medis / Edukasi Pasien *</label>
                        <textarea wire:model="edit_summary" rows="2"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        @error('edit_summary') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Pertolongan Pertama (1 per baris) *</label>
                            <textarea wire:model="edit_first_aid_steps_text" rows="4"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                            @error('edit_first_aid_steps_text') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Hal yang Harus Dihindari (1 per baris) *</label>
                            <textarea wire:model="edit_avoid_steps_text" rows="4"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                            @error('edit_avoid_steps_text') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Petunjuk Kapan Harus ke Dokter *</label>
                        <textarea wire:model="edit_seek_care_guidance" rows="2"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none"></textarea>
                        @error('edit_seek_care_guidance') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-rose-700 mb-1">Peringatan Kedaruratan Medis *</label>
                        <textarea wire:model="edit_emergency_notice" rows="2"
                            class="w-full px-3 py-2 rounded-xl border border-rose-300 bg-rose-50/40 text-xs sm:text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"></textarea>
                        @error('edit_emergency_notice') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    @if($medicalSources->isNotEmpty())
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Sumber Rujukan Terkait</label>
                            <div class="max-h-32 overflow-y-auto p-2.5 rounded-xl border border-slate-200 bg-slate-50 space-y-1.5 text-xs">
                                @foreach($medicalSources as $src)
                                    <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-1 rounded">
                                        <input type="checkbox" wire:model="edit_source_ids" value="{{ (string) $src->id }}"
                                            class="rounded text-primary focus:ring-primary">
                                        <span class="text-slate-800 font-medium">{{ $src->title }}</span>
                                        <span class="text-slate-400">({{ $src->organization }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeEditModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition text-xs shadow-xs">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL PRATINJAU / DETAIL SOLUSI PENANGANAN --}}
    @if($showDetailModal && $detailGuide)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-5 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-primary/10 text-primary font-mono text-xs font-bold">
                                {{ $detailGuide->disease->code ?? '-' }}
                            </span>
                            <span class="text-xs text-slate-400 font-mono">v{{ $detailGuide->version }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mt-1">
                            {{ $detailGuide->title }}
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDetailModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <div class="space-y-4 text-xs sm:text-sm text-slate-700">
                    <div>
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Ringkasan Medis</div>
                        <p class="leading-relaxed text-slate-800 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            {{ $detailGuide->summary }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/80">
                            <div class="font-bold text-emerald-900 text-xs mb-2 flex items-center gap-1.5">
                                <span>✓</span> Pertolongan Pertama:
                            </div>
                            <ul class="space-y-1.5 text-xs text-emerald-950">
                                @foreach($detailGuide->first_aid_steps as $step)
                                    <li class="flex items-start gap-1.5">
                                        <span class="text-emerald-600">•</span>
                                        <span>{{ $step }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="p-3.5 rounded-xl bg-rose-50/60 border border-rose-200/80">
                            <div class="font-bold text-rose-900 text-xs mb-2 flex items-center gap-1.5">
                                <span>✕</span> Hal yang Harus Dihindari:
                            </div>
                            <ul class="space-y-1.5 text-xs text-rose-950">
                                @foreach($detailGuide->avoid_steps as $step)
                                    <li class="flex items-start gap-1.5">
                                        <span class="text-rose-600">•</span>
                                        <span>{{ $step }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-blue-50/50 border border-blue-200 text-xs text-blue-900 space-y-1">
                        <div class="font-bold">Kapan Harus ke Dokter:</div>
                        <p>{{ $detailGuide->seek_care_guidance }}</p>
                    </div>

                    <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
                        <div class="font-bold flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Tanda Bahaya & Kedaruratan:
                        </div>
                        <p>{{ $detailGuide->emergency_notice }}</p>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                        <div class="font-bold text-slate-700">Status Validasi & Bukti Klinis:</div>
                        <div class="grid grid-cols-2 gap-2 text-slate-600">
                            <div>Penulis: <strong class="text-slate-800">{{ $detailGuide->authored_by }}</strong></div>
                            <div>Status: <span class="font-semibold text-slate-800">{{ $detailGuide->status->label() }}</span></div>
                            <div>Reviewer: <strong class="text-slate-800">{{ $detailGuide->reviewer_name ?: 'Belum ada' }}</strong></div>
                            <div>Kredensial: <span class="text-slate-800">{{ $detailGuide->reviewer_credentials ?: '-' }}</span></div>
                            <div class="col-span-2">Bukti Telaah: <span class="font-mono text-slate-700">{{ $detailGuide->approval_evidence_path ?: '-' }}</span></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDetailModal"
                        class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition text-xs">
                        Tutup Pratinjau
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL PERSETUJUAN KLINIS MEDIS (APPROVAL) --}}
    @if($showApprovalModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
                        Catat Bukti Telaah & Persetujuan Klinis
                    </h3>
                    <button type="button" wire:click="closeApprovalModal" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
                </div>

                <p class="text-xs text-slate-600">
                    Sesuai PRD §9 & §13, panduan hanya dapat dipublikasikan apabila memiliki bukti telaah oleh tenaga medis profesional dengan kredensial yang valid.
                </p>

                <form wire:submit="recordApproval" class="space-y-3.5 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Dokter / Penelaah Medis *</label>
                        <input type="text" wire:model="reviewer_name" placeholder="dr. Nama Dokter, Sp.D.V.E"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                        @error('reviewer_name') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Gelar / Kredensial Medis *</label>
                        <input type="text" wire:model="reviewer_credentials" placeholder="Dokter Spesialis Dermatologi & Venereologi (Sp.D.V.E)"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                        @error('reviewer_credentials') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tanggal Telaah *</label>
                            <input type="date" wire:model="reviewed_at"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('reviewed_at') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">No. Berkas Bukti *</label>
                            <input type="text" wire:model="approval_evidence_path" placeholder="DTL-2026-001"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-xs sm:text-sm focus:ring-2 focus:ring-primary focus:outline-none">
                            @error('approval_evidence_path') <span class="text-rose-600 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeApprovalModal"
                            class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition text-xs shadow-xs">
                            Simpan Persetujuan Medis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL HAPUS SOLUSI PENANGANAN --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center gap-3 text-rose-600">
                    <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center font-bold">
                        !
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Solusi Penanganan?</h3>
                        <p class="text-xs text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <p class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus panduan penanganan <strong class="text-slate-900">{{ $deleteGuideTitle }}</strong>?
                </p>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" wire:click="closeDeleteModal"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition text-xs">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteGuide"
                        class="px-5 py-2 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700 transition text-xs shadow-xs">
                        Ya, Hapus Panduan
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
