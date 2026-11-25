<div class="glass-card rounded-3xl p-6 sm:p-8 relative">
    {{-- Search & Selection Counter Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
        <div class="relative grow max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" wire:model.live.debounce.250ms="search"
                placeholder="Cari kata kunci gejala (contoh: gatal, bentol, putih, kuku)..."
                class="w-full pl-10 pr-9 py-2.5 rounded-2xl border border-slate-300/80 text-xs sm:text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-white/80">
            @if($search !== '')
                <button type="button" wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <div class="px-4 py-2 rounded-2xl bg-slate-100/80 border border-slate-200/80 text-xs font-semibold text-slate-700 flex items-center gap-2">
                <span>Gejala Dipilih:</span>
                <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-1.5 rounded-full text-xs font-bold {{ $selectedCount > 0 ? 'bg-primary text-white shadow-xs' : 'bg-slate-200 text-slate-600' }}">
                    {{ $selectedCount }}
                </span>
                <span class="text-slate-400">/ {{ $totalCount }}</span>
            </div>

            @if($selectedCount > 0)
                <button type="button" wire:click="clearSelection"
                    class="px-3.5 py-2 rounded-2xl text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-rose-200 transition">
                    Bersihkan Pilihan
                </button>
            @endif
        </div>
    </div>

    @error('selectedSymptoms')
        <div class="my-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-medium text-rose-800 flex items-center gap-2.5">
            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ $message }}</span>
        </div>
    @enderror

    {{-- Symptoms Checkbox Grid --}}
    <form wire:submit.prevent="submit" class="mt-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @forelse($symptoms as $symptom)
                @php $isSelected = in_array($symptom->code, $selectedSymptoms, true); @endphp
                <label wire:key="symptom-{{ $symptom->code }}"
                    class="group relative flex items-start gap-3.5 p-4 rounded-2xl border cursor-pointer select-none transition-all duration-200 {{ $isSelected ? 'border-primary bg-primary/5 ring-2 ring-primary/25 shadow-sm -translate-y-0.5' : 'border-slate-200/90 bg-white hover:border-slate-300 hover:bg-slate-50/70 hover:shadow-xs' }}">
                    <div class="flex items-center h-5 mt-0.5">
                        <input type="checkbox" wire:model.live="selectedSymptoms" value="{{ $symptom->code }}"
                            class="h-5 w-5 rounded-md text-primary focus:ring-primary border-slate-300 cursor-pointer transition">
                    </div>
                    <div class="text-xs sm:text-sm grow leading-relaxed">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-mono text-xs font-extrabold px-2 py-0.5 rounded-lg {{ $isSelected ? 'bg-primary text-white shadow-xs' : 'bg-slate-100 text-slate-700' }}">
                                {{ $symptom->code }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-mono">No. Asli: {{ $symptom->original_number }}</span>
                        </div>
                        <span class="{{ $isSelected ? 'font-semibold text-slate-900' : 'text-slate-700' }}">
                            {{ $symptom->description }}
                        </span>
                    </div>
                </label>
            @empty
                <div class="col-span-2 py-12 text-center text-slate-500">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm font-semibold text-slate-700">Tidak ada gejala yang cocok dengan "{{ $search }}"</div>
                    <div class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci pencarian yang berbeda</div>
                </div>
            @endforelse
        </div>

        {{-- Submit Action Bar --}}
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-xs text-slate-500 text-center sm:text-left flex items-center gap-1.5">
                <svg class="w-4 h-4 text-accent shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Seluruh pilihan diproses oleh mesin Forward Chaining deterministik.</span>
            </div>

            <button type="submit"
                @if($selectedCount === 0) disabled @endif
                class="w-full sm:w-auto min-w-[240px] flex items-center justify-center gap-2.5 px-8 py-4 rounded-2xl text-sm font-bold text-white shadow-md transition-all {{ $selectedCount === 0 ? 'bg-slate-300 cursor-not-allowed opacity-60' : 'bg-gradient-to-r from-primary to-teal-700 hover:from-primary-dark hover:to-teal-800 shadow-primary/25 hover:shadow-lg hover:-translate-y-0.5' }}">
                <span wire:loading.remove wire:target="submit">Proses Identifikasi Sekarang</span>
                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Mengevaluasi Aturan...
                </span>
            </button>
        </div>
    </form>
</div>
