<div {{ $attributes->merge(['class' => 'rounded-xl border border-amber-200 bg-amber-50/80 p-4 sm:p-5 text-amber-900 shadow-sm']) }}>
    <div class="flex items-start gap-3.5">
        <div class="rounded-lg bg-amber-100 p-2 text-amber-800 shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div class="text-xs sm:text-sm leading-relaxed">
            <span class="font-semibold text-amber-950 block mb-0.5">Peringatan Keselamatan & Batasan Medis:</span>
            Aplikasi ini menghasilkan <strong>indikasi awal berbasis penalaran aturan (Forward Chaining)</strong> dan <strong>bukan diagnosis medis definitif</strong>. Jangan jadikan hasil sistem pakar ini sebagai pengganti pemeriksaan dokter atau tenaga kesehatan. Jika Anda mengalami gejala berat seperti sesak napas, nyeri tak tertahankan, demam tinggi, penurunan kesadaran, atau luka menyebar cepat, segera hubungi fasilitas kesehatan darurat terdekat.
        </div>
    </div>
</div>
