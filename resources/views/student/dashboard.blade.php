<x-layouts.app>
    <x-slot:title>Dasbor Siswa</x-slot:title>
    <x-slot:header>Dasbor Belajar Siswa</x-slot:header>

    <!-- Student Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-600 rounded-3xl p-6 sm:p-8 text-white shadow-lg shadow-indigo-600/15 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/15 text-white backdrop-blur-xs mb-3">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-300"></i>
                <span>Selamat Datang Kembali</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ auth()->user()->name }}</h2>
            <p class="text-indigo-100 text-xs sm:text-sm mt-1 max-w-xl">
                Rombel: <strong class="text-white">{{ $currentClass->name ?? 'Belum Terdaftar' }}</strong> •
                NIS: <span class="font-mono text-white">{{ $student->nis }}</span> •
                Wali Kelas: <span class="text-white">{{ $currentClass?->homeroomTeacher?->user->name ?? '-' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('student.assignments.index') }}" class="px-4 py-2.5 rounded-xl bg-white text-indigo-700 font-bold text-xs shadow-sm hover:bg-indigo-50 transition flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                <span>Lihat Tugas Saya</span>
            </a>
            <a href="{{ route('student.exams.index') }}" class="px-4 py-2.5 rounded-xl bg-indigo-800/60 hover:bg-indigo-800 text-white font-bold text-xs backdrop-blur-xs transition flex items-center gap-2 border border-white/20">
                <i data-lucide="clock" class="w-4 h-4"></i>
                <span>Jadwal Ujian</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Mata Pelajaran</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="book-open" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalSubjects }}</span>
                <span class="text-xs text-slate-500 ml-1">kurikulum kelas</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tugas Belum Dikerjakan</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-rose-600">{{ $pendingAssignmentsCount }}</span>
                <span class="text-xs text-slate-500 ml-1">perlu diselesaikan</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tugas Diserahkan</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $submittedAssignmentsCount }}</span>
                <span class="text-xs text-slate-500 ml-1">telah diunggah</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ujian Aktif</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ $upcomingExams->count() }}</span>
                <span class="text-xs text-slate-500 ml-1">dapat dikerjakan</span>
            </div>
        </div>
    </div>

    <!-- Main Content Section: Active Exams & Recent Grades -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Upcoming Exams & Assignments Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Active Exams List -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Jadwal Ujian Online</h3>
                        <p class="text-xs text-slate-500">Evaluasi berbasis komputer yang sedang dibuka</p>
                    </div>
                    <a href="{{ route('student.exams.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Lihat Semua</a>
                </div>

                <div class="space-y-3">
                    @forelse($upcomingExams as $exam)
                        <div class="p-4 rounded-xl border border-slate-200 hover:border-indigo-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 mb-1">
                                    {{ $exam->subject->name }}
                                </span>
                                <h4 class="text-sm font-bold text-slate-900">{{ $exam->title }}</h4>
                                <div class="flex items-center gap-3 text-xs text-slate-500 mt-1">
                                    <span>Durasi: <strong>{{ $exam->duration_minutes }} Menit</strong></span>
                                    <span>Tutup: {{ $exam->end_time->format('d M, H:i') }} WIB</span>
                                </div>
                            </div>

                            <a href="{{ route('student.exams.show', $exam) }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition shrink-0 flex items-center justify-center gap-1.5 shadow-xs">
                                <span>Mulai Ujian</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">
                            Tidak ada ujian yang sedang dibuka saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pending Assignments List -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tugas yang Perlu Diselesaikan</h3>
                        <p class="text-xs text-slate-500">Daftar tugas kelas yang belum Anda kumpulkan</p>
                    </div>
                    <a href="{{ route('student.assignments.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Semua Tugas</a>
                </div>

                <div class="divide-y divide-slate-100">
                    @php $hasPending = false; @endphp
                    @foreach($classAssignments as $asg)
                        @if(! $mySubmissions->has($asg->id))
                            @php $hasPending = true; @endphp
                            <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-slate-900">{{ $asg->title }}</span>
                                        <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-600">{{ $asg->subject->name }}</span>
                                    </div>
                                    <span class="text-xs text-rose-500 block mt-0.5">
                                        Batas: {{ $asg->due_date->format('d M Y, H:i') }} WIB ({{ $asg->due_date->diffForHumans() }})
                                    </span>
                                </div>
                                <a href="{{ route('student.assignments.show', $asg) }}" class="px-3.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold transition shrink-0 text-center">
                                    Kerjakan &rarr;
                                </a>
                            </div>
                        @endif
                    @endforeach

                    @if(! $hasPending)
                        <div class="py-8 text-center text-xs text-slate-400">
                            Hebat! Seluruh tugas yang diberikan telah Anda kumpulkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Recent Grades & Announcements -->
        <div class="space-y-6">
            <!-- Recent Grades -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Nilai Terbaru Saya</h3>
                    <a href="{{ route('student.grades.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Transkrip</a>
                </div>

                <div class="space-y-3">
                    @forelse($recentGrades as $gr)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-900 block truncate max-w-[170px]">{{ $gr->notes ?: $gr->subject->name }}</span>
                                <span class="text-[11px] text-slate-500">{{ $gr->subject->name }} • {{ ucfirst($gr->type) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-base font-extrabold text-indigo-600">{{ $gr->score }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">Belum ada nilai yang dipublikasikan guru.</div>
                    @endforelse
                </div>
            </div>

            <!-- Announcements -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Pengumuman Sekolah & Kelas</h3>
                    <a href="{{ route('student.announcements.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Semua</a>
                </div>

                <div class="space-y-3">
                    @forelse($announcements as $ann)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 block mb-1">{{ $ann->created_at->diffForHumans() }}</span>
                            <h4 class="text-xs font-bold text-slate-900 mb-1">{{ $ann->title }}</h4>
                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ Str::limit($ann->content, 100) }}</p>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">Belum ada pengumuman.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

