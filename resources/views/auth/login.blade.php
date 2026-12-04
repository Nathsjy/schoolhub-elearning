<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Guru & Siswa — SchoolHub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex items-center justify-center p-4 sm:p-6 bg-gradient-to-br from-slate-100 via-slate-50 to-indigo-50/40">
    <div class="w-full max-w-md my-6">
        <!-- Back to Homepage -->
        <div class="mb-5 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-indigo-600 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Beranda SchoolHub</span>
            </a>
        </div>

        <!-- Logo & Header -->
        <div class="text-center mb-7">
            <div class="inline-flex w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-blue-500 items-center justify-center text-white shadow-lg shadow-indigo-500/25 mb-3.5">
                <i data-lucide="graduation-cap" class="w-8 h-8"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Masuk ke <span class="text-indigo-600">SchoolHub</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">Portal pembelajaran untuk Guru dan Siswa</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-200/50 p-6 sm:p-8" @if(app()->environment('local')) x-data="{
            setEmail(email) {
                document.getElementById('email').value = email;
                document.getElementById('password').value = 'password';
            }
        }" @endif>
            <!-- Alerts -->
            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                               placeholder="nama@sekolah.sch.id">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </span>
                        <input type="password" id="password" name="password" required
                               class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                               placeholder="Masukkan kata sandi">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none text-slate-600">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold text-sm shadow-md shadow-indigo-600/25 transition flex items-center justify-center gap-2">
                    <span>Masuk</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Quick Demo Login Helpers (Guru & Siswa only) -->
            @if(app()->environment('local'))
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2.5 text-center">Akun Demo Cepat (Guru & Siswa)</span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" @click="setEmail('guru1@schoolhub.test')" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-indigo-50/50 hover:border-indigo-200 transition text-center">
                            <span class="block font-semibold text-indigo-600">Masuk sebagai Guru</span>
                        </button>
                        <button type="button" @click="setEmail('siswa1@schoolhub.test')" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-emerald-50/50 hover:border-emerald-200 transition text-center">
                            <span class="block font-semibold text-emerald-600">Masuk sebagai Siswa</span>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-400 text-center mt-2.5">Kata sandi bawaan demo: <span class="font-mono text-slate-600">password</span></p>
                </div>
            @endif

            <div class="mt-5 pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('admin.login') }}" class="text-xs font-medium text-slate-400 hover:text-slate-600 transition">
                    Masuk sebagai Administrator &rarr;
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            SchoolHub &copy; {{ date('Y') }}. Seluruh hak cipta dilindungi.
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
