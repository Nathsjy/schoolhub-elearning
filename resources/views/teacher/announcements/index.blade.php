<x-layouts.app>
    <x-slot:title>Pengumuman Kelas</x-slot:title>
    <x-slot:header>Manajemen Pengumuman Kelas</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Buat Pengumuman -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h3 class="text-base font-bold text-slate-900 mb-1">Buat Pengumuman Baru</h3>
            <p class="text-xs text-slate-500 mb-4">Publikasikan informasi penting untuk siswa kelas tertentu.</p>

            <form method="POST" action="{{ route('teacher.announcements.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Sasaran Kelas</label>
                    <select name="class_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Pengumuman</label>
                    <input type="text" name="title" placeholder="misal: Pengingat Tugas Praktikum..." required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Isi Pesan Pengumuman</label>
                    <textarea name="content" rows="4" placeholder="Tuliskan detail pengumuman kelas di sini..." required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim Pengumuman</span>
                </button>
            </form>
        </div>

        <!-- List Pengumuman Guru -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="p-5 border-b border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Riwayat Pengumuman Kelas Anda</h3>
                <p class="text-xs text-slate-500">Pengumuman yang telah Anda publikasikan kepada siswa kelas yang Anda ajar.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($announcements as $ann)
                    <div class="p-5 hover:bg-slate-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Kelas: {{ $ann->schoolClass?->name ?? 'Semua' }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $ann->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <h4 class="text-sm font-bold text-slate-900 mb-1.5">{{ $ann->title }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $ann->content }}</p>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-end text-xs">
                            <form method="POST" action="{{ route('teacher.announcements.destroy', $ann) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada pengumuman kelas yang Anda buat.
                    </div>
                @endforelse
            </div>

            @if($announcements->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>

