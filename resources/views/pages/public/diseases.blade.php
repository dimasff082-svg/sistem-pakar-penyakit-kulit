<x-layouts.public title="Informasi 5 Penyakit Kulit — Dermacare Expert">
    <div class="max-w-5xl mx-auto space-y-8">
        {{-- Header with Medical Texture & Glow --}}
        <div class="relative p-8 rounded-3xl bg-gradient-to-br from-primary/10 via-accent/10 to-transparent border border-teal-200/60 shadow-xs overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-accent/20 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-teal-200 text-primary text-xs font-semibold mb-3 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-accent"></span>
                    Basis Pengetahuan Baku (Praditya et al., 2025)
                </div>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Cakupan 5 Penyakit Kulit & Syarat Logika Gejala
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Sistem pakar Forward Chaining ini berfokus pada lima penyakit kulit baku dari literatur ilmiah. Mesin inferensi mencocokkan gejala wajib menggunakan operator logika AND deterministik.
                </p>
            </div>
        </div>

        {{-- 5 Diseases Detailed Cards --}}
        <div class="space-y-6">
            @foreach($diseases as $disease)
                @php
                    $rule = $disease->rules->first();
                    $careGuide = $disease->publishedCareGuide;
                @endphp
                <div class="glass-card card-hover-lift rounded-3xl p-6 sm:p-8 relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary to-accent text-white flex items-center justify-center font-extrabold text-base shadow-sm shrink-0">
                                {{ $disease->code }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-mono text-slate-400">Nomor Asli Jurnal: {{ $disease->original_number }}</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-xs font-semibold text-primary">Kategori Dermatologi</span>
                                </div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">
                                    {{ $disease->name }}
                                </h2>
                            </div>
                        </div>

                        @if($rule)
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-50 border border-slate-200/80 font-mono text-xs self-start sm:self-auto">
                                <span class="text-slate-500 font-medium">Aturan Inferensi:</span>
                                <span class="font-bold text-primary">{{ $rule->code }}</span>
                            </div>
                        @endif
                    </div>

                    <p class="text-xs sm:text-sm text-slate-600 my-4 leading-relaxed font-normal">
                        {{ $disease->description }}
                    </p>

                    {{-- Gejala Penentu Rule --}}
                    @if($rule && $rule->symptoms->isNotEmpty())
                        <div class="mt-5 pt-5 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                                    <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    Kombinasi Gejala Wajib Terpenuhi (AND Logic):
                                </span>
                                <span class="text-[11px] font-mono text-slate-400 font-semibold">{{ $rule->symptoms->count() }} Gejala Wajib</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($rule->symptoms as $symptom)
                                    <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50/80 border border-slate-200/70 text-xs text-slate-700 hover:bg-white hover:border-primary/40 transition">
                                        <span class="font-mono font-bold text-primary bg-primary/10 px-2 py-0.5 rounded-lg shrink-0">
                                            {{ $symptom->code }}
                                        </span>
                                        <span class="leading-relaxed grow">{{ $symptom->description }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Clinical Care Guidance Status --}}
                    <div class="mt-6 p-4 sm:p-5 rounded-2xl border border-slate-200/80 bg-gradient-to-r from-slate-50 to-teal-50/20">
                        <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Status Panduan Edukasi Penanganan Medis:
                        </div>

                        @if($careGuide)
                            <div class="space-y-3 text-xs text-slate-700">
                                <div>
                                    <div class="font-bold text-slate-900 text-sm">{{ $careGuide->title }}</div>
                                    <p class="leading-relaxed text-slate-600 mt-1">{{ $careGuide->summary }}</p>
                                </div>

                                @if(!empty($careGuide->first_aid_steps))
                                    <div class="p-3.5 rounded-xl bg-white/90 border border-teal-200/60 shadow-2xs space-y-2">
                                        <div class="font-bold text-teal-900 text-xs flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Solusi & Langkah Penanganan Awal yang Dianjurkan:
                                        </div>
                                        <ul class="space-y-1.5 text-xs text-slate-700 pl-1 leading-relaxed">
                                            @foreach($careGuide->first_aid_steps as $idx => $step)
                                                <li class="flex items-start gap-2">
                                                    <span class="w-4 h-4 rounded-full bg-primary/10 text-primary font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">
                                                        {{ chr(97 + $idx) }}
                                                    </span>
                                                    <span>{{ $step }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="pt-2 border-t border-slate-200/60 flex flex-wrap items-center gap-3 text-[11px] text-slate-500">
                                    <span>Reviewer Medis: <strong class="text-slate-800">{{ $careGuide->reviewer_name }}</strong> ({{ $careGuide->reviewer_credentials }})</span>
                                    <span>•</span>
                                    <span>Tanggal Telaah: {{ $careGuide->reviewed_at?->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-xs text-amber-900 bg-amber-50/90 p-3.5 rounded-xl border border-amber-200 flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <div>
                                    <span class="font-bold block mb-0.5">Belum Tersedia / Menunggu Validasi Klinis</span>
                                    Panduan penanganan klinis untuk kondisi ini masih dalam tahap peninjauan oleh dokter spesialis yang berwenang. Selalu konsultasikan langsung dengan dokter kulit (Sp.D.V.E).
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            <x-medical-notice />
        </div>
    </div>
</x-layouts.public>
