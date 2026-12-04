<x-layouts.app>
    <x-slot:title>Materi Belajar</x-slot:title>
    <x-slot:header>Materi Pembelajaran Saya</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Arsip Materi Pembelajaran</h3>
                <p class="text-xs text-slate-500">Materi dan modul yang dibagikan oleh guru untuk kelas {{ $currentClass->name ?? '' }}</p>
            </div>

            @if($currentClass)
                <form method="GET" action="{{ route('student.materials.index') }}" class="w-full sm:w-auto">
                    <select name="subject_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Materi</th>
                        <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                        <th class="px-4 py-3 font-semibold">Guru Pengampu</th>
                        <th class="px-4 py-3 font-semibold">Tipe</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($materials as $mat)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <span class="font-bold text-slate-900 block">{{ $mat->title }}</span>
                                <p class="text-xs text-slate-400 line-clamp-1">{{ Str::limit($mat->description, 80) }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-indigo-700">
                                {{ $mat->subject->name }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                {{ $mat->teacher->user->name }}
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if($mat->file_type === 'link')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700">
                                        <i data-lucide="video" class="w-3 h-3"></i> Tautan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-indigo-50 text-indigo-700 uppercase">
                                        <i data-lucide="file" class="w-3 h-3"></i> {{ $mat->file_type }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500">
                                {{ $mat->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($mat->external_link)
                                    <a href="{{ $mat->external_link }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                        Buka Tautan &rarr;
                                    </a>
                                @elseif($mat->file_path)
                                    <a href="{{ route('student.materials.download', $mat) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                        Unduh File &rarr;
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada materi pembelajaran yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($materials->isNotEmpty() && $materials->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $materials->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

