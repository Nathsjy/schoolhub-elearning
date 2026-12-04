<x-layouts.app>
    <x-slot:title>Tahun Ajaran</x-slot:title>
    <x-slot:header>Manajemen Tahun Ajaran & Semester</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{
        editModal: false,
        editUrl: '',
        editName: '',
        editSemester: 'Ganjil',
        editStart: '',
        editEnd: '',
        openEdit(el) {
            this.editUrl = el.dataset.url;
            this.editName = el.dataset.name;
            this.editSemester = el.dataset.semester;
            this.editStart = el.dataset.start || '';
            this.editEnd = el.dataset.end || '';
            this.editModal = true;
        }
    }">
        <!-- Form Tambah -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h3 class="text-base font-bold text-slate-900 mb-1">Tambah Tahun Ajaran</h3>
            <p class="text-xs text-slate-500 mb-4">Tambahkan periode akademik sekolah baru.</p>

            <form method="POST" action="{{ route('admin.academic-years.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Tahun Ajaran</label>
                    <input type="text" name="name" placeholder="Contoh: 2025/2026" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Semester</label>
                    <select name="semester" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                    <label for="is_active" class="text-xs font-medium text-slate-700">Jadikan tahun ajaran aktif</label>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-xs transition flex items-center justify-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Simpan Tahun Ajaran</span>
                </button>
            </form>
        </div>

        <!-- Tabel List -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Tahun Ajaran</h3>
                    <p class="text-xs text-slate-500">Periode aktif menentukan filter kurikulum kelas berjalan.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tahun Ajaran</th>
                            <th class="px-4 py-3 font-semibold">Semester</th>
                            <th class="px-4 py-3 font-semibold">Jumlah Kelas</th>
                            <th class="px-4 py-3 font-semibold text-center">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($academicYears as $year)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $year->name }}
                                </td>
                                <td class="px-4 py-3.5 text-slate-600">
                                    {{ $year->semester }}
                                </td>
                                <td class="px-4 py-3.5 text-slate-600">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                        {{ $year->classes_count }} Kelas
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @if($year->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2">
                                    <button type="button"
                                            data-url="{{ route('admin.academic-years.update', $year) }}"
                                            data-name="{{ $year->name }}"
                                            data-semester="{{ $year->semester }}"
                                            data-start="{{ optional($year->start_date)->format('Y-m-d') }}"
                                            data-end="{{ optional($year->end_date)->format('Y-m-d') }}"
                                            @click="openEdit($el)"
                                            class="text-xs font-semibold text-slate-600 hover:text-indigo-700">
                                        Ubah
                                    </button>
                                    @if(!$year->is_active)
                                        <form method="POST" action="{{ route('admin.academic-years.set-active', $year) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 ml-1">
                                                Aktifkan
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.academic-years.destroy', $year) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tahun ajaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 ml-1">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data tahun ajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($academicYears->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $academicYears->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Edit Tahun Ajaran -->
        <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" style="display: none;">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200" @click.away="editModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Ubah Tahun Ajaran</h3>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form :action="editUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Tahun Ajaran</label>
                        <input type="text" name="name" x-model="editName" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Semester</label>
                        <select name="semester" x-model="editSemester" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Mulai</label>
                            <input type="date" name="start_date" x-model="editStart" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal Selesai</label>
                            <input type="date" name="end_date" x-model="editEnd" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
