<x-layouts.app>
    <x-slot:title>{{ $subject->name }}</x-slot:title>
    <x-slot:header>{{ $subject->name }} - {{ $currentClass->name }}</x-slot:header>

    <!-- Header Mapel Overview Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-mono font-bold bg-indigo-50 text-indigo-700 mb-2">
                    {{ $subject->code }}
                </span>
                <h2 class="text-xl font-bold text-slate-900">{{ $subject->name }}</h2>
                <p class="text-xs text-slate-500 mt-1 max-w-xl">{{ $subject->description }}</p>
            </div>

            <a href="{{ route('student.subjects.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition self-start sm:self-center">
                Kembali ke Mapel
            </a>
        </div>
    </div>

    <!-- Tabs: Materi, Tugas, Ujian -->
    <div class="space-y-6" x-data="{ tab: 'materials' }">
        <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
            <button @click="tab = 'materials'" :class="tab === 'materials' ? 'text-indigo-600 border-indigo-600 font-bold' : 'text-slate-500 border-transparent'"
                    class="px-4 py-2 border-b-2 text-sm transition flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Materi Belajar ({{ $materials->count() }})</span>
            </button>
            <button @click="tab = 'assignments'" :class="tab === 'assignments' ? 'text-indigo-600 border-indigo-600 font-bold' : 'text-slate-500 border-transparent'"
                    class="px-4 py-2 border-b-2 text-sm transition flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                <span>Tugas ({{ $assignments->count() }})</span>
            </button>
            <button @click="tab = 'exams'" :class="tab === 'exams' ? 'text-indigo-600 border-indigo-600 font-bold' : 'text-slate-500 border-transparent'"
                    class="px-4 py-2 border-b-2 text-sm transition flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4"></i>
                <span>Ujian ({{ $exams->count() }})</span>
            </button>
        </div>

        <!-- 1. Materi List -->
        <div x-show="tab === 'materials'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($materials as $mat)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $mat->file_type === 'link' ? 'bg-rose-50 text-rose-700' : 'bg-indigo-50 text-indigo-700' }}">
                                {{ $mat->file_type === 'link' ? 'Video / Tautan' : $mat->file_type }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $mat->created_at->format('d M Y') }}</span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900 mb-1">{{ $mat->title }}</h4>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed mb-4">{{ $mat->description }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        @if($mat->external_link)
                            <a href="{{ $mat->external_link }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                <span>Tonton / Buka Link</span>
                            </a>
                        @elseif($mat->file_path)
                            <a href="{{ route('student.materials.download', $mat) }}" class="text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Unduh Berkas Materi</span>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 p-8 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                    Belum ada materi pembelajaran untuk mata pelajaran ini.
                </div>
            @endforelse
        </div>

        <!-- 2. Assignments List -->
        <div x-show="tab === 'assignments'" class="space-y-3" style="display: none;">
            @forelse($assignments as $asg)
                @php $sub = $asg->submissions->first(); @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-sm font-bold text-slate-900">{{ $asg->title }}</h4>
                            @if(! $sub)
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600">Belum Dikerjakan</span>
                            @elseif($sub->status === 'graded')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700">Nilai: {{ $sub->score }} / {{ $asg->max_score }}</span>
                            @elseif($sub->status === 'late')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700">Dikumpulkan Terlambat</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700">Sudah Dikumpulkan</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">Tenggat Waktu: {{ $asg->due_date->format('d M Y, H:i') }} WIB</p>
                    </div>

                    <a href="{{ route('student.assignments.show', $asg) }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition shrink-0 text-center shadow-xs">
                        {{ $sub ? 'Lihat Pengumpulan' : 'Kumpulkan Tugas' }} &rarr;
                    </a>
                </div>
            @empty
                <div class="p-8 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                    Belum ada tugas untuk mata pelajaran ini.
                </div>
            @endforelse
        </div>

        <!-- 3. Exams List -->
        <div x-show="tab === 'exams'" class="space-y-3" style="display: none;">
            @forelse($exams as $ex)
                @php $attempt = $ex->attempts->first(); @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-sm font-bold text-slate-900">{{ $ex->title }}</h4>
                            @if($attempt && $attempt->status !== 'in_progress')
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700">Selesai • Skor: {{ $attempt->score }}</span>
                            @elseif($attempt && $attempt->status === 'in_progress')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700">Sedang Berjalan</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">
                            Jadwal: {{ $ex->start_time->format('d M, H:i') }} - {{ $ex->end_time->format('d M, H:i') }} WIB • Durasi: {{ $ex->duration_minutes }} Menit
                        </p>
                    </div>

                    <a href="{{ route('student.exams.show', $ex) }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition shrink-0 text-center shadow-xs">
                        {{ $attempt && $attempt->status !== 'in_progress' ? 'Lihat Hasil' : 'Ikuti Ujian' }} &rarr;
                    </a>
                </div>
            @empty
                <div class="p-8 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                    Belum ada ujian untuk mata pelajaran ini.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.app>

