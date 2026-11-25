<x-layouts.admin title="Solusi Penanganan & Workflow Validasi Klinis">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Solusi Penanganan & Workflow Validasi Klinis
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-600">
                Pengelolaan materi edukasi penanganan awal per penyakit. Hanya konten berstatus <strong class="text-emerald-700">PUBLISHED</strong> dengan bukti telaah tenaga medis yang akan tampil kepada pengguna (PRD §9 & §13).
            </p>
        </div>

        @livewire('admin.care-guide-editor')
    </div>
</x-layouts.admin>
