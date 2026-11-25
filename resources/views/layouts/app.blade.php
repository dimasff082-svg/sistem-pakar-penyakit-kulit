<x-layouts.base :title="$title ?? 'Panel Pengguna — Sistem Pakar Penyakit Kulit'">
    {{-- Header / Navbar for Authenticated USER --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-accent flex items-center justify-center text-white shadow-sm group-hover:shadow transition-shadow">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-bold text-base sm:text-lg text-slate-900 leading-tight">Dermacare Expert</div>
                            <div class="text-xs text-slate-500 hidden sm:block">Identifikasi Awal Gejala Kulit</div>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                        <a href="{{ route('home') }}" class="transition-colors hover:text-primary {{ request()->routeIs('home') ? 'text-primary font-semibold' : '' }}">Beranda</a>
                        <a href="{{ route('diseases.index') }}" class="transition-colors hover:text-primary {{ request()->routeIs('diseases.index') ? 'text-primary font-semibold' : '' }}">Informasi 5 Penyakit</a>
                        <a href="{{ route('diagnosis.index') }}" class="transition-colors hover:text-primary {{ request()->routeIs('diagnosis.index') ? 'text-primary font-semibold' : '' }}">Form Diagnosis</a>
                        <a href="{{ route('diagnosis.history') }}" class="transition-colors hover:text-primary {{ request()->routeIs('diagnosis.history') ? 'text-primary font-semibold' : '' }}">Riwayat Saya</a>
                    </nav>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs sm:text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="text-xs text-slate-500">{{ auth()->user()->email }}</span>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                        Pengguna
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs sm:text-sm font-medium text-slate-600 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 rounded-lg transition" title="Keluar">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Mobile Subnav --}}
            <div class="flex md:hidden border-t border-slate-100 py-2.5 gap-4 text-xs font-medium overflow-x-auto">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary font-semibold' : 'text-slate-600' }}">Beranda</a>
                <a href="{{ route('diseases.index') }}" class="{{ request()->routeIs('diseases.index') ? 'text-primary font-semibold' : 'text-slate-600' }}">5 Penyakit</a>
                <a href="{{ route('diagnosis.index') }}" class="{{ request()->routeIs('diagnosis.index') ? 'text-primary font-semibold' : 'text-slate-600' }}">Form Diagnosis</a>
                <a href="{{ route('diagnosis.history') }}" class="{{ request()->routeIs('diagnosis.history') ? 'text-primary font-semibold' : 'text-slate-600' }}">Riwayat Saya</a>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <x-flash-messages />
            {{ $slot }}
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mt-auto bg-white border-t border-slate-200/80 py-6 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>&copy; {{ date('Y') }} Dermacare Expert • Sistem Pakar Penyakit Kulit (Praditya et al., 2025).</div>
            <div class="text-slate-400">Hasil indikasi bukan diagnosis medis resmi.</div>
        </div>
    </footer>
</x-layouts.base>
