<x-layouts.admin title="Solusi Penanganan & Workflow Validasi Klinis">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Solusi Penanganan & Validasi Klinis
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Pengelolaan materi edukasi penanganan awal per penyakit. Hanya konten berstatus <strong class="text-emerald-700">PUBLISHED</strong> dengan bukti telaah tenaga medis yang akan tampil kepada pengguna (PRD §9 & §13).
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200 self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Standar Telaah Klinis Aktif
            </div>
        </div>

        @livewire('admin.care-guide-manager')
    </div>
</x-layouts.admin>
