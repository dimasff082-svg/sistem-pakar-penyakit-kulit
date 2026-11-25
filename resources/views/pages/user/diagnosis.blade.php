<x-layouts.app title="Formulir Identifikasi Gejala Kulit">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold mb-2">
                Forward Chaining • 19 Gejala Jurnal
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Formulir Identifikasi Awal Penyakit Kulit
            </h1>
            <p class="mt-1.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                Pilih satu atau lebih gejala yang benar-benar Anda rasakan. Mesin inferensi akan mencocokkan gejala tersebut terhadap aturan baku sistem pakar.
            </p>
        </div>

        <div class="mb-6">
            <x-medical-notice />
        </div>

        @livewire('user.diagnosis-form')
    </div>
</x-layouts.app>
