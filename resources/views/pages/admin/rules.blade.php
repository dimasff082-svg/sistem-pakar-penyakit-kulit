<x-layouts.admin title="Basis Aturan — Panel Admin & Pakar">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Basis Aturan Inferensi (IF–AND–THEN)
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Pengelolaan relasi aturan deterministik antara himpunan gejala klinis (kondisi AND) dan target indikasi penyakit kulit
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200 self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Basis Pengetahuan Aktif: Jurnal 2025
            </div>
        </div>

        @livewire('admin.rule-manager')
    </div>
</x-layouts.admin>
