<x-layouts.app>
    <x-slot:title>Konfirmasi Ujian: {{ $exam->title }}</x-slot:title>
    <x-slot:header>Petunjuk Pelaksanaan Ujian</x-slot:header>

    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="text-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3 shadow-inner">
                <i data-lucide="clock" class="w-8 h-8"></i>
            </div>
            <span class="inline-flex px-2.5 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700 mb-2">
                {{ $exam->subject->name }}
            </span>
            <h2 class="text-2xl font-bold text-slate-900">{{ $exam->title }}</h2>
            <p class="text-xs text-slate-500 mt-1">Guru Pengampu: {{ $exam->teacher->user->name }}</p>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3 text-xs mb-6">
            <div class="flex justify-between py-1 border-b border-slate-200/60">
                <span class="text-slate-500">Durasi Pengerjaan:</span>
                <span class="font-bold text-slate-800">{{ $exam->duration_minutes }} Menit</span>
            </div>
            <div class="flex justify-between py-1 border-b border-slate-200/60">
                <span class="text-slate-500">Jumlah Soal Pilihan Ganda:</span>
                <span class="font-bold text-slate-800">{{ $exam->questions_count }} Butir</span>
            </div>
            <div class="flex justify-between py-1 border-b border-slate-200/60">
                <span class="text-slate-500">Batas Waktu Akses Selesai:</span>
                <span class="font-semibold text-rose-600">{{ $exam->end_time->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-slate-500">Metode Penilaian:</span>
                <span class="font-semibold text-slate-800">Otomatis Terkalkulasi (CBT)</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1.5 mb-6">
            <div class="font-bold flex items-center gap-1.5">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                <span>Ketentuan Penting:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-amber-800 pl-1">
                <li>Waktu ujian akan langsung berjalan mundur begitu Anda menekan tombol mulai di bawah.</li>
                <li>Jawaban tersimpan otomatis saat Anda memilih opsi pilihan ganda.</li>
                <li>Ujian akan otomatis dikumpulkan dan dinilai saat waktu hitung mundur habis.</li>
                <li>Pastikan koneksi internet stabil selama pengerjaan berlangsung.</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('student.exams.start', $exam) }}">
            @csrf
            <div class="flex items-center justify-between gap-3 pt-2">
                <a href="{{ route('student.exams.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                    Kembali
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md shadow-indigo-600/25 transition flex items-center gap-2">
                    <span>{{ $attempt ? 'Lanjutkan Pengerjaan Ujian' : 'Mulai Kerjakan Ujian Sekarang' }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

