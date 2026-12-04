<x-layouts.app>
    <x-slot:title>Dasbor Guru</x-slot:title>
    <x-slot:header>Dasbor Guru</x-slot:header>

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Kelas Diajar -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kelas Diajar</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="school" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalClasses }}</span>
                <span class="text-xs text-slate-500 ml-1">rombongan belajar</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('teacher.classes.index') }}" class="font-medium text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                    <span>Lihat ruang kelas</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Siswa Total -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Siswa</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalStudents }}</span>
                <span class="text-xs text-slate-500 ml-1">peserta didik diampu</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Tahun ajaran aktif</span>
            </div>
        </div>

        <!-- Card 3: Tugas Aktif -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tugas Berjalan</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $activeAssignments }}</span>
                <span class="text-xs text-slate-500 ml-1">belum jatuh tempo</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('teacher.assignments.index') }}" class="font-medium text-amber-600 hover:text-amber-700 flex items-center gap-1">
                    <span>Kelola tugas</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Card 4: Menunggu Dinilai -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tugas Menunggu Nilai</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $ungradedSubmissionsCount }}</span>
                <span class="text-xs text-slate-500 ml-1">pengumpulan siswa</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-medium text-rose-600">Perlu evaluasi</span>
            </div>
        </div>
    </div>

    <!-- Kelas Diampu Grid & Aktivitas Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Classes Section -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rombongan Belajar Diampu</h3>
                    <p class="text-xs text-slate-500">Kelas dan mata pelajaran penugasan Anda</p>
                </div>
                <a href="{{ route('teacher.classes.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Semua Kelas</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($myClasses as $class)
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:border-indigo-300 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    Tingkat {{ $class->grade_level }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $class->students_count }} Siswa</span>
                            </div>
                            <h4 class="text-base font-bold text-slate-900">{{ $class->name }}</h4>
                            <div class="mt-2 space-y-1">
                                @foreach($class->subjects as $sub)
                                    <div class="text-xs text-slate-600 flex items-center gap-1.5">
                                        <i data-lucide="book-marked" class="w-3.5 h-3.5 text-indigo-500"></i>
                                        <span>{{ $sub->name }} ({{ $sub->code }})</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('teacher.classes.show', $class) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                                <span>Buka Kelas</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 p-8 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                        Belum ada penugasan kelas yang tercatat untuk akun Anda.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Submissions Pending Attention -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Pengumpulan Terbaru</h3>
                <span class="text-[11px] text-slate-400 font-medium">Aktivitas Siswa</span>
            </div>

            <div class="divide-y divide-slate-100 flex-1 overflow-y-auto">
                @forelse($recentSubmissions as $sub)
                    <div class="py-3.5">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-semibold text-slate-900">{{ $sub->student->user->name }}</span>
                            <span class="text-[10px] text-slate-400">{{ $sub->submitted_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-xs text-slate-500 truncate mb-2">
                            {{ $sub->assignment->title }} ({{ $sub->assignment->schoolClass->name }})
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            @if($sub->status == 'graded')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                    Nilai: {{ $sub->score }}
                                </span>
                            @elseif($sub->status == 'late')
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700">
                                    Terlambat
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700">
                                    Menunggu Nilai
                                </span>
                            @endif

                            <a href="{{ route('teacher.assignments.show', $sub->assignment) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                Periksa &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada jawaban tugas yang baru dikumpulkan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>

