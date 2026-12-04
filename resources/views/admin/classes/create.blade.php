<x-layouts.app>
    <x-slot:title>Buat Kelas Baru</x-slot:title>
    <x-slot:header>Tambah Rombongan Belajar</x-slot:header>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-900">Formulir Kelas Baru</h3>
            <p class="text-xs text-slate-500">Tentukan nama rombel, jenjang tingkat, dan wali kelas pengampu.</p>
        </div>

        <form method="POST" action="{{ route('admin.classes.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tahun Ajaran</label>
                <select name="academic_year_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                    @foreach($academicYears as $y)
                        <option value="{{ $y->id }}" {{ $y->is_active ? 'selected' : '' }}>
                            {{ $y->name }} - Semester {{ $y->semester }} {{ $y->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kelas</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="misal: X MIPA 1" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tingkat / Jenjang</label>
                    <select name="grade_level" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                        <option value="10">10 (Sepuluh)</option>
                        <option value="11">11 (Sebelas)</option>
                        <option value="12">12 (Dua Belas)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Wali Kelas (Opsional)</label>
                <select name="homeroom_teacher_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Guru Wali Kelas --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ old('homeroom_teacher_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->user->name }} (NIP: {{ $t->nip }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.classes.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Kelas</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

