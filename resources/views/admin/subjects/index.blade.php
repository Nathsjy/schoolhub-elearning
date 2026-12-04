<x-layouts.app>
    <x-slot:title>Mata Pelajaran</x-slot:title>
    <x-slot:header>Manajemen Mata Pelajaran</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{
        editModal: false,
        editUrl: '',
        editCode: '',
        editName: '',
        editDesc: '',
        openEdit(el) {
            this.editUrl = el.dataset.url;
            this.editCode = el.dataset.code;
            this.editName = el.dataset.name;
            this.editDesc = el.dataset.desc || '';
            this.editModal = true;
        }
    }">
        <!-- Form Tambah Mapel -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h3 class="text-base font-bold text-slate-900 mb-1">Tambah Mata Pelajaran</h3>
            <p class="text-xs text-slate-500 mb-4">Tambahkan mata pelajaran ke dalam kurikulum sekolah.</p>

            <form method="POST" action="{{ route('admin.subjects.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kode Mata Pelajaran</label>
                    <input type="text" name="code" placeholder="Contoh: MAT-10" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Mata Pelajaran</label>
                    <input type="text" name="name" placeholder="Contoh: Matematika Wajib" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi / Kompetensi Dasar</label>
                    <textarea name="description" rows="3" placeholder="Uraian ringkas silabus mata pelajaran..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-xs transition flex items-center justify-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Simpan Mata Pelajaran</span>
                </button>
            </form>
        </div>

        <!-- Tabel List Mapel -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Mata Pelajaran</h3>
                    <p class="text-xs text-slate-500">Seluruh mata pelajaran aktif dalam kurikulum sekolah.</p>
                </div>

                <form method="GET" action="{{ route('admin.subjects.index') }}" class="w-full sm:w-64 relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama..."
                           class="w-full pl-9 pr-3.5 py-1.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Nama Mata Pelajaran</th>
                            <th class="px-4 py-3 font-semibold">Digunakan Pada</th>
                            <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($subjects as $s)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 text-xs font-mono font-bold text-indigo-700">
                                    {{ $s->code }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $s->name }}</div>
                                    <div class="text-xs text-slate-400 line-clamp-1">{{ $s->description ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">
                                    <span class="inline-flex px-2 py-0.5 rounded bg-slate-100 font-semibold text-slate-700">
                                        {{ $s->classes_count }} Kelas
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right space-x-2">
                                    <button type="button"
                                            data-url="{{ route('admin.subjects.update', $s) }}"
                                            data-code="{{ $s->code }}"
                                            data-name="{{ $s->name }}"
                                            data-desc="{{ $s->description }}"
                                            @click="openEdit($el)"
                                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                        Ubah
                                    </button>
                                    <form method="POST" action="{{ route('admin.subjects.destroy', $s) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 ml-2">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($subjects->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $subjects->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Edit Mapel -->
        <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" style="display: none;">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200" @click.away="editModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Ubah Mata Pelajaran</h3>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form :action="editUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kode Mata Pelajaran</label>
                        <input type="text" name="code" x-model="editCode" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nama Mata Pelajaran</label>
                        <input type="text" name="name" x-model="editName" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi</label>
                        <textarea name="description" rows="3" x-model="editDesc" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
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
