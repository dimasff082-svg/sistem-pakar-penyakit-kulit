<div class="space-y-6">
    {{-- Guidelines List by Disease --}}
    <div class="space-y-4">
        @foreach($careGuides as $guide)
            <div wire:key="guide-{{ $guide->id }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-0.5 rounded-md bg-primary/10 text-primary font-mono text-xs font-bold">
                            {{ $guide->disease->code }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900">
                            {{ $guide->title }}
                        </h3>
                        <span class="text-xs text-slate-400 font-mono">v{{ $guide->version }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $statusBadge = match($guide->status) {
                                \App\Enums\CareGuideStatus::Draft => 'bg-slate-100 text-slate-700 border-slate-300',
                                \App\Enums\CareGuideStatus::ReviewPending => 'bg-amber-100 text-amber-800 border-amber-300',
                                \App\Enums\CareGuideStatus::Approved => 'bg-blue-100 text-blue-800 border-blue-300',
                                \App\Enums\CareGuideStatus::Published => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                default => 'bg-slate-100 text-slate-700 border-slate-300',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusBadge }}">
                            {{ $guide->status->label() }}
                        </span>
                    </div>
                </div>

                {{-- Content Preview --}}
                <div class="py-3 text-xs sm:text-sm text-slate-600 space-y-2">
                    <p class="leading-relaxed">{{ $guide->summary }}</p>

                    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 pt-2 border-t border-slate-100">
                        <div>Penulis: <span class="font-medium text-slate-700">{{ $guide->authored_by }}</span></div>
                        @if($guide->reviewer_name)
                            <div>Reviewer: <strong class="text-slate-800">{{ $guide->reviewer_name }}</strong> ({{ $guide->reviewer_credentials }})</div>
                        @else
                            <div class="text-amber-700 font-medium">Belum ada reviewer medis tercatat</div>
                        @endif
                    </div>
                </div>

                {{-- Action Bar --}}
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" wire:click="selectGuide({{ $guide->id }})"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                            Edit Draf Konten
                        </button>

                        @if($guide->status === \App\Enums\CareGuideStatus::Draft)
                            <button type="button" wire:click="submitForReview({{ $guide->id }})"
                                class="px-3 py-1.5 rounded-lg bg-amber-500 text-white font-semibold hover:bg-amber-600 transition">
                                Ajukan Telaah Klinis
                            </button>
                        @endif

                        @if($guide->status === \App\Enums\CareGuideStatus::ReviewPending || $guide->status === \App\Enums\CareGuideStatus::Draft)
                            <button type="button" wire:click="openApprovalModal({{ $guide->id }})"
                                class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                                Catat Persetujuan Medis
                            </button>
                        @endif

                        @if($guide->status === \App\Enums\CareGuideStatus::Approved)
                            <button type="button" wire:click="publishGuide({{ $guide->id }})"
                                class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                                Terbitkan ke Pengguna (Publish)
                            </button>
                        @endif
                    </div>

                    @if($guide->status === \App\Enums\CareGuideStatus::Published)
                        <span class="text-emerald-700 font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Tayang di Laporan Hasil Pasien
                        </span>
                    @endif
                </div>

                @error('publish_' . $guide->id)
                    <div class="mt-2 p-3 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-xs">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        @endforeach
    </div>

    {{-- Edit Draft Form (Modal or Inline Drawer) --}}
    @if($isEditing)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-2xl w-full p-6 space-y-4 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-900 text-base">Edit Draf Panduan Penanganan</h3>
                    <button type="button" wire:click="cancelEdit" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="saveDraft" class="space-y-4 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Judul Panduan</label>
                        <input type="text" wire:model="title" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Ringkasan Edukasi</label>
                        <textarea wire:model="summary" rows="3" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Langkah Penanganan Awal (Satu baris per poin)</label>
                        <textarea wire:model="first_aid_steps_text" rows="4" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs font-sans"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tindakan yang Harus Dihindari (Satu baris per poin)</label>
                        <textarea wire:model="avoid_steps_text" rows="3" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs font-sans"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kapan Perlu ke Dokter</label>
                        <textarea wire:model="seek_care_guidance" rows="2" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Peringatan Gawat Darurat (Red Flags)</label>
                        <textarea wire:model="emergency_notice" rows="2" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tautkan Sumber Referensi Medis</label>
                        <div class="space-y-1.5 max-h-36 overflow-y-auto p-2 border rounded-xl border-slate-200 bg-slate-50">
                            @foreach($medicalSources as $source)
                                <label class="flex items-center gap-2 cursor-pointer text-xs">
                                    <input type="checkbox" wire:model="source_ids" value="{{ $source->id }}" class="rounded text-primary">
                                    <span class="text-slate-700">{{ $source->title }} ({{ $source->organization }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-end gap-3">
                        <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark">
                            Simpan Perubahan Draf
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Approval Modal --}}
    @if($showApprovalModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-900 text-base">Pencatatan Telaah & Persetujuan Klinis</h3>
                    <button type="button" wire:click="closeApprovalModal" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="text-xs text-slate-600 leading-relaxed bg-blue-50 p-3 rounded-xl border border-blue-200">
                    Sesuai PRD §4.2 & §13, publikasi konten penanganan medis memerlukan pencatatan sah identitas tenaga medis yang kompeten, tanggal telaah, serta bukti persetujuan tertulis.
                </div>

                <form wire:submit.prevent="recordApproval" class="space-y-3 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap Dokter / Tenaga Medis</label>
                        <input type="text" wire:model="reviewer_name" placeholder="dr. [Nama Lengkap], Sp.D.V.E" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('reviewer_name') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kredensial / Gelar / Nomor STR</label>
                        <input type="text" wire:model="reviewer_credentials" placeholder="Dokter Spesialis Kulit & Kelamin / No. STR: ..." class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('reviewer_credentials') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tanggal Telaah Klinis</label>
                        <input type="date" wire:model="reviewed_at" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('reviewed_at') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Dokumen / Bukti Persetujuan</label>
                        <input type="text" wire:model="approval_evidence_path" placeholder="Nomor Surat / Berkas Telaah Klinis..." class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('approval_evidence_path') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-end gap-3">
                        <button type="button" wire:click="closeApprovalModal" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                            Simpan Persetujuan Klinis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
