<x-layouts.app>
    <x-slot:title>Materi Belajar</x-slot:title>
    <x-slot:header>Manajemen Materi Pembelajaran</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('teacher.materials.index') }}" class="w-full sm:w-auto flex items-center gap-3">
                <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>

                <select name="subject_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Mapel</option>
                    @foreach($subjects as $s)
                        <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('teacher.materials.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Unggah Materi Baru</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Materi</th>
                        <th class="px-4 py-3 font-semibold">Kelas & Mapel</th>
                        <th class="px-4 py-3 font-semibold">Format</th>
                        <th class="px-4 py-3 font-semibold">Tgl Terbit</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($materials as $mat)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('teacher.materials.show', $mat) }}" class="font-bold text-slate-900 hover:text-indigo-600">
                                    {{ $mat->title }}
                                </a>
                                <p class="text-xs text-slate-400 line-clamp-1">{{ Str::limit($mat->description, 80) }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <span class="font-semibold text-slate-800">{{ $mat->schoolClass->name }}</span>
                                <div class="text-indigo-600 font-medium">{{ $mat->subject->name }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if($mat->file_type === 'link')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i data-lucide="video" class="w-3 h-3"></i> Tautan / Video
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 uppercase">
                                        <i data-lucide="file" class="w-3 h-3"></i> {{ $mat->file_type }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500">
                                {{ $mat->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('teacher.materials.show', $mat) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Lihat
                                </a>
                                @if($mat->file_path)
                                    <a href="{{ route('teacher.materials.download', $mat) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-800">
                                        Unduh
                                    </a>
                                @endif
                                <a href="{{ route('teacher.materials.edit', $mat) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-800">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('teacher.materials.destroy', $mat) }}" class="inline" onsubmit="return confirm('Hapus materi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 ml-1">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada materi pembelajaran yang diunggah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($materials->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $materials->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

