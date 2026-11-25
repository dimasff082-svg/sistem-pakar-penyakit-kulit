<x-layouts.admin title="Basis Aturan — Panel Admin & Pakar">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Basis Aturan IF–AND–THEN (Baseline Jurnal)
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    5 aturan deterministik dari Tabel 3 publikasi ilmiah (Praditya et al., 2025) dengan total 19 relasi kondisi AND
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                Baseline Terkunci (Read-Only)
            </div>
        </div>

        <div class="space-y-4">
            @foreach($rules as $rule)
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-lg bg-primary text-white font-mono font-bold text-sm">
                                {{ $rule->code }}
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base">
                                    Maka Indikasi: <span class="text-primary">{{ $rule->disease->name }}</span> ({{ $rule->disease->code }})
                                </h3>
                                <div class="text-[11px] text-slate-400">Target Nomor Asli Jurnal: {{ $rule->disease->original_number }}</div>
                            </div>
                        </div>

                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 self-start sm:self-auto">
                            ✓ Aturan Aktif
                        </span>
                    </div>

                    <div class="mt-4">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Kondisi Logika IF (Semua Gejala Wajib Terpenuhi):
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 font-mono text-xs text-slate-800 leading-relaxed overflow-x-auto">
                            IF
                            @foreach($rule->symptoms as $index => $symptom)
                                <span class="font-bold text-primary">{{ $symptom->code }}</span>
                                @if(!$loop->last)
                                    <span class="text-slate-500 font-semibold"> AND </span>
                                @endif
                            @endforeach
                            <span class="text-slate-500 font-semibold"> THEN </span>
                            <span class="font-bold text-emerald-700">{{ $rule->disease->name }} ({{ $rule->disease->code }})</span>
                        </div>

                        <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            @foreach($rule->symptoms as $symptom)
                                <div class="flex items-start gap-2 p-2 rounded-lg bg-white border border-slate-200/70 text-slate-700">
                                    <span class="font-mono font-bold text-primary">{{ $symptom->code }}</span>
                                    <span>{{ $symptom->description }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
