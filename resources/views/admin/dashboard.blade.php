<x-layouts.app>
    <x-slot:title>Dasbor Administrator</x-slot:title>
    <x-slot:header>Dasbor Administrator</x-slot:header>

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Siswa -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Siswa</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalStudents) }}</span>
                <span class="text-xs text-slate-500 ml-1">terdaftar aktif</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('admin.students.index') }}" class="font-medium text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                    <span>Kelola siswa</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Guru -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Guru</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalTeachers) }}</span>
                <span class="text-xs text-slate-500 ml-1">tenaga pengajar</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('admin.teachers.index') }}" class="font-medium text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                    <span>Kelola guru</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Card 3: Kelas -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Rombel Kelas</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="school" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalClasses) }}</span>
                <span class="text-xs text-slate-500 ml-1">ruang kelas</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('admin.classes.index') }}" class="font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1">
                    <span>Lihat detail kelas</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>

        <!-- Card 4: Mapel -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Mata Pelajaran</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="book-marked" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalSubjects) }}</span>
                <span class="text-xs text-slate-500 ml-1">mata pelajaran</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('admin.subjects.index') }}" class="font-medium text-amber-600 hover:text-amber-700 flex items-center gap-1">
                    <span>Daftar kurikulum</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Charts & Distribution Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart Column -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Distribusi Jumlah Siswa per Kelas</h3>
                    <p class="text-xs text-slate-500">Kapasitas rombel tahun ajaran aktif</p>
                </div>
                <div class="px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-medium text-slate-600">
                    {{ count($classLabels) }} Kelas Terdata
                </div>
            </div>
            <div class="h-64 sm:h-72">
                <canvas id="studentDistChart"></canvas>
            </div>
        </div>

        <!-- Active Year & Shortcuts Column -->
        <div class="space-y-6">
            <div class="bg-gradient-to-br from-indigo-900 to-slate-900 text-white rounded-2xl p-6 shadow-md shadow-indigo-950/20">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-300">Tahun Ajaran Aktif</span>
                    <i data-lucide="sparkles" class="w-5 h-5 text-indigo-300"></i>
                </div>
                <div class="mt-3">
                    <h2 class="text-2xl font-bold tracking-tight text-white">{{ $activeAcademicYear->name ?? 'Belum Diatur' }}</h2>
                    <p class="text-xs text-indigo-200 mt-0.5">Semester {{ $activeAcademicYear->semester ?? '-' }}</p>
                </div>
                <div class="mt-5 pt-4 border-t border-indigo-800/80 flex items-center justify-between text-xs">
                    <span class="text-indigo-200">Status Akademik</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        Aktif Berjalan
                    </span>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Tindakan Cepat</h4>
                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('admin.students.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-indigo-50/60 border border-slate-200/80 text-left transition group">
                        <i data-lucide="user-plus" class="w-4 h-4 text-slate-600 group-hover:text-indigo-600 mb-1.5"></i>
                        <span class="block text-xs font-semibold text-slate-800 group-hover:text-indigo-900">Tambah Siswa</span>
                    </a>
                    <a href="{{ route('admin.teachers.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-indigo-50/60 border border-slate-200/80 text-left transition group">
                        <i data-lucide="user-check" class="w-4 h-4 text-slate-600 group-hover:text-indigo-600 mb-1.5"></i>
                        <span class="block text-xs font-semibold text-slate-800 group-hover:text-indigo-900">Tambah Guru</span>
                    </a>
                    <a href="{{ route('admin.classes.create') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-indigo-50/60 border border-slate-200/80 text-left transition group">
                        <i data-lucide="folder-plus" class="w-4 h-4 text-slate-600 group-hover:text-indigo-600 mb-1.5"></i>
                        <span class="block text-xs font-semibold text-slate-800 group-hover:text-indigo-900">Tambah Kelas</span>
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-indigo-50/60 border border-slate-200/80 text-left transition group">
                        <i data-lucide="megaphone" class="w-4 h-4 text-slate-600 group-hover:text-indigo-600 mb-1.5"></i>
                        <span class="block text-xs font-semibold text-slate-800 group-hover:text-indigo-900">Buat Pengumuman</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Announcements & Users Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Announcements -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Pengumuman Sekolah Terbaru</h3>
                <a href="{{ route('admin.announcements.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentAnnouncements as $announcement)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex items-center justify-between mb-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Sasaran: {{ $announcement->target_role === 'all' ? 'Semua' : ($announcement->target_role === 'teacher' ? 'Guru' : 'Siswa') }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $announcement->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="text-sm font-semibold text-slate-900">{{ $announcement->title }}</h4>
                        <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ Str::limit($announcement->content, 120) }}</p>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">Belum ada pengumuman yang dipublikasikan.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-slate-900">Pengguna Baru Terdaftar</h3>
                <span class="text-xs text-slate-400">Terakhir bergabung</span>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($recentUsers as $user)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <h5 class="text-xs font-semibold text-slate-900">{{ $user->name }}</h5>
                                <span class="text-[11px] text-slate-500">{{ $user->email }}</span>
                            </div>
                        </div>
                        <div>
                            @if($user->hasRole('admin'))
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-100">Admin</span>
                            @elseif($user->hasRole('teacher'))
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">Guru</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Siswa</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('studentDistChart');
            if (ctx && window.Chart) {
                new window.Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($classLabels),
                        datasets: [{
                            label: 'Jumlah Siswa',
                            data: @json($classStudentCounts),
                            backgroundColor: 'rgba(79, 70, 229, 0.85)',
                            borderColor: 'rgb(79, 70, 229)',
                            borderWidth: 1,
                            borderRadius: 8,
                            maxBarThickness: 45
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-layouts.app>

