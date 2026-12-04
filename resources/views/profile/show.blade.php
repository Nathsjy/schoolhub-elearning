<x-layouts.app>
    <x-slot:title>Profil Saya</x-slot:title>
    <x-slot:header>Profil Pengguna</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card Overview -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col items-center text-center">
            <div class="relative mb-4">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover ring-4 ring-indigo-50">
                @else
                    <div class="w-24 h-24 rounded-full bg-indigo-100 text-indigo-700 font-bold text-2xl flex items-center justify-center ring-4 ring-indigo-50">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
            </div>

            <h3 class="text-lg font-bold text-slate-900">{{ $user->name }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>

            <div class="mt-3">
                @if($user->hasRole('admin'))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        Administrator
                    </span>
                @elseif($user->hasRole('teacher'))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Guru Pengampu
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Siswa
                    </span>
                @endif
            </div>

            <div class="w-full mt-6 pt-6 border-t border-slate-100 space-y-3 text-left text-xs">
                @if($user->teacher)
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">NIP</span>
                        <span class="font-medium text-slate-800">{{ $user->teacher->nip }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Gelar / Kualifikasi</span>
                        <span class="font-medium text-slate-800">{{ $user->teacher->qualification ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Jenis Kelamin</span>
                        <span class="font-medium text-slate-800">{{ $user->teacher->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                @elseif($user->student)
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">NIS / NISN</span>
                        <span class="font-medium text-slate-800">{{ $user->student->nis }} / {{ $user->student->nisn ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Kelas Terdaftar</span>
                        <span class="font-semibold text-indigo-600">
                            {{ $user->student->classes->pluck('name')->join(', ') ?: 'Belum ada kelas' }}
                        </span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Nama Orang Tua/Wali</span>
                        <span class="font-medium text-slate-800">{{ $user->student->parent_name ?? '-' }}</span>
                    </div>
                @endif
                <div class="flex justify-between py-1">
                    <span class="text-slate-500">No. Telepon</span>
                    <span class="font-medium text-slate-800">{{ $user->phone ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h4 class="text-base font-bold text-slate-900 mb-1">Pengaturan Profil</h4>
            <p class="text-xs text-slate-500 mb-6">Perbarui informasi kontak, foto profil, dan kata sandi akun Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                        <input type="text" value="{{ $user->name }}" disabled
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm cursor-not-allowed">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="avatar" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Ubah Foto Profil</label>
                        <input type="file" id="avatar" name="avatar" accept="image/*"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>

                <div class="pt-5 border-t border-slate-100">
                    <h5 class="text-sm font-semibold text-slate-900 mb-3">Ubah Kata Sandi (Opsional)</h5>
                    <div class="space-y-4">
                        <div>
                            <label for="current_password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Saat Ini</label>
                            <input type="password" id="current_password" name="current_password"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="new_password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Baru</label>
                                <input type="password" id="new_password" name="new_password"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="new_password_confirmation" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm transition flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

