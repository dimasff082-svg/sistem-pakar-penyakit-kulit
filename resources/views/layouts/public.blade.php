<x-layouts.base :title="$title ?? 'Sistem Pakar Penyakit Kulit'">
    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-accent flex items-center justify-center text-white shadow-sm group-hover:shadow transition-shadow">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-base sm:text-lg text-slate-900 leading-tight">Dermacare Expert</div>
                        <div class="text-xs text-slate-500 hidden sm:block">Sistem Pakar Kulit • Forward Chaining</div>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}" class="transition-colors hover:text-primary {{ request()->routeIs('home') ? 'text-primary font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('diseases.index') }}" class="transition-colors hover:text-primary {{ request()->routeIs('diseases.index') ? 'text-primary font-semibold' : '' }}">Informasi 5 Penyakit</a>
                    @auth
                        @if(auth()->user()->isAdminPakar())
                            <a href="{{ route('admin.dashboard') }}" class="transition-colors hover:text-primary font-semibold text-accent">Dashboard Admin</a>
                        @else
                            <a href="{{ route('diagnosis.index') }}" class="transition-colors hover:text-primary {{ request()->routeIs('diagnosis.index') ? 'text-primary font-semibold' : '' }}">Form Diagnosis</a>
                            <a href="{{ route('diagnosis.history') }}" class="transition-colors hover:text-primary {{ request()->routeIs('diagnosis.history') ? 'text-primary font-semibold' : '' }}">Riwayat Saya</a>
                        @endif
                    @endauth
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        @if(auth()->user()->isAdminPakar())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-dark rounded-xl shadow-sm transition">
                                Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('diagnosis.index') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-accent hover:bg-accent-dark rounded-xl shadow-sm transition">
                                Mulai Diagnosis
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition" title="Keluar">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-primary transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white bg-primary hover:bg-primary-dark rounded-xl shadow-sm transition">
                            Daftar Akun
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Main Container --}}
    <main class="grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <x-flash-messages />
            {{ $slot }}
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mt-auto bg-white border-t border-slate-200/80 py-8 text-xs sm:text-sm text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <div class="font-bold text-slate-800 text-base mb-1">Dermacare Expert</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Sistem pakar identifikasi awal kemungkinan penyakit kulit dengan metode penalaran Forward Chaining berdasarkan 19 gejala dan 5 aturan deterministik jurnal ilmiah.
                    </p>
                </div>
                <div>
                    <div class="font-semibold text-slate-800 mb-1">Sumber Penelitian Ilmiah:</div>
                    <p class="text-xs text-slate-500 leading-relaxed italic">
                        Ni Wayan Priscila Yuni Praditya, Evi Purnamasari, Ricky Maulana Fajri (2025). “Perancangan Sistem Pakar Diagnosis Penyakit Kulit Dengan Menggunakan Algoritma Forward Chaining,” <span class="font-medium text-slate-600">Jurnal Ilmiah Informatika Global</span>, Vol. 16 No. 1, hlm. 50–56.
                    </p>
                </div>
                <div>
                    <div class="font-semibold text-slate-800 mb-1">Batasan Hukum & Medis:</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Aplikasi ini merupakan sarana bantu edukatif dan identifikasi awal. Tidak menyediakan resep obat atau diagnosis klinis mengikat. Selalu periksakan diri ke dokter spesialis kulit (Sp.D.V.E).
                    </p>
                </div>
            </div>
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <div>&copy; {{ date('Y') }} Dermacare Expert • Stack Laravel 13 & Livewire 4.</div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                    <a href="{{ route('diseases.index') }}" class="hover:underline">5 Penyakit</a>
                    @guest
                        <a href="{{ route('login') }}" class="hover:underline">Login Admin</a>
                    @endguest
                </div>
            </div>
        </div>
    </footer>
</x-layouts.base>
