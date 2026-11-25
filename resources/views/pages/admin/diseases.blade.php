<x-layouts.admin title="Data Penyakit — Panel Admin & Pakar">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Data 5 Penyakit Kulit (Baseline Jurnal)
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Daftar entitas penyakit baku yang diambil dari Tabel 1 publikasi jurnal (Praditya et al., 2025)
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                Status Baseline: Read-Only (Terkunci)
            </div>
        </div>

        <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-blue-900 leading-relaxed">
            <strong>Catatan Integritas Penelitian:</strong> Sesuai PRD §2.3, nama penyakit "Cacar" dipertahankan sebagaimana tercantum pada publikasi ilmiah asli. Modifikasi data baseline dilarang dan hanya dapat diajukan melalui versi usulan baru dengan proses validasi klinis.
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">No. Asli</th>
                            <th class="py-3 px-4">Nama Penyakit</th>
                            <th class="py-3 px-4">Aturan IF-AND-THEN</th>
                            <th class="py-3 px-4">Status Panduan Edukasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($diseases as $disease)
                            @php
                                $rule = $disease->rules->first();
                                $guide = $disease->careGuides->where('status', \App\Enums\CareGuideStatus::Published)->first();
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 font-mono font-bold text-primary">
                                    {{ $disease->code }}
                                </td>
                                <td class="py-3 px-4 text-slate-500 font-mono">
                                    {{ $disease->original_number }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-900">{{ $disease->name }}</div>
                                    <div class="text-xs text-slate-500 max-w-md line-clamp-1 mt-0.5">{{ $disease->description }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($rule)
                                        <div class="font-mono text-xs font-semibold text-slate-800">
                                            {{ $rule->code }}: {{ implode(' & ', $rule->symptoms->pluck('code')->all()) }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">({{ $rule->symptoms->count() }} syarat gejala)</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($guide)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            Terpublikasi (v{{ $guide->version }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-800">
                                            Menunggu Telaah Klinis
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
