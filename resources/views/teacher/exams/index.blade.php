<x-layouts.app>
    <x-slot:title>Ujian Online</x-slot:title>
    <x-slot:header>Manajemen Ujian Online</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('teacher.exams.index') }}" class="w-full sm:w-auto flex items-center gap-3">
                <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('teacher.exams.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Buat Ujian Baru</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Ujian</th>
                        <th class="px-4 py-3 font-semibold">Kelas & Mapel</th>
                        <th class="px-4 py-3 font-semibold">Jadwal Ujian</th>
                        <th class="px-4 py-3 font-semibold text-center">Durasi</th>
                        <th class="px-4 py-3 font-semibold text-center">Soal</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($exams as $ex)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('teacher.exams.show', $ex) }}" class="font-bold text-slate-900 hover:text-indigo-600">
                                    {{ $ex->title }}
                                </a>
                                <p class="text-xs text-slate-400 line-clamp-1">{{ $ex->description }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <span class="font-semibold text-slate-800">{{ $ex->schoolClass->name }}</span>
                                <div class="text-indigo-600 font-medium">{{ $ex->subject->name }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <div>{{ $ex->start_time->format('d M, H:i') }} - {{ $ex->end_time->format('d M, H:i') }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                {{ $ex->duration_minutes }} Menit
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                {{ $ex->questions_count }} Butir
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($ex->is_published)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Dipublikasikan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('teacher.exams.show', $ex) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Kelola Soal & Hasil
                                </a>
                                <form method="POST" action="{{ route('teacher.exams.destroy', $ex) }}" class="inline" onsubmit="return confirm('Hapus ujian ini?')">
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
                            <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada ujian online yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exams->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $exams->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

