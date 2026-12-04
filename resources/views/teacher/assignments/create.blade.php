<x-layouts.app>
    <x-slot:title>Buat Tugas Baru</x-slot:title>
    <x-slot:header>Buat Tugas Siswa</x-slot:header>

    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-900">Formulir Penugasan Siswa</h3>
            <p class="text-xs text-slate-500">Tentukan rincian soal tugas, batas pengumpulan, dan bobot nilai maksimal.</p>
        </div>

        <form method="POST" action="{{ route('teacher.assignments.store') }}" enctype="multipart/form-data" class="space-y-4">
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
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Tugas</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="misal: Latihan Pemecahan Masalah Aljabar" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Instruksi & Deskripsi Tugas</label>
                <textarea name="description" rows="4" placeholder="Jelaskan pertanyaan, tata cara pengerjaan, format jawaban..." required
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Batas Waktu Pengumpulan (Deadline)</label>
                    <input type="datetime-local" name="due_date" value="{{ old('due_date') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nilai Maksimal</label>
                    <input type="number" name="max_score" value="{{ old('max_score', 100) }}" min="1" max="100" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Lampiran Berkas Soal / Petunjuk (Opsional)</label>
                <input type="file" name="attachment" accept=".pdf,.doc,.docx,.zip,.jpg,.png"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('teacher.assignments.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Publikasikan Tugas</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

