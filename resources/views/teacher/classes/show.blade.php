<x-layouts.app>
    <x-slot:title>Kelas {{ $schoolClass->name }}</x-slot:title>
    <x-slot:header>Detail Pembelajaran Kelas: {{ $schoolClass->name }}</x-slot:header>

    <!-- Header Summary Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xl">
                    {{ $schoolClass->grade_level }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $schoolClass->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Tahun Ajaran: <span class="font-medium text-slate-700">{{ $schoolClass->academicYear->name }} ({{ $schoolClass->academicYear->semester }})</span> •
                        Wali Kelas: <span class="font-semibold text-indigo-600">{{ $schoolClass->homeroomTeacher?->user->name ?? 'Belum Ditentukan' }}</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('teacher.materials.create') }}" class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Unggah Materi</span>
                </a>
                <a href="{{ route('teacher.assignments.create') }}" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Buat Tugas</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ tab: 'students' }">
        <!-- Sidebar Navigation Tabs -->
        <div class="bg-white rounded-2xl border border-slate-200 p-3 shadow-xs h-fit space-y-1">
            <button @click="tab = 'students'" :class="tab === 'students' ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-50'"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition">
                <span class="flex items-center gap-2">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    <span>Daftar Siswa</span>
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-full" :class="tab === 'students' ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $schoolClass->students->count() }}
                </span>
            </button>

            <button @click="tab = 'materials'" :class="tab === 'materials' ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-50'"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition">
                <span class="flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>Materi Kelas</span>
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-full" :class="tab === 'materials' ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $schoolClass->materials->count() }}
                </span>
            </button>

            <button @click="tab = 'assignments'" :class="tab === 'assignments' ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-50'"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition">
                <span class="flex items-center gap-2">
                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    <span>Tugas & Penilaian</span>
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-full" :class="tab === 'assignments' ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $schoolClass->assignments->count() }}
                </span>
            </button>

            <button @click="tab = 'exams'" :class="tab === 'exams' ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-50'"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition">
                <span class="flex items-center gap-2">
                    <i data-lucide="check-square" class="w-4 h-4"></i>
                    <span>Ujian Online</span>
                </span>
                <span class="text-[11px] px-2 py-0.5 rounded-full" :class="tab === 'exams' ? 'bg-indigo-700 text-white' : 'bg-slate-100 text-slate-600'">
                    {{ $schoolClass->exams->count() }}
                </span>
            </button>
        </div>

        <!-- Tab Contents Column -->
        <div class="lg:col-span-2">
            <!-- 1. Students Tab -->
            <div x-show="tab === 'students'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="p-5 border-b border-slate-200">
                    <h3 class="text-base font-bold text-slate-900">Peserta Didik ({{ $schoolClass->students->count() }})</h3>
                    <p class="text-xs text-slate-500">Anggota siswa terdaftar pada rombel {{ $schoolClass->name }}</p>
                </div>
                <div class="divide-y divide-slate-100 max-h-[500px] overflow-y-auto">
                    @forelse($schoolClass->students as $student)
                        <div class="p-4 px-5 flex items-center justify-between hover:bg-slate-50 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($student->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-semibold text-slate-900">{{ $student->user->name }}</h4>
                                    <span class="text-[11px] text-slate-500 font-mono">NIS: {{ $student->nis }} • {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </div>
                            </div>
                            <span class="text-xs text-slate-400">{{ $student->phone_number ?? '-' }}</span>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada siswa di kelas ini.</div>
                    @endforelse
                </div>
            </div>

            <!-- 2. Materials Tab -->
            <div x-show="tab === 'materials'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" style="display: none;">
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Materi Pembelajaran</h3>
                        <p class="text-xs text-slate-500">Modul dan referensi yang Anda unggah untuk kelas ini.</p>
                    </div>
                    <a href="{{ route('teacher.materials.create') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        + Tambah Materi
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($schoolClass->materials as $mat)
                        <div class="p-4 px-5 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 mb-1">
                                    {{ $mat->subject->name }}
                                </span>
                                <h4 class="text-sm font-semibold text-slate-900">{{ $mat->title }}</h4>
                                <span class="text-xs text-slate-400">Tipe: {{ strtoupper($mat->file_type ?? 'link') }} • Dipublikasikan: {{ $mat->created_at->format('d M Y') }}</span>
                            </div>
                            <a href="{{ route('teacher.materials.show', $mat) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                Buka Materi &rarr;
                            </a>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada materi pembelajaran di kelas ini.</div>
                    @endforelse
                </div>
            </div>

            <!-- 3. Assignments Tab -->
            <div x-show="tab === 'assignments'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" style="display: none;">
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tugas & Evaluasi</h3>
                        <p class="text-xs text-slate-500">Daftar tugas yang telah diberikan ke kelas ini.</p>
                    </div>
                    <a href="{{ route('teacher.assignments.create') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        + Buat Tugas
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($schoolClass->assignments as $asg)
                        <div class="p-4 px-5 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 mb-1">
                                    {{ $asg->subject->name }}
                                </span>
                                <h4 class="text-sm font-semibold text-slate-900">{{ $asg->title }}</h4>
                                <span class="text-xs text-slate-400">
                                    Batas: {{ $asg->due_date->format('d M Y, H:i') }} • Dikumpulkan: {{ $asg->submissions_count }} siswa
                                </span>
                            </div>
                            <a href="{{ route('teacher.assignments.show', $asg) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                Periksa Jawaban &rarr;
                            </a>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada tugas untuk kelas ini.</div>
                    @endforelse
                </div>
            </div>

            <!-- 4. Exams Tab -->
            <div x-show="tab === 'exams'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" style="display: none;">
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Ujian Online</h3>
                        <p class="text-xs text-slate-500">Evaluasi berbasis ujian pilihan ganda.</p>
                    </div>
                    <a href="{{ route('teacher.exams.create') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        + Buat Ujian
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($schoolClass->exams as $ex)
                        <div class="p-4 px-5 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 mb-1">
                                    {{ $ex->subject->name }}
                                </span>
                                <h4 class="text-sm font-semibold text-slate-900">{{ $ex->title }}</h4>
                                <span class="text-xs text-slate-400">
                                    Durasi: {{ $ex->duration_minutes }} menit • Status: {{ $ex->is_published ? 'Publik' : 'Draft' }}
                                </span>
                            </div>
                            <a href="{{ route('teacher.exams.show', $ex) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                Kelola Soal &rarr;
                            </a>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada ujian untuk kelas ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

