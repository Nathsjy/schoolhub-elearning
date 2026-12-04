<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SchoolHub' }} - E-Learning Management System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-full flex flex-col md:flex-row">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-slate-900/60 md:hidden" 
             @click="sidebarOpen = false" 
             style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-100 flex flex-col transition-transform duration-300 ease-in-out md:static md:translate-x-0 shrink-0 shadow-xl md:shadow-none">
            <!-- Sidebar Header -->
            <div class="h-18 flex items-center justify-between px-6 bg-slate-950/50 border-b border-slate-800/80">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-blue-500 flex items-center justify-center text-white shadow-md shadow-indigo-500/20">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-white flex items-center gap-1.5">
                            School<span class="text-indigo-400">Hub</span>
                        </span>
                        <span class="text-[11px] block text-slate-400 uppercase tracking-wider font-semibold">Portal Pembelajaran</span>
                    </div>
                </div>
                <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- User Brief Card in Sidebar -->
            <div class="px-5 py-4 border-b border-slate-800/60 bg-slate-800/30">
                <div class="flex items-center space-x-3">
                    @if(auth()->user()->avatar)
                        <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover ring-2 ring-indigo-500/30">
                    @else
                        <div class="w-10 h-10 rounded-full bg-indigo-500/20 text-indigo-300 font-semibold flex items-center justify-center border border-indigo-500/30">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <h4 class="text-sm font-semibold text-slate-100 truncate">{{ auth()->user()->name }}</h4>
                        <div class="flex items-center gap-2 mt-0.5">
                            @if(auth()->user()->hasRole('admin'))
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                    Administrator
                                </span>
                            @elseif(auth()->user()->hasRole('teacher'))
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                    Guru Pengampu
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    Siswa
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
                <!-- Role-Specific Menus -->
                @if(auth()->user()->hasRole('admin'))
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Utama</div>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Dasbor</span>
                            </a>
                            <a href="{{ route('admin.monitoring.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.monitoring.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="activity" class="w-4 h-4"></i>
                                <span>Pantau Pembelajaran</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Data Master</div>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                <span>Manajemen Pengguna</span>
                            </a>
                            <a href="{{ route('admin.academic-years.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.academic-years.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                <span>Tahun Ajaran</span>
                            </a>
                            <a href="{{ route('admin.teachers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.teachers.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="users" class="w-4 h-4"></i>
                                <span>Data Guru</span>
                            </a>
                            <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.students.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                                <span>Data Siswa</span>
                            </a>
                            <a href="{{ route('admin.classes.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.classes.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="school" class="w-4 h-4"></i>
                                <span>Manajemen Kelas</span>
                            </a>
                            <a href="{{ route('admin.subjects.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.subjects.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="book-marked" class="w-4 h-4"></i>
                                <span>Mata Pelajaran</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Informasi</div>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.announcements.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="megaphone" class="w-4 h-4"></i>
                                <span>Pengumuman Sekolah</span>
                            </a>
                        </nav>
                    </div>
                @elseif(auth()->user()->hasRole('teacher'))
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Utama</div>
                        <nav class="space-y-1">
                            <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Dasbor</span>
                            </a>
                            <a href="{{ route('teacher.classes.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.classes.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="school" class="w-4 h-4"></i>
                                <span>Kelas Saya</span>
                            </a>
                        </nav>
                    </div>

                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Pembelajaran</div>
                        <nav class="space-y-1">
                            <a href="{{ route('teacher.materials.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.materials.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                <span>Materi Belajar</span>
                            </a>
                            <a href="{{ route('teacher.assignments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.assignments.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                                <span>Tugas & Penilaian</span>
                            </a>
                            <a href="{{ route('teacher.exams.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.exams.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="check-square" class="w-4 h-4"></i>
                                <span>Ujian Online</span>
                            </a>
                            <a href="{{ route('teacher.grades.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.grades.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="award" class="w-4 h-4"></i>
                                <span>Rekap Nilai Siswa</span>
                            </a>
                            <a href="{{ route('teacher.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('teacher.announcements.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="megaphone" class="w-4 h-4"></i>
                                <span>Pengumuman Kelas</span>
                            </a>
                        </nav>
                    </div>
                @else
                    <div>
                        <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Belajar</div>
                        <nav class="space-y-1">
                            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Dasbor</span>
                            </a>
                            <a href="{{ route('student.subjects.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.subjects.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="book-open" class="w-4 h-4"></i>
                                <span>Mata Pelajaran</span>
                            </a>
                            <a href="{{ route('student.materials.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.materials.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="folder-down" class="w-4 h-4"></i>
                                <span>Materi Belajar</span>
                            </a>
                            <a href="{{ route('student.assignments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.assignments.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="file-check" class="w-4 h-4"></i>
                                <span>Tugas Saya</span>
                            </a>
                            <a href="{{ route('student.exams.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.exams.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="clock" class="w-4 h-4"></i>
                                <span>Ujian Online</span>
                            </a>
                            <a href="{{ route('student.grades.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.grades.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                                <span>Nilai Saya</span>
                            </a>
                            <a href="{{ route('student.announcements.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('student.announcements.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <i data-lucide="bell" class="w-4 h-4"></i>
                                <span>Pengumuman</span>
                            </a>
                        </nav>
                    </div>
                @endif

                <div>
                    <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Akun</div>
                    <nav class="space-y-1">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                            <i data-lucide="home" class="w-4 h-4"></i>
                            <span>Beranda Publik</span>
                        </a>
                        <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <i data-lucide="user-cog" class="w-4 h-4"></i>
                            <span>Profil Saya</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-rose-300 hover:bg-rose-500/10 hover:text-rose-200 transition">
                                <i data-lucide="log-out" class="w-4 h-4 text-rose-400"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-slate-800/80 bg-slate-950/40 text-center text-xs text-slate-400">
                SchoolHub v1.0 &copy; {{ date('Y') }}
            </div>
        </aside>

        <!-- Main Body Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Topbar Navigation -->
            <header class="h-18 bg-white border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" aria-label="Buka menu navigasi" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight leading-tight truncate">
                            {{ $header ?? 'Dasbor' }}
                        </h1>
                        <p class="text-xs text-slate-500 hidden sm:block">Sistem Pembelajaran Terpadu Sekolah</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Academic Year Badge -->
                    @php
                        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
                    @endphp
                    @if($activeYear)
                        <div class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/60">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                            <span>T.A. {{ $activeYear->name }} ({{ $activeYear->semester }})</span>
                        </div>
                    @endif

                    <!-- User Profile Dropdown Button -->
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-100 transition">
                        @if(auth()->user()->avatar)
                            <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover">
                        @else
                            <div class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                        <span class="text-xs font-medium text-slate-700 hidden lg:inline">{{ auth()->user()->name }}</span>
                    </a>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-4 sm:p-8 bg-slate-50/60 overflow-y-auto">
                <div class="max-w-7xl mx-auto space-y-6">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                            <div class="flex-1 text-sm font-medium">{{ session('success') }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                            <div class="flex-1 text-sm font-medium">{{ session('error') }}</div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1 shadow-xs">
                            <div class="flex items-center gap-2 font-semibold text-sm">
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                                <span>Terjadi kesalahan input:</span>
                            </div>
                            <ul class="list-disc list-inside text-xs space-y-0.5 pl-2 text-rose-700">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

