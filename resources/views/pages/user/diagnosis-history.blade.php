<x-layouts.app title="Riwayat Diagnosis Saya — Dermacare Expert">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Riwayat Identifikasi Saya
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Daftar catatan konsultasi dan snapshot hasil inferensi yang pernah Anda lakukan
                </p>
            </div>

            <a href="{{ route('diagnosis.index') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold bg-primary hover:bg-primary-dark text-white shadow-sm transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Identifikasi Baru
            </a>
        </div>

        @livewire('user.diagnosis-history')
    </div>
</x-layouts.app>
