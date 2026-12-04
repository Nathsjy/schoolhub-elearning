<x-layouts.app>
    <x-slot:title>Ubah Ujian Online</x-slot:title>
    <x-slot:header>Ubah Pengaturan Ujian</x-slot:header>

    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-900">Ubah Ujian: {{ $exam->title }}</h3>
            <p class="text-xs text-slate-500">Perbarui jadwal, durasi pengerjaan, dan status publikasi ujian.</p>
        </div>

        <form method="POST" action="{{ route('teacher.exams.update', $exam) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Kelas & Mata Pelajaran</label>
                <select name="class_subject_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                    @foreach($classSubjects as $cs)
                        @php $val = $cs->class_id.'-'.$cs->subject_id; @endphp
                        <option value="{{ $val }}" {{ ($exam->class_id == $cs->class_id && $exam->subject_id == $cs->subject_id) ? 'selected' : '' }}>
                            Kelas: {{ $cs->schoolClass->name }} — Mapel: {{ $cs->subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Ujian</label>
                <input type="text" name="title" value="{{ old('title', $exam->title) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Petunjuk / Deskripsi Ujian</label>
                <textarea name="description" rows="3"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('description', $exam->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Waktu Mulai Akses</label>
                    <input type="datetime-local" name="start_time" value="{{ old('start_time', $exam->start_time->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Waktu Selesai Akses</label>
                    <input type="datetime-local" name="end_time" value="{{ old('end_time', $exam->end_time->format('Y-m-d\TH:i')) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Durasi (Menit)</label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="5" max="240" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="space-y-2 pt-2">
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="randomize_questions" name="randomize_questions" value="1" {{ old('randomize_questions', $exam->randomize_questions) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                    <label for="randomize_questions" class="text-xs font-medium text-slate-700">Acak urutan soal untuk setiap siswa</label>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_published" name="is_published" value="1" {{ old('is_published', $exam->is_published) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300">
                    <label for="is_published" class="text-xs font-medium text-slate-700">Publikasikan ujian ke jadwal siswa</label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('teacher.exams.show', $exam) }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
