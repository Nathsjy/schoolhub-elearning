<x-layouts.app>
    <x-slot:title>{{ $assignment->title }}</x-slot:title>
    <x-slot:header>Pengumpulan Tugas</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Assignment Instructions -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <div class="flex items-center gap-2 mb-2">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                    {{ $assignment->subject->name }}
                </span>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    Nilai Maks: {{ $assignment->max_score }}
                </span>
            </div>

            <h2 class="text-xl font-bold text-slate-900 mb-2">{{ $assignment->title }}</h2>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 pb-5 mb-5 border-b border-slate-100">
                <span>Guru: <strong class="text-slate-700">{{ $assignment->teacher->user->name }}</strong></span>
                <span>Tenggat Waktu: <strong class="text-slate-700">{{ $assignment->due_date->format('d M Y, H:i') }} WIB</strong></span>
            </div>

            <div class="prose max-w-none text-sm text-slate-700 leading-relaxed whitespace-pre-line mb-6">
                {{ $assignment->description }}
            </div>

            @if($assignment->file_attachment)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i data-lucide="paperclip" class="w-5 h-5 text-indigo-600"></i>
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Lampiran Petunjuk Soal</span>
                            <span class="text-[11px] text-slate-400">Unduh lembar panduan dari guru</span>
                        </div>
                    </div>
                    <a href="{{ route('student.assignments.attachment', $assignment) }}" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition">
                        Unduh Lampiran
                    </a>
                </div>
            @endif

            <!-- Feedback & Grade from Teacher if Graded -->
            @if($submission && $submission->status === 'graded')
                <div class="mt-6 p-5 rounded-2xl bg-emerald-50 border border-emerald-200">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <i data-lucide="award" class="w-5 h-5 text-emerald-600"></i>
                            <h4 class="text-sm font-bold text-emerald-900">Hasil Evaluasi Guru</h4>
                        </div>
                        <span class="text-xl font-extrabold text-emerald-700">{{ $submission->score }} / {{ $assignment->max_score }}</span>
                    </div>
                    <p class="text-xs text-emerald-800 mt-2 whitespace-pre-line">
                        {{ $submission->feedback ?: 'Tidak ada catatan evaluasi khusus dari guru.' }}
                    </p>
                    <span class="text-[10px] text-emerald-600 mt-3 block">Dinilai pada {{ $submission->graded_at?->format('d M Y, H:i') }} WIB</span>
                </div>
            @endif
        </div>

        <!-- Submission Upload Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h3 class="text-base font-bold text-slate-900 mb-1">Status Pengumpulan</h3>
            <div class="mb-4">
                @if(! $submission)
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                        Belum Mengumpulkan
                    </span>
                @elseif($submission->status === 'graded')
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Sudah Dinilai
                    </span>
                @elseif($submission->status === 'late')
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        Dikumpulkan Terlambat
                    </span>
                @else
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        Sudah Dikumpulkan Tepat Waktu
                    </span>
                @endif
            </div>

            @if($submission)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs space-y-2 mb-4">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Waktu Kirim:</span>
                        <span class="font-medium text-slate-700">{{ $submission->submitted_at->format('d M Y, H:i') }}</span>
                    </div>
                    @if($submission->file_path)
                        <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                            <span class="text-slate-400">File Unggahan:</span>
                            <a href="{{ route('student.submissions.download', $submission) }}" class="font-bold text-indigo-600 hover:underline">
                                Unduh Berkas &rarr;
                            </a>
                        </div>
                    @endif
                    @if($submission->notes)
                        <div class="pt-2 border-t border-slate-200">
                            <span class="text-slate-400 block mb-0.5">Catatan Jawaban:</span>
                            <p class="text-slate-700 italic">{{ $submission->notes }}</p>
                        </div>
                    @endif
                </div>
            @endif

            @if(! $submission || $submission->status !== 'graded')
                <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Unggah Berkas Jawaban</label>
                        <input type="file" name="file" accept=".pdf,.doc,.docx,.zip,.jpg,.png"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <span class="text-[11px] text-slate-400 mt-1 block">Format didukung: PDF, Word, ZIP, Gambar (Maks 10MB)</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Catatan / Jawaban Teks</label>
                        <textarea name="notes" rows="3" placeholder="Tuliskan jawaban langsung atau keterangan pengumpulan di sini..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">{{ old('notes', $submission?->notes) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>{{ $submission ? 'Perbarui Pengumpulan' : 'Kirim Jawaban Tugas' }}</span>
                    </button>
                </form>
            @else
                <p class="text-xs text-slate-400 text-center py-2">Tugas ini telah dievaluasi dan dinilai oleh guru pengampu.</p>
            @endif
        </div>
    </div>
</x-layouts.app>

