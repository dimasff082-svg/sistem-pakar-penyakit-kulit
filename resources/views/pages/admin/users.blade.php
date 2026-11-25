<x-layouts.admin title="Kelola Pengguna — Panel Admin & Pakar">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Pengelolaan Pengguna & Hak Akses
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-600">
                Manajemen akun terdaftar, pengaturan peran (Role), reset kata sandi, serta pemantauan aktivitas konsultasi pengguna
            </p>
        </div>

        @livewire('admin.user-manager')
    </div>
</x-layouts.admin>
