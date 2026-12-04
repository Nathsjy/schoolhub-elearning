<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator — SchoolHub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex items-center justify-center p-4 sm:p-6 bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-slate-100">
    <div class="w-full max-w-md my-6">
        <!-- Back to Homepage -->
        <div class="mb-5 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400 hover:text-white transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- Admin Portal Brand Header -->
        <div class="text-center mb-7">
            <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-tr from-rose-600 to-indigo-600 items-center justify-center text-white shadow-lg shadow-rose-900/30 mb-3.5 ring-1 ring-white/15">
                <i data-lucide="shield-check" class="w-7 h-7"></i>
            </div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300 text-[11px] font-semibold uppercase tracking-wider mb-2">
                <span>Akses Terbatas</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">
                Portal Administrator <span class="text-indigo-400">SchoolHub</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">Masuk khusus pengelola sistem dan data akademik sekolah</p>
        </div>

        <!-- Admin Login Card -->
        <div class="bg-slate-900/90 backdrop-blur-md rounded-2xl border border-slate-800 shadow-2xl p-6 sm:p-8" @if(app()->environment('local')) x-data="{
            fillAdmin() {
                document.getElementById('admin_email').value = 'admin@schoolhub.test';
                document.getElementById('admin_password').value = 'password';
            }
        }" @endif>
            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="admin_email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Email Administrator</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" id="admin_email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950/70 text-white text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition"
                               placeholder="admin@sekolah.sch.id">
                    </div>
                </div>

                <div>
                    <label for="admin_password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </span>
                        <input type="password" id="admin_password" name="password" required
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950/70 text-white text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition"
                               placeholder="Masukkan kata sandi Administrator">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none text-slate-400">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-950 text-rose-600 border-slate-700 focus:ring-rose-500">
                        <span>Pertahankan sesi masuk</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-500 active:bg-rose-700 text-white font-semibold text-sm shadow-lg shadow-rose-600/20 transition flex items-center justify-center gap-2">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                    <span>Masuk ke Dasbor Admin</span>
                </button>
            </form>

            @if(app()->environment('local'))
                <div class="mt-6 pt-5 border-t border-slate-800 text-center">
                    <button type="button" @click="fillAdmin()" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-800/50 hover:bg-slate-800 text-xs font-semibold text-slate-300 transition">
                        Isi Akun Demo Administrator (Lokal)
                    </button>
                </div>
            @endif

            <div class="mt-5 pt-4 border-t border-slate-800 text-center">
                <a href="{{ route('login') }}" class="text-xs font-medium text-slate-400 hover:text-indigo-400 transition">
                    Bukan Administrator? Masuk melalui Portal Guru & Siswa &rarr;
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            SchoolHub Admin Control &copy; {{ date('Y') }}
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
</body>
</html>
