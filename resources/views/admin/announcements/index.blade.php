<x-layouts.app>
    <x-slot:title>Pengumuman Sekolah</x-slot:title>
    <x-slot:header>Manajemen Pengumuman Sekolah</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{
        editModal: false,
        editUrl: '',
        editTitle: '',
        editTarget: 'all',
        editClass: '',
        editContent: '',
        openEdit(el) {
            this.editUrl = el.dataset.url;
            this.editTitle = el.dataset.title;
            this.editTarget = el.dataset.target;
            this.editClass = el.dataset.classId || '';
            this.editContent = el.dataset.content;
            this.editModal = true;
        }
    }">
        <!-- Form Buat Pengumuman -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h3 class="text-base font-bold text-slate-900 mb-1">Buat Pengumuman Baru</h3>
            <p class="text-xs text-slate-500 mb-4">Publikasikan informasi resmi untuk guru atau siswa.</p>

            <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Pengumuman</label>
                    <input type="text" name="title" placeholder="Contoh: Jadwal Ujian Tengah Semester..." required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Sasaran Penerima</label>
                        <select name="target_role" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                            <option value="all">Semua Pengguna</option>
                            <option value="teacher">Khusus Guru</option>
                            <option value="student">Khusus Siswa</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kelas (Opsional)</label>
                        <select name="class_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Seluruh Sekolah --</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Isi Pengumuman</label>
                    <textarea name="content" rows="4" placeholder="Tuliskan detail informasi pengumuman secara lengkap..." required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-xs transition flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Terbitkan Pengumuman</span>
                </button>
            </form>
        </div>

        <!-- List Pengumuman -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-5 border-b border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Riwayat Pengumuman</h3>
                <p class="text-xs text-slate-500">Daftar pengumuman aktif yang tampil pada portal pengguna.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($announcements as $ann)
                    <div class="p-5 hover:bg-slate-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                    {{ $ann->target_role == 'all' ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : '' }}
                                    {{ $ann->target_role == 'teacher' ? 'bg-purple-50 text-purple-700 border border-purple-100' : '' }}
                                    {{ $ann->target_role == 'student' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}">
                                    {{ $ann->target_role == 'all' ? 'Semua' : ($ann->target_role == 'teacher' ? 'Guru' : 'Siswa') }}
                                </span>
                                @if($ann->schoolClass)
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                                        {{ $ann->schoolClass->name }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs text-slate-400">{{ $ann->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <h4 class="text-sm font-bold text-slate-900 mb-1.5">{{ $ann->title }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $ann->content }}</p>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-400">Oleh: <strong class="text-slate-700">{{ $ann->author->name }}</strong></span>
                            <div class="space-x-3">
                                <button type="button"
                                        data-url="{{ route('admin.announcements.update', $ann) }}"
                                        data-title="{{ $ann->title }}"
                                        data-target="{{ $ann->target_role }}"
                                        data-class-id="{{ $ann->class_id }}"
                                        data-content="{{ $ann->content }}"
                                        @click="openEdit($el)"
                                        class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                    Ubah
                                </button>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $ann) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada data pengumuman.
                    </div>
                @endforelse
            </div>

            @if($announcements->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Edit Pengumuman -->
        <div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" style="display: none;">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200" @click.away="editModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Ubah Pengumuman</h3>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form :action="editUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Pengumuman</label>
                        <input type="text" name="title" x-model="editTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Sasaran Penerima</label>
                            <select name="target_role" x-model="editTarget" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                                <option value="all">Semua Pengguna</option>
                                <option value="teacher">Khusus Guru</option>
                                <option value="student">Khusus Siswa</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kelas (Opsional)</label>
                            <select name="class_id" x-model="editClass" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                                <option value="">-- Seluruh Sekolah --</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Isi Pengumuman</label>
                        <textarea name="content" rows="4" x-model="editContent" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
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
