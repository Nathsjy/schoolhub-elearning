<x-layouts.app>
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:header>Manajemen Akun Pengguna</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" x-data="{
        resetModal: false,
        targetName: '',
        resetAction: '',
        openReset(name, url) {
            this.targetName = name;
            this.resetAction = url;
            this.resetModal = true;
        }
    }">
        <div class="p-5 border-b border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="w-full md:w-auto flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                           class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <select name="role" onchange="this.form.submit()" class="w-full sm:w-44 px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Peran</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="teacher" {{ request('role') === 'teacher' ? 'selected' : '' }}>Guru</option>
                    <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Siswa</option>
                </select>

                @if(request('search') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">Reset</a>
                @endif
            </form>

            <div class="text-xs text-slate-500">
                Total: <strong class="text-slate-900">{{ $users->total() }}</strong> akun terdaftar
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Pengguna</th>
                        <th class="px-4 py-3 font-semibold">Peran</th>
                        <th class="px-4 py-3 font-semibold text-center">Status Akun</th>
                        <th class="px-4 py-3 font-semibold">Terdaftar</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                <div class="text-xs text-slate-400">{{ $u->email }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if($u->hasRole('admin'))
                                    <span class="inline-flex px-2 py-0.5 rounded font-semibold bg-rose-50 text-rose-700 border border-rose-200">Administrator</span>
                                @elseif($u->hasRole('teacher'))
                                    <span class="inline-flex px-2 py-0.5 rounded font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Guru</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Siswa</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($u->is_active)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500">
                                {{ $u->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <button type="button"
                                        data-name="{{ $u->name }}"
                                        data-url="{{ route('admin.users.reset-password', $u) }}"
                                        @click="openReset($el.dataset.name, $el.dataset.url)"
                                        class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Atur Ulang Sandi
                                </button>

                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktif akun ini?')">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold {{ $u->is_active ? 'text-rose-600 hover:text-rose-800' : 'text-emerald-600 hover:text-emerald-800' }} ml-2">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data pengguna.</td>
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

        <!-- Modal Reset Password -->
        <div x-show="resetModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" style="display: none;">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200" @click.away="resetModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Atur Ulang Kata Sandi</h3>
                    <button type="button" @click="resetModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form :action="resetAction" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <p class="text-xs text-slate-600">Masukkan kata sandi baru untuk akun <strong class="text-slate-900" x-text="targetName"></strong>.</p>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="new_password" required minlength="6" placeholder="Minimal 6 karakter"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="resetModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs">
                            Simpan Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
