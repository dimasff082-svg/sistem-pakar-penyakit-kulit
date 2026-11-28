<x-layouts.admin title="Riwayat Diagnosis Pengguna — Panel Admin & Pakar">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Riwayat Diagnosis Pengguna
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Catatan riwayat konsultasi dan hasil inferensi penyakit kulit dari setiap pengguna yang memiliki akun di sistem
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200 self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Perekaman Otomatis Riwayat Akun
            </div>
        </div>

        @livewire('admin.user-diagnosis-history')
    </div>
</x-layouts.admin>
