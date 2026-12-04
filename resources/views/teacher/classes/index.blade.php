<x-layouts.app>
    <x-slot:title>Kelas Saya</x-slot:title>
    <x-slot:header>Daftar Kelas yang Diajar</x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $c)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                            Tingkat {{ $c->grade_level }}
                        </span>
                        @if($c->homeroom_teacher_id == auth()->user()->teacher->id)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                Wali Kelas
                            </span>
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-1">{{ $c->name }}</h3>
                    <p class="text-xs text-slate-500 mb-4">Tahun Ajaran: {{ $c->academicYear->name }} ({{ $c->academicYear->semester }})</p>

                    <div class="space-y-2 pt-2 border-t border-slate-100 text-xs text-slate-600">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400">Jumlah Siswa:</span>
                            <span class="font-semibold text-slate-800">{{ $c->students_count }} Siswa</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-1">Mata Pelajaran Anda:</span>
                            @foreach($c->subjects as $sub)
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-medium mr-1 mb-1">
                                    {{ $sub->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('teacher.classes.show', $c) }}" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition flex items-center justify-center gap-1.5 shadow-xs">
                        <span>Kelola Pembelajaran Kelas</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 p-12 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                Anda belum ditugaskan mengajar di kelas manapun.
            </div>
        @endforelse
    </div>
</x-layouts.app>

