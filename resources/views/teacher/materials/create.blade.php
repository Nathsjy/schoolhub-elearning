<x-layouts.app>
    <x-slot:title>Unggah Materi Baru</x-slot:title>
    <x-slot:header>Unggah Materi Pembelajaran</x-slot:header>

    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs" x-data="{ type: 'file' }">
        <div class="mb-6">
            <h3 class="text-base font-bold text-slate-900">Formulir Materi Ajar</h3>
            <p class="text-xs text-slate-500">Materi yang diunggah akan dapat diakses oleh siswa di kelas yang bersangkutan.</p>
        </div>

        <form method="POST" action="{{ route('teacher.materials.store') }}" enctype="multipart/form-data" class="space-y-4">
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
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Judul Materi Pembelajaran</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="misal: Bab 1: Pengenalan Dasar..." required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi / Petunjuk Belajar</label>
                <textarea name="description" rows="3" placeholder="Jelaskan ringkasan materi atau instruksi bagi siswa..."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
            </div>

            <!-- Tipe Materi Selection -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Tipe Materi</label>
                <div class="grid grid-cols-2 gap-3">
                    <label :class="type === 'file' ? 'border-indigo-600 bg-indigo-50/50 text-indigo-900' : 'border-slate-200 text-slate-700'"
                           class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition">
                        <input type="radio" name="material_type" value="file" x-model="type" class="text-indigo-600">
                        <div>
                            <span class="block text-xs font-bold">Unggah Berkas File</span>
                            <span class="block text-[11px] text-slate-500">PDF, Word, PPTX, Gambar (Maks 20MB)</span>
                        </div>
                    </label>

                    <label :class="type === 'link' ? 'border-indigo-600 bg-indigo-50/50 text-indigo-900' : 'border-slate-200 text-slate-700'"
                           class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition">
                        <input type="radio" name="material_type" value="link" x-model="type" class="text-indigo-600">
                        <div>
                            <span class="block text-xs font-bold">Tautan / Video Daring</span>
                            <span class="block text-[11px] text-slate-500">Link YouTube atau website eksternal</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- File Upload Input -->
            <div x-show="type === 'file'">
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pilih Berkas File</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <!-- Link Input -->
            <div x-show="type === 'link'" style="display: none;">
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Tautan URL Eksternal / Video</label>
                <input type="url" name="external_link" placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('teacher.materials.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    <span>Publikasikan Materi</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

