<x-layouts.app>
    <x-slot:title>Buat Ujian Baru</x-slot:title>
    <x-slot:header>Buat Ujian Online</x-slot:header>

    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-900">Pengaturan Ujian Online</h3>
            <p class="text-xs text-slate-500">Tentukan durasi, jadwal buka, dan opsi pengacakan butir soal.</p>
        </div>

        <form method="POST" action="{{ route('teacher.exams.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Kelas & Mata Pelajaran</label>
                <select name="class_subject_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Penugasan Mengajar --</option>
                    @foreach($classSubjects as $cs)
                        <option value="{{ $cs->class_id }}-{{ $cs->subject_id }}">
                            Kelas: {{ $cs->schoolClass->name }} — Mapel: {{ $cs->subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Ujian</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="misal: Ujian Tengah Semester (UTS)" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Petunjuk / Deskripsi Ujian</label>
                <textarea name="description" rows="3" placeholder="Tuliskan petunjuk pengerjaan ujian untuk siswa..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Waktu Mulai Akses</label>
                    <input type="datetime-local" name="start_time" value="{{ old('start_time') }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Waktu Selesai Akses</label>
                    <input type="datetime-local" name="end_time" value="{{ old('end_time') }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Durasi Pengerjaan (Menit)</label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 60) }}" min="5" max="240" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="space-y-2 pt-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="randomize_questions" name="randomize_questions" value="1" checked class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                    <label for="randomize_questions" class="text-xs font-medium text-slate-700">Acak urutan soal untuk setiap siswa</label>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_published" name="is_published" value="1" checked class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                    <label for="is_published" class="text-xs font-medium text-slate-700">Publikasikan ujian langsung ke jadwal siswa</label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('teacher.exams.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center gap-2">
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    <span>Lanjut ke Penyusunan Soal</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

