<x-layouts.app>
    <x-slot:title>Detail Kelas {{ $schoolClass->name }}</x-slot:title>
    <x-slot:header>Manajemen Anggota & Kurikulum Kelas</x-slot:header>

    <!-- Header Kelas Overview Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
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
                <a href="{{ route('admin.classes.edit', $schoolClass) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    Ubah Kelas
                </a>
                <a href="{{ route('admin.classes.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Panel 1: Siswa Terdaftar -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Siswa Kelas</h3>
                    <p class="text-xs text-slate-500">{{ $schoolClass->students->count() }} siswa terdaftar dalam rombel ini</p>
                </div>
            </div>

            <!-- Form Tambah Siswa ke Kelas -->
            <div class="p-4 bg-slate-50 border-b border-slate-200">
                <form method="POST" action="{{ route('admin.classes.students.add', $schoolClass) }}" class="flex items-center gap-2">
                    @csrf
                    <div class="flex-1">
                        <select name="student_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Masukkan Siswa dari Sekolah --</option>
                            @foreach($availableStudents as $avail)
                                <option value="{{ $avail->id }}">
                                    {{ $avail->user->name }} (NIS: {{ $avail->nis }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition shrink-0 flex items-center gap-1.5">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambahkan</span>
                    </button>
                </form>
            </div>

            <!-- List Siswa Table -->
            <div class="overflow-y-auto max-h-96 divide-y divide-slate-100 flex-1">
                @forelse($schoolClass->students as $student)
                    <div class="p-3.5 px-5 flex items-center justify-between hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($student->user->name, 0, 2)) }}
                            </div>
                            <div>
                                <h5 class="text-xs font-semibold text-slate-900">{{ $student->user->name }}</h5>
                                <span class="text-[11px] text-slate-500 font-mono">NIS: {{ $student->nis }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.classes.students.remove', [$schoolClass, $student]) }}" onsubmit="return confirm('Keluarkan siswa ini dari kelas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-rose-500 hover:text-rose-700 p-1.5 hover:bg-rose-50 rounded-lg transition" title="Keluarkan siswa">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada siswa terdaftar di kelas ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Panel 2: Mata Pelajaran & Guru Pengampu -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Kurikulum & Guru Pengampu</h3>
                    <p class="text-xs text-slate-500">{{ $schoolClass->classSubjects->count() }} mata pelajaran aktif di kelas ini</p>
                </div>
            </div>

            <!-- Form Assign Mapel & Guru -->
            <div class="p-4 bg-slate-50 border-b border-slate-200">
                <form method="POST" action="{{ route('admin.classes.subjects.assign', $schoolClass) }}" class="space-y-2.5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <select name="subject_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($subjects as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->name }} ({{ $sub->code }})</option>
                            @endforeach
                        </select>

                        <select name="teacher_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Pilih Guru Pengampu --</option>
                            @foreach($teachers as $tch)
                                <option value="{{ $tch->id }}">{{ $tch->user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition flex items-center gap-1.5">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Tetapkan Mapel</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- List Mapel & Guru Table -->
            <div class="overflow-y-auto max-h-96 divide-y divide-slate-100 flex-1">
                @forelse($schoolClass->classSubjects as $cs)
                    <div class="p-3.5 px-5 flex items-center justify-between hover:bg-slate-50 transition">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-slate-900">{{ $cs->subject->name }}</span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ $cs->subject->code }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Guru: <span class="font-medium text-indigo-600">{{ $cs->teacher?->user->name ?? 'Belum Ditentukan' }}</span>
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.classes.subjects.remove', [$schoolClass, $cs]) }}" onsubmit="return confirm('Hapus penugasan mata pelajaran ini dari kelas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-rose-500 hover:text-rose-700 p-1.5 hover:bg-rose-50 rounded-lg transition" title="Hapus mata pelajaran">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada mata pelajaran yang ditetapkan ke kelas ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>

