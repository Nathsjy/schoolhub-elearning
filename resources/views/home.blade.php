<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SchoolHub — Platform Pembelajaran Digital Sekolah</title>
    <meta name="description" content="Platform pembelajaran digital yang membantu sekolah mengelola materi, tugas, ujian, dan aktivitas pembelajaran dalam satu sistem terintegrasi.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 font-sans antialiased" x-data="{ mobileMenuOpen: false }">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-18 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-blue-500 flex items-center justify-center text-white shadow-sm shadow-indigo-500/20">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <span class="text-lg font-bold tracking-tight text-slate-900">
                    School<span class="text-indigo-600">Hub</span>
                </span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#beranda" class="hover:text-indigo-600 transition">Beranda</a>
                <a href="#tentang" class="hover:text-indigo-600 transition">Tentang</a>
                <a href="#fitur" class="hover:text-indigo-600 transition">Fitur</a>
                <a href="#manfaat" class="hover:text-indigo-600 transition">Manfaat</a>
            </nav>

            <!-- Desktop Auth Action -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @php
                        $dashRoute = auth()->user()->hasRole('admin')
                            ? route('admin.dashboard')
                            : (auth()->user()->hasRole('teacher') ? route('teacher.dashboard') : route('student.dashboard'));
                    @endphp
                    <a href="{{ $dashRoute }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition inline-flex items-center gap-2">
                        <span>Buka Dasbor</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shadow-indigo-600/20 transition inline-flex items-center gap-2">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Buka menu navigasi"
                    class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition">
                <i data-lucide="menu" class="w-5 h-5" x-show="!mobileMenuOpen"></i>
                <i data-lucide="x" class="w-5 h-5" x-show="mobileMenuOpen" style="display: none;"></i>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2 shadow-lg" style="display: none;">
            <a href="#beranda" @click="mobileMenuOpen = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600">Beranda</a>
            <a href="#tentang" @click="mobileMenuOpen = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600">Tentang</a>
            <a href="#fitur" @click="mobileMenuOpen = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600">Fitur</a>
            <a href="#manfaat" @click="mobileMenuOpen = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-600">Manfaat</a>
            <div class="pt-2 border-t border-slate-100">
                @auth
                    <a href="{{ $dashRoute }}" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 text-white text-sm font-semibold text-center block">
                        Buka Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 text-white text-sm font-semibold text-center block">
                        Masuk ke Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-white pt-14 pb-20 sm:pt-20 sm:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-200/80 text-indigo-700 text-xs font-semibold">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        <span>Portal Pembelajaran Digital Sekolah</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Belajar dan Mengajar Lebih Mudah dengan <span class="text-indigo-600">SchoolHub</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                        Platform pembelajaran digital yang membantu sekolah mengelola materi, tugas, ujian, dan aktivitas pembelajaran dalam satu sistem terintegrasi.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                        <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-md shadow-indigo-600/20 transition inline-flex items-center justify-center gap-2">
                            <span>Masuk sebagai Guru / Siswa</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="#fitur" class="px-6 py-3.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm transition inline-flex items-center justify-center gap-2">
                            <span>Lihat Fitur Utama</span>
                        </a>
                    </div>

                    <div class="pt-4 flex flex-wrap items-center gap-6 text-xs text-slate-500">
                        <div class="flex items-center gap-1.5">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                            <span>Akses Terpisah & Aman</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <i data-lucide="clock" class="w-4 h-4 text-indigo-600"></i>
                            <span>Ujian CBT dengan Timer</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <i data-lucide="smartphone" class="w-4 h-4 text-blue-600"></i>
                            <span>Nyaman di Semua Perangkat</span>
                        </div>
                    </div>
                </div>

                <!-- Visual Mockup Preview -->
                <div class="lg:col-span-6">
                    <div class="bg-slate-900 rounded-2xl p-3 sm:p-4 shadow-2xl shadow-slate-300/60 border border-slate-800">
                        <div class="flex items-center gap-1.5 pb-3 px-1">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="ml-2 text-[11px] text-slate-400 font-mono">schoolhub.local</span>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 sm:p-5 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider">Ringkasan Akademik</span>
                                    <h3 class="text-sm font-bold text-slate-900">Aktivitas Pembelajaran Terpadu</h3>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-200">Aktif</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2.5">
                                <div class="bg-white p-3 rounded-xl border border-slate-200/80">
                                    <span class="text-[11px] text-slate-500 block">Materi</span>
                                    <span class="text-base font-bold text-slate-900">Terstruktur</span>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200/80">
                                    <span class="text-[11px] text-slate-500 block">Tugas</span>
                                    <span class="text-base font-bold text-indigo-600">Terpantau</span>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200/80">
                                    <span class="text-[11px] text-slate-500 block">Ujian CBT</span>
                                    <span class="text-base font-bold text-emerald-600">Otomatis</span>
                                </div>
                            </div>

                            <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 space-y-2.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-800 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                        Matematika — Persamaan Kuadrat
                                    </span>
                                    <span class="text-slate-400">Modul PDF</span>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-800 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        Tugas Laporan Observasi
                                    </span>
                                    <span class="text-emerald-600 font-semibold">Sudah Dinilai</span>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-800 flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        Ujian Tengah Semester
                                    </span>
                                    <span class="text-amber-600 font-semibold">60 Menit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="tentang" class="py-16 sm:py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Tentang SchoolHub</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Satu Sistem Terintegrasi untuk Ekosistem Sekolah</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    SchoolHub hadir untuk menyederhanakan alur pembelajaran digital di sekolah. Mulai dari pengelolaan tahun ajaran, pembagian kelas dan mata pelajaran, distribusi materi belajar, pengumpulan tugas, hingga pelaksanaan ujian daring berbasis waktu dan rekapitulasi nilai.
                </p>
            </div>
        </div>
    </section>

    <!-- Fitur Utama Section -->
    <section id="fitur" class="py-16 sm:py-24 bg-slate-50/70 border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Fitur Utama</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Semua Kebutuhan Belajar Mengajar dalam Satu Tempat</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Materi Pembelajaran Terpusat</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Guru dapat membagikan dokumen PDF, Word, presentasi, gambar, maupun tautan video pembelajaran sesuai kelas dan mata pelajaran.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                        <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Manajemen Tugas & Batas Waktu</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Kelola pemberian tugas, pantau status pengumpulan tepat waktu atau terlambat secara otomatis, dan berikan nilai beserta masukan guru.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                        <i data-lucide="timer" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Ujian Online & Penilaian Otomatis</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Dilengkapi timer hitung mundur waktu nyata, pengacakan soal per siswa, penyimpanan jawaban otomatis, dan kalkulasi nilai instan.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                        <i data-lucide="award" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Rekap Nilai Transparan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Rekapitulasi nilai tugas dan ujian tersusun rapi per mata pelajaran dengan perhitungan rata-rata dan perlindungan privasi antar siswa.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4">
                        <i data-lucide="megaphone" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Pengumuman Sekolah & Kelas</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Sampaikan informasi akademik penting secara menyeluruh untuk sekolah atau khusus kepada siswa di kelas tertentu.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs hover:shadow-md transition">
                    <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                        <i data-lucide="shield" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1.5">Hak Akses Terpisah & Terlindungi</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pemisahan peran Administrator, Guru, dan Siswa dengan pemeriksaan otorisasi ketat di sisi server serta akses berkas privat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Manfaat untuk Guru dan Siswa -->
    <section id="manfaat" class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Dirancang untuk Sekolah</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Manfaat Nyata bagi Guru dan Siswa</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Manfaat Guru -->
                <div class="rounded-2xl border border-slate-200 p-6 sm:p-8 bg-slate-50/50 space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <span>Untuk Guru</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Mengajar Lebih Terarah & Efisien</h3>
                    <ul class="space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5"></i>
                            <span>Distribusi materi dan tugas ke kelas yang diampu dalam hitungan detik.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5"></i>
                            <span>Pemeriksaan jawaban siswa terpusat lengkap dengan kolom nilai dan masukan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5"></i>
                            <span>Koreksi ujian pilihan ganda otomatis tanpa perlu rekap manual.</span>
                        </li>
                    </ul>
                </div>

                <!-- Manfaat Siswa -->
                <div class="rounded-2xl border border-slate-200 p-6 sm:p-8 bg-slate-50/50 space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
                        <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
                        <span>Untuk Siswa</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Belajar Terjadwal & Kapan Saja</h3>
                    <ul class="space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Akses materi pembelajaran dan modul unduhan sesuai mata pelajaran kelas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Pantau daftar tugas, tenggat waktu, dan status pengumpulan secara jelas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                            <span>Ikuti ujian daring dengan antarmuka fokus dan lihat transkrip nilai pribadi.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16 bg-slate-900 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Siap Memulai Kegiatan Pembelajaran Digital?</h2>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto">
                Masuk menggunakan akun sekolah Anda untuk mengakses materi kelas, tugas, ujian online, dan rekap nilai.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-lg shadow-indigo-600/30 transition inline-flex items-center justify-center gap-2">
                    <span>Masuk ke SchoolHub</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-10 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-indigo-600 flex items-center justify-center text-white">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                </div>
                <span class="font-bold text-white text-sm">SchoolHub</span>
                <span class="text-slate-500">— Sistem Pembelajaran Digital Sekolah</span>
            </div>

            <div class="flex flex-wrap items-center gap-5">
                <a href="#beranda" class="hover:text-white transition">Beranda</a>
                <a href="#tentang" class="hover:text-white transition">Tentang</a>
                <a href="#fitur" class="hover:text-white transition">Fitur</a>
                <a href="{{ route('login') }}" class="hover:text-white transition">Login Guru & Siswa</a>
                <a href="{{ route('admin.login') }}" class="text-slate-500 hover:text-slate-300 transition">Portal Admin</a>
            </div>

            <p class="text-slate-500">&copy; {{ date('Y') }} SchoolHub. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
