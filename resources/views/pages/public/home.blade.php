<x-layouts.public title="Beranda — Sistem Pakar Identifikasi Awal Penyakit Kulit">
    {{-- Hero Section with Modern Medical Photography & Animated Badges --}}
    <section class="relative pt-6 pb-16 lg:pt-12 lg:pb-24 overflow-hidden">
        {{-- Background Radial Glow & Texture --}}
        <div class="absolute inset-0 bg-radial-gradient pointer-events-none -z-10"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-accent/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute top-1/2 -left-24 w-80 h-80 bg-primary/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            {{-- Left Column: Headline & Call To Action --}}
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/90 border border-teal-200/80 shadow-xs text-xs font-semibold text-primary backdrop-blur-md">
                    <span class="flex h-2.5 w-2.5 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-accent"></span>
                    </span>
                    <span>Sistem Pakar Dermatologi • Forward Chaining Deterministik</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                    Kenali <span class="bg-gradient-to-r from-primary via-teal-600 to-accent bg-clip-text text-transparent">Indikasi Awal</span> Penyakit Kulit Secara Cerdas & Ilmiah
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
                    Layanan identifikasi awal berbasis penalaran aturan baku jurnal penelitian (Praditya et al., 2025). Cocokkan 19 gejala yang Anda alami secara transparan tanpa spekulasi atau tebakan probabilitas.
                </p>

                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    @auth
                        @if(auth()->user()->isAdminPakar())
                            <a href="{{ route('admin.dashboard') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 text-sm sm:text-base font-bold text-white bg-gradient-to-r from-primary to-primary-dark hover:from-primary-dark hover:to-primary rounded-2xl shadow-lg shadow-primary/25 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                                <span>Buka Dashboard Pakar Medis</span>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('diagnosis.index') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 text-sm sm:text-base font-bold text-white bg-gradient-to-r from-primary to-teal-700 hover:from-primary-dark hover:to-teal-800 rounded-2xl shadow-lg shadow-primary/25 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                                <span>Mulai Konsultasi Gejala</span>
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('diagnosis.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 text-sm sm:text-base font-bold text-white bg-gradient-to-r from-primary to-teal-700 hover:from-primary-dark hover:to-teal-800 rounded-2xl shadow-lg shadow-primary/25 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                            <span>Mulai Identifikasi Gejala</span>
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <a href="{{ route('diseases.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 text-sm sm:text-base font-semibold text-slate-700 bg-white/90 hover:bg-white border border-slate-200/90 rounded-2xl shadow-xs hover:shadow-md transition-all">
                            <span>Pelajari 5 Penyakit Baku</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    @endauth
                </div>

                {{-- Trust Badges --}}
                <div class="pt-6 border-t border-slate-200/60 grid grid-cols-3 gap-3 max-w-lg mx-auto lg:mx-0 text-left">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-teal-50 border border-teal-200 flex items-center justify-center text-accent shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900 leading-none">100% Deterministik</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Sesuai Rule Jurnal</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900 leading-none">Privasi Terjaga</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Akun Pribadi Aman</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900 leading-none">5 Penyakit Kulit</div>
                            <div class="text-[10px] text-slate-500 mt-0.5">19 Gejala Klinis</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Modern Medical Image Composite with Textures & Floating Cards --}}
            <div class="lg:col-span-5 relative">
                {{-- Decorative Medical Background Pattern & Rings --}}
                <div class="absolute -inset-4 bg-gradient-to-tr from-primary/10 via-accent/15 to-transparent rounded-3xl filter blur-xl opacity-70 -z-10"></div>
                <div class="absolute inset-0 bg-medical-grid rounded-3xl opacity-50 -z-10"></div>

                <div class="relative mx-auto max-w-md lg:max-w-none">
                    {{-- Main Photo Card --}}
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/90 bg-white">
                        {{-- High-quality medical photo with professional gradient overlay --}}
                        <div class="aspect-4/3 w-full relative overflow-hidden bg-slate-100">
                            <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=1200&auto=format&fit=crop" 
                                alt="Pemeriksaan Medis Dermatologi"
                                class="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-700">
                            
                            {{-- Clinical Gradient Tint --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-900/20 to-transparent"></div>

                            {{-- Bottom Image Caption --}}
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-accent/90 text-[10px] font-bold tracking-wide uppercase">
                                    Konsultasi Klinis Dermatologi
                                </div>
                                <div class="text-sm font-bold mt-1 text-white/95">
                                    Pemeriksaan & Verifikasi Tenaga Kesehatan
                                </div>
                                <p class="text-[11px] text-white/75 line-clamp-1">
                                    Indikasi sistem pakar didesain untuk mendampingi konsultasi medis profesional.
                                </p>
                            </div>
                        </div>

                        {{-- Quick Metrics inside card --}}
                        <div class="p-4 bg-white grid grid-cols-3 divide-x divide-slate-100 text-center">
                            <div>
                                <div class="text-lg font-extrabold text-primary">{{ $diseaseCount }}</div>
                                <div class="text-[11px] text-slate-500">Penyakit Baku</div>
                            </div>
                            <div>
                                <div class="text-lg font-extrabold text-accent-dark">{{ $symptomCount }}</div>
                                <div class="text-[11px] text-slate-500">Gejala Baku</div>
                            </div>
                            <div>
                                <div class="text-lg font-extrabold text-slate-800">{{ $ruleCount }}</div>
                                <div class="text-[11px] text-slate-500">Aturan Inferensi</div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Glass Card 1 (Top-Right) --}}
                    <div class="absolute -top-6 -right-4 sm:-right-6 glass-card p-3.5 rounded-2xl max-w-[210px] animate-float shadow-lg hidden sm:block">
                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="text-[11px]">
                                <span class="font-bold text-slate-900 block leading-tight">Forward Chaining</span>
                                <span class="text-slate-500 text-[10px]">Pencocokan IF-AND-THEN tepat</span>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Glass Card 2 (Bottom-Left) --}}
                    <div class="absolute -bottom-6 -left-4 sm:-left-6 glass-card p-3.5 rounded-2xl max-w-[220px] animate-float-slow shadow-lg hidden sm:block">
                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div class="text-[11px]">
                                <span class="font-bold text-slate-900 block leading-tight">Standar Medis</span>
                                <span class="text-slate-500 text-[10px]">Panduan divalidasi dokter pakar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Global Medical Notice Alert --}}
    <section class="my-6">
        <x-medical-notice />
    </section>

    {{-- How It Works Section with Elevated Cards --}}
    <section class="py-14 sm:py-20 border-t border-slate-200/80">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold text-accent uppercase tracking-wider block mb-1">Alur Sederhana</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Cara Kerja Sistem Pakar</h2>
            <p class="mt-2 text-xs sm:text-sm text-slate-500">
                Tiga langkah praktis untuk mendapatkan indikasi awal dan edukasi penanganan kulit secara bertanggung jawab
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-card card-hover-lift p-7 rounded-3xl relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary to-teal-700 text-white flex items-center justify-center font-extrabold text-base mb-5 shadow-sm group-hover:scale-110 transition-transform">
                    1
                </div>
                <h3 class="font-bold text-slate-900 text-lg mb-2">Masuk ke Akun Anda</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    Pengguna login atau mendaftar akun agar setiap konsultasi gejala tercatat aman dalam riwayat pribadi yang tidak dapat diakses pihak lain.
                </p>
                <div class="mt-4 text-[11px] text-primary font-semibold flex items-center gap-1">
                    <span>Akses Cepat & Aman</span>
                    <span>&rarr;</span>
                </div>
            </div>

            <div class="glass-card card-hover-lift p-7 rounded-3xl relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent to-teal-500 text-white flex items-center justify-center font-extrabold text-base mb-5 shadow-sm group-hover:scale-110 transition-transform">
                    2
                </div>
                <h3 class="font-bold text-slate-900 text-lg mb-2">Pilih Gejala yang Dirasakan</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    Centang gejala fisik yang benar-benar Anda rasakan dari 19 daftar baku penelitian jurnal. Manfaatkan fitur pencarian cepat untuk memudahkan pemilihan.
                </p>
                <div class="mt-4 text-[11px] text-accent-dark font-semibold flex items-center gap-1">
                    <span>19 Parameter Baku</span>
                    <span>&rarr;</span>
                </div>
            </div>

            <div class="glass-card card-hover-lift p-7 rounded-3xl relative overflow-hidden group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center font-extrabold text-base mb-5 shadow-sm group-hover:scale-110 transition-transform">
                    3
                </div>
                <h3 class="font-bold text-slate-900 text-lg mb-2">Peroleh Indikasi & Solusi</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    Algoritma Forward Chaining memeriksa aturan IF-AND-THEN secara deterministik, menampilkan alasan kecocokan, dan panduan pertolongan pertama yang sah.
                </p>
                <div class="mt-4 text-[11px] text-emerald-700 font-semibold flex items-center gap-1">
                    <span>Penjelasan Transparan</span>
                    <span>&rarr;</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 5 Diseases Showcase Section --}}
    <section class="py-14 sm:py-20 border-t border-slate-200/80">
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold text-accent uppercase tracking-wider block mb-1">Cakupan Penelitian</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">5 Penyakit Kulit Baku</h2>
                <p class="mt-1 text-xs sm:text-sm text-slate-500">
                    Sesuai dengan dataset asli Tabel 1 publikasi jurnal ilmiah (Praditya et al., 2025)
                </p>
            </div>
            <a href="{{ route('diseases.index') }}" 
                class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-primary hover:bg-white hover:shadow-xs transition">
                Lihat Detail Syarat Aturan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
            {{-- P01 Cacar --}}
            <div class="glass-card card-hover-lift p-5 rounded-3xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-primary/10 text-primary">P01</span>
                        <span class="text-[10px] font-mono text-slate-400">Rule R01</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-1.5">Cacar</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Bentol lenting berisi cairan disertai demam, pusing, nyeri, dan penurunan nafsu makan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-medium text-primary">
                    4 Gejala AND Wajib
                </div>
            </div>

            {{-- P02 Kudis --}}
            <div class="glass-card card-hover-lift p-5 rounded-3xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-primary/10 text-primary">P02</span>
                        <span class="text-[10px] font-mono text-slate-400">Rule R02</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-1.5">Kudis</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Gatal intens malam hari, perubahan tekstur kulit, kerak tebal, luka garukan, dan perubahan warna.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-medium text-primary">
                    5 Gejala AND Wajib
                </div>
            </div>

            {{-- P03 Panu --}}
            <div class="glass-card card-hover-lift p-5 rounded-3xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-primary/10 text-primary">P03</span>
                        <span class="text-[10px] font-mono text-slate-400">Rule R03</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-1.5">Panu</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Bercak putih berbatas tegas disertai rasa gatal dan perih akibat infeksi jamur kulit.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-medium text-primary">
                    3 Gejala AND Wajib
                </div>
            </div>

            {{-- P04 Kutu air --}}
            <div class="glass-card card-hover-lift p-5 rounded-3xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-primary/10 text-primary">P04</span>
                        <span class="text-[10px] font-mono text-slate-400">Rule R04</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-1.5">Kutu air</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Gatal di sela-sela jari kaki, kulit kering pecah-pecah, serta kuku kaki berubah warna dan tebal.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-medium text-primary">
                    3 Gejala AND Wajib
                </div>
            </div>

            {{-- P05 Bisul --}}
            <div class="glass-card card-hover-lift p-5 rounded-3xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-primary/10 text-primary">P05</span>
                        <span class="text-[10px] font-mono text-slate-400">Rule R05</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-1.5">Bisul</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Bentol besar dan keras, nyeri saat tersenggol, titik putih nanah di puncak benjolan, hangat memerah.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-medium text-primary">
                    4 Gejala AND Wajib
                </div>
            </div>
        </div>
    </section>

    {{-- Academic Source Grant Box --}}
    <section class="my-10 relative overflow-hidden rounded-3xl bg-slate-900 text-white p-8 sm:p-10 shadow-xl">
        <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-accent/20 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-accent/20 text-accent text-xs font-semibold uppercase tracking-wider mb-4">
                Ketertelusuran Literatur Ilmiah
            </div>
            <h3 class="text-xl sm:text-2xl font-extrabold text-white mb-2">
                Landasan Riset & Standar Implementasi Jurnal
            </h3>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed mb-4">
                Sistem pakar ini dikembangkan berdasarkan publikasi ilmiah: <em>“Perancangan Sistem Pakar Diagnosis Penyakit Kulit Dengan Menggunakan Algoritma Forward Chaining”</em> oleh Ni Wayan Priscila Yuni Praditya, Evi Purnamasari, dan Ricky Maulana Fajri dalam <strong>Jurnal Ilmiah Informatika Global</strong> (Vol. 16 No. 1, April 2025, hlm. 50–56).
            </p>
            <div class="text-xs text-slate-400">
                Aplikasi menjamin integritas baseline 100% identik dengan tabel penelitian tanpa mengubah bobot atau logika kaidah.
            </div>
        </div>
    </section>
</x-layouts.public>
