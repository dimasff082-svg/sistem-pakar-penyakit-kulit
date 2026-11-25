<x-layouts.admin title="Data Gejala — Panel Admin & Pakar">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Data 19 Gejala Kulit (Baseline Jurnal)
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Daftar gejala baku kode G20–G38 yang diambil dari Tabel 2 publikasi jurnal (Praditya et al., 2025)
                </p>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                Baseline Terkunci (Read-Only)
            </div>
        </div>

        {{-- Search Toolbar --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <form method="GET" action="{{ route('admin.symptoms') }}" class="grow max-w-md flex gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}"
                    placeholder="Cari kode atau deskripsi gejala..."
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                <button type="submit"
                    class="px-4 py-2 bg-primary text-white rounded-xl text-xs font-semibold hover:bg-primary-dark transition">
                    Cari
                </button>
                @if(!empty($search))
                    <a href="{{ route('admin.symptoms') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 self-center">
                        Reset
                    </a>
                @endif
            </form>

            <div class="text-xs text-slate-400 font-medium">
                Total: {{ $symptoms->count() }} Gejala
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Kode Aplikasi</th>
                            <th class="py-3 px-4">Nomor Asli Jurnal</th>
                            <th class="py-3 px-4">Deskripsi Gejala</th>
                            <th class="py-3 px-4">Digunakan dalam Aturan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($symptoms as $symptom)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 font-mono font-bold text-primary">
                                    {{ $symptom->code }}
                                </td>
                                <td class="py-3 px-4 text-slate-500 font-mono">
                                    {{ $symptom->original_number }}
                                </td>
                                <td class="py-3 px-4 font-medium text-slate-900">
                                    {{ $symptom->description }}
                                </td>
                                <td class="py-3 px-4">
                                    @if($symptom->rules->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($symptom->rules as $r)
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-mono text-[11px] font-semibold">
                                                    {{ $r->code }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400 text-xs">
                                    Tidak ada gejala yang sesuai dengan pencarian "{{ $search }}".
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
