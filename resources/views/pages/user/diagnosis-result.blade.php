<x-layouts.app title="Hasil Identifikasi Gejala Kulit">
    <div class="max-w-4xl mx-auto space-y-6">
        {{-- Header Result --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">
                        Hasil Identifikasi Awal
                    </span>
                    <span class="text-xs text-slate-400 font-mono">
                        ID: #{{ $diagnosis->id }} • {{ $diagnosis->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    Laporan Hasil Inferensi Gejala
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('diagnosis.index') }}"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-xs">
                    Identifikasi Ulang
                </a>
                <a href="{{ route('diagnosis.history') }}"
                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-primary hover:bg-primary-dark text-white transition shadow-xs">
                    Riwayat Saya
                </a>
            </div>
        </div>

        {{-- Match Status Banner --}}
        @php
            $status = $diagnosis->status;
            $matchedRules = $resultSnapshot['matched_rules'] ?? [];
            $matchedDiseases = $resultSnapshot['matched_diseases'] ?? [];
            $careGuides = $resultSnapshot['care_guides'] ?? [];
            $selectedDetail = $inputSnapshot['selected_symptoms_detail'] ?? [];
        @endphp

        @if($status === \App\Enums\DiagnosisStatus::MatchSingle)
            <div class="p-6 rounded-2xl border border-emerald-200 bg-emerald-50/70 shadow-xs">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="grow">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Status Hasil: Indikasi Ditemukan (Tunggal)</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                            Indikasi: {{ $matchedDiseases[0]['name'] ?? 'Penyakit Kulit' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                            Berdasarkan aturan sistem pakar Forward Chaining, seluruh kombinasi gejala wajib pada <strong>Aturan {{ $matchedRules[0]['rule_code'] ?? '' }}</strong> terpenuhi secara deterministik.
                        </p>
                    </div>
                </div>
            </div>
        @elseif($status === \App\Enums\DiagnosisStatus::MatchMultiple)
            <div class="p-6 rounded-2xl border border-amber-200 bg-amber-50/70 shadow-xs">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="grow">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Status Hasil: Beberapa Indikasi Ditemukan</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                            Indikasi: {{ implode(' & ', array_column($matchedDiseases, 'name')) }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                            Gejala yang Anda pilih memenuhi secara lengkap lebih dari satu aturan diagnosis jurnal. Seluruh indikasi ditampilkan secara setara tanpa spekulasi probabilitas.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="p-6 rounded-2xl border border-slate-300 bg-white shadow-xs">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-slate-400 text-white flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="grow">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Hasil: Tidak Ada Aturan yang Cocok</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mt-1">
                            Tidak Ditemukan Indikasi Sesuai Aturan Jurnal
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                            Kombinasi gejala yang Anda pilih tidak melengkapi seluruh kondisi prasyarat (AND) dari 5 aturan baseline dalam jurnal penelitian. Sistem tidak memaksakan penyakit terdekat atau mereka-reka persentase kemungkinan.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Panel Alasan Inferensi --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-7 shadow-xs">
            <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Mengapa Hasil Ini Muncul? (Transparansi Inferensi)
            </h3>

            {{-- Gejala Dipilih Pengguna --}}
            <div class="mb-5">
                <div class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Gejala yang Anda Pilih ({{ count($selectedDetail) }} Gejala):
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($selectedDetail as $item)
                        <div class="flex items-start gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                            <span class="font-mono font-bold text-primary shrink-0">{{ $item['code'] }}</span>
                            <span class="leading-relaxed">{{ $item['description'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Aturan yang Cocok --}}
            @if(!empty($matchedRules))
                <div class="pt-4 border-t border-slate-100">
                    <div class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">
                        Kesesuaian Aturan IF-AND-THEN Jurnal:
                    </div>
                    <div class="space-y-3">
                        @foreach($matchedRules as $rule)
                            <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-200 text-xs">
                                <div class="flex items-center justify-between font-semibold text-emerald-950 mb-1.5">
                                    <span>Aturan {{ $rule['rule_code'] }} &rarr; Indikasi: {{ $rule['disease_name'] }} ({{ $rule['disease_code'] }})</span>
                                    <span class="text-[11px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-mono">100% Terpenuhi</span>
                                </div>
                                <div class="text-slate-600 leading-relaxed">
                                    Syarat logika AND:
                                    <code class="font-mono text-emerald-900 bg-white px-2 py-0.5 rounded border border-emerald-200 font-bold">
                                        {{ implode(' AND ', $rule['required_symptoms']) }}
                                    </code>
                                </div>
                                <div class="text-[11px] text-emerald-700 mt-1">
                                    ✓ Seluruh gejala prasyarat di atas ada dalam daftar gejala yang Anda pilih.
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Panel Panduan Edukasi Penanganan Awal --}}
        @if(!empty($matchedDiseases))
            @foreach($matchedDiseases as $disease)
                @php
                    $guide = $careGuides[$disease['code']] ?? null;
                    $isAvailable = $guide && !isset($guide['available']);
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-7 shadow-xs">
                    <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
                        <span class="px-2.5 py-0.5 rounded-md bg-accent/15 text-accent-dark font-mono text-xs font-bold">
                            {{ $disease['code'] }}
                        </span>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                            Panduan Edukasi Penanganan: {{ $disease['name'] }}
                        </h3>
                    </div>

                    @if($isAvailable)
                        <div class="space-y-4 text-xs sm:text-sm">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed">
                                <span class="font-bold text-slate-900 block mb-1">{{ $guide['title'] }}</span>
                                {{ $guide['summary'] }}
                            </div>

                            @if(!empty($guide['first_aid_steps']))
                                <div>
                                    <div class="font-bold text-emerald-800 mb-2 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Solusi Penanganan Awal yang Dianjurkan:
                                    </div>
                                    <ul class="space-y-2 text-slate-700 pl-1 leading-relaxed">
                                        @foreach($guide['first_aid_steps'] as $idx => $step)
                                            <li class="flex items-start gap-2.5">
                                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5 border border-emerald-200">
                                                    {{ chr(97 + $idx) }}
                                                </span>
                                                <span class="text-xs sm:text-sm">{{ $step }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(!empty($guide['avoid_steps']))
                                <div>
                                    <div class="font-bold text-rose-800 mb-1.5 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Tindakan yang Harus Dihindari:
                                    </div>
                                    <ul class="list-disc list-inside space-y-1 text-rose-900/90 pl-2 leading-relaxed">
                                        @foreach($guide['avoid_steps'] as $step)
                                            <li>{{ $step }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(!empty($guide['seek_care_guidance']))
                                <div class="p-3.5 rounded-xl bg-blue-50/70 border border-blue-200 text-blue-900">
                                    <span class="font-bold block mb-1">Kapan Harus Berkonsultasi ke Dokter:</span>
                                    <p class="leading-relaxed">{{ $guide['seek_care_guidance'] }}</p>
                                </div>
                            @endif

                            @if(!empty($guide['emergency_notice']))
                                <div class="p-3.5 rounded-xl bg-rose-50/80 border border-rose-200 text-rose-900">
                                    <span class="font-bold block mb-1">Tanda Bahaya Medis (Segera ke Fasilitas Kesehatan):</span>
                                    <p class="leading-relaxed">{{ $guide['emergency_notice'] }}</p>
                                </div>
                            @endif

                            {{-- Medical Reviewer Credentials & Evidence --}}
                            <div class="pt-4 border-t border-slate-100 text-xs text-slate-500">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Telah divalidasi oleh: <strong class="text-slate-700">{{ $guide['reviewer_name'] }}</strong> ({{ $guide['reviewer_credentials'] }}) pada {{ \Carbon\Carbon::parse($guide['reviewed_at'])->translatedFormat('d F Y') }}</span>
                                </div>

                                @if(!empty($guide['sources']))
                                    <div class="mt-2 text-[11px] text-slate-500">
                                        Sumber referensi medis:
                                        @foreach($guide['sources'] as $src)
                                            <a href="{{ $src['url'] }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline font-medium inline-block mr-2">
                                                {{ $src['title'] }} ({{ $src['organization'] }}) &nearr;
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-xs sm:text-sm text-amber-900 bg-amber-50 p-4 rounded-xl border border-amber-200 leading-relaxed flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div>
                                <span class="font-bold block mb-0.5">Panduan Edukasi Belum Tersedia / Menunggu Validasi Klinis</span>
                                {{ $guide['notice'] ?? 'Panduan penanganan klinis untuk kondisi ini belum tervalidasi oleh tenaga medis yang berwenang. Jangan mengonsumsi atau mengoleskan obat tanpa anjuran dokter.' }}
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif

        {{-- Safety Notice Global --}}
        <div>
            <x-medical-notice />
        </div>

        {{-- Bottom Actions --}}
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>Snapshot basis pengetahuan: <span class="font-mono font-medium">{{ $resultSnapshot['knowledge_version'] ?? 'journal-2025-v1' }}</span></div>
            <div class="flex items-center gap-3">
                <a href="{{ route('diagnosis.index') }}" class="text-primary hover:underline font-semibold">Identifikasi Ulang</a>
                <span>•</span>
                <a href="{{ route('diagnosis.history') }}" class="text-primary hover:underline font-semibold">Riwayat Saya</a>
                <span>•</span>
                <a href="{{ route('home') }}" class="text-slate-600 hover:underline">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</x-layouts.app>
