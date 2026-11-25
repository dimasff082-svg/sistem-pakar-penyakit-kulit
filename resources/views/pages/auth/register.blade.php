<x-layouts.base title="Daftar Akun Baru — Sistem Pakar Penyakit Kulit">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-12 sm:px-6 lg:px-8 bg-medical-bg">
        <div class="sm:mx-auto sm:w-full sm:max-w-lg text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary to-accent flex items-center justify-center text-white shadow-md">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
            </a>
            <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pendaftaran Akun Pengguna
            </h2>
            <p class="mt-2 text-xs sm:text-sm text-slate-600">
                Buat akun untuk memulai identifikasi gejala kulit dan menyimpan riwayat konsultasi
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-lg">
            <div class="bg-white py-8 px-5 sm:px-10 shadow-sm border border-slate-200/80 rounded-2xl">
                <x-flash-messages />

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs sm:text-sm font-semibold text-slate-700">
                            Nama Lengkap
                        </label>
                        <div class="mt-1">
                            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                                class="appearance-none block w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
                                placeholder="Nama lengkap Anda">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs sm:text-sm font-semibold text-slate-700">
                            Alamat Email
                        </label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                                class="appearance-none block w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
                                placeholder="nama@email.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs sm:text-sm font-semibold text-slate-700">
                                Kata Sandi
                            </label>
                            <div class="mt-1">
                                <input id="password" name="password" type="password" autocomplete="new-password" required
                                    class="appearance-none block w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
                                    placeholder="Minimal 8 karakter">
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs sm:text-sm font-semibold text-slate-700">
                                Konfirmasi Kata Sandi
                            </label>
                            <div class="mt-1">
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                                    class="appearance-none block w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
                                    placeholder="Ulangi kata sandi">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" name="agree_terms" value="1" {{ old('agree_terms') ? 'checked' : '' }} required
                                class="mt-1 h-4 w-4 text-primary focus:ring-primary border-slate-300 rounded transition">
                            <span class="text-xs text-slate-600 leading-relaxed">
                                Saya menyetujui kebijakan privasi data dan memahami bahwa data gejala hanya disimpan untuk riwayat akun pribadi saya.
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" name="agree_medical_disclaimer" value="1" {{ old('agree_medical_disclaimer') ? 'checked' : '' }} required
                                class="mt-1 h-4 w-4 text-primary focus:ring-primary border-slate-300 rounded transition">
                            <span class="text-xs text-slate-600 leading-relaxed">
                                <strong>Saya memahami sepenuhnya</strong> bahwa hasil identifikasi sistem pakar ini merupakan indikasi awal penalaran aturan dan <strong>bukan diagnosis medis</strong> dari tenaga kesehatan.
                            </span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-semibold text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>

                <div class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-600">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-dark underline">
                        Masuk di sini
                    </a>
                </div>
            </div>

            <div class="mt-6">
                <x-medical-notice />
            </div>
        </div>
    </div>
</x-layouts.base>
