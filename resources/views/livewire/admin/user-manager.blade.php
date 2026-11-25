<div class="space-y-6">
    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Akun</div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $totalUsers }}</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pengguna Pasien (USER)</div>
                <div class="text-2xl font-extrabold text-emerald-700">{{ $totalRegular }}</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Admin & Pakar Medis</div>
                <div class="text-2xl font-extrabold text-amber-700">{{ $totalAdmin }}</div>
            </div>
        </div>
    </div>

    {{-- Toolbar: Search, Filter & Add Button --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto grow max-w-xl">
            <div class="relative grow">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email pengguna..."
                    class="w-full pl-9 pr-4 py-2 border rounded-xl border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>

            <select wire:model.live="roleFilter" class="px-3 py-2 border rounded-xl border-slate-300 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent shrink-0">
                <option value="">Semua Peran (Role)</option>
                <option value="USER">Pengguna (USER)</option>
                <option value="ADMIN_PAKAR">Admin / Pakar Medis</option>
            </select>
        </div>

        <button type="button" wire:click="openCreateModal"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-semibold shadow-sm transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Pengguna Baru
        </button>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Peran (Role)</th>
                        <th class="py-3 px-4 text-center">Konsultasi Diagnosis</th>
                        <th class="py-3 px-4">Terdaftar</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary/20 to-accent/20 text-primary font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($u->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                        <div class="text-xs text-slate-500 font-mono">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                @if($u->isAdminPakar())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                        Admin / Pakar Medis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Pengguna (USER)
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-bold text-slate-800 font-mono">{{ $u->diagnoses_count }}</span>
                                <span class="text-[11px] text-slate-400">kali</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-500">
                                {{ $u->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-1 whitespace-nowrap">
                                <button type="button" wire:click="openRoleModal({{ $u->id }})"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition"
                                    title="Ubah Role">
                                    Ubah Peran
                                </button>

                                <button type="button" wire:click="openPasswordModal({{ $u->id }})"
                                    class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition"
                                    title="Reset Password">
                                    Reset Sandi
                                </button>

                                @if($u->id !== auth()->id())
                                    <button type="button" wire:click="deleteUser({{ $u->id }})"
                                        wire:confirm="Yakin ingin menghapus akun pengguna '{{ $u->name }}'? Seluruh catatan konsultasi pengguna ini juga akan terhapus."
                                        class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                        title="Hapus Pengguna">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                Tidak ada akun pengguna yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- Modal: Create User --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-900 text-base">Tambah Akun Pengguna / Admin</h3>
                    <button type="button" wire:click="closeCreateModal" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="createUser" class="space-y-3 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" wire:model="create_name" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('create_name') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Alamat Email</label>
                        <input type="email" wire:model="create_email" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('create_email') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kata Sandi Awal</label>
                        <input type="password" wire:model="create_password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('create_password') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Peran Akses (Role)</label>
                        <select wire:model="create_role" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                            <option value="USER">Pengguna Biasa (USER)</option>
                            <option value="ADMIN_PAKAR">Admin / Pakar Medis (ADMIN_PAKAR)</option>
                        </select>
                        @error('create_role') <span class="text-rose-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-end gap-3">
                        <button type="button" wire:click="closeCreateModal" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark">
                            Buat Akun Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal: Edit Role --}}
    @if($showRoleModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-900 text-base">Ubah Peran Pengguna</h3>
                    <button type="button" wire:click="closeRoleModal" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="text-xs text-slate-600">
                    Ubah peran untuk: <strong class="text-slate-900">{{ $selectedUserName }}</strong>
                </div>

                <form wire:submit.prevent="updateRole" class="space-y-3 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Pilih Peran Baru</label>
                        <select wire:model="selectedUserRole" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                            <option value="USER">Pengguna (USER)</option>
                            <option value="ADMIN_PAKAR">Admin / Pakar Medis (ADMIN_PAKAR)</option>
                        </select>
                        @error('selectedUserRole') <span class="text-rose-600 text-[11px] block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-end gap-3">
                        <button type="button" wire:click="closeRoleModal" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark">
                            Simpan Peran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal: Reset Password --}}
    @if($showPasswordModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-slate-900 text-base">Reset Kata Sandi Pengguna</h3>
                    <button type="button" wire:click="closePasswordModal" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="text-xs text-slate-600">
                    Menetapkan kata sandi baru untuk: <strong class="text-slate-900">{{ $passwordUserName }}</strong>
                </div>

                <form wire:submit.prevent="resetPassword" class="space-y-3 text-xs sm:text-sm">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                        <input type="password" wire:model="new_password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 border rounded-xl border-slate-300 text-xs">
                        @error('new_password') <span class="text-rose-600 text-[11px] block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-end gap-3">
                        <button type="button" wire:click="closePasswordModal" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
