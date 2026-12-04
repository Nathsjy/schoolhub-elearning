<x-layouts.app>
    <x-slot:title>Hasil Ujian: {{ $exam->title }}</x-slot:title>
    <x-slot:header>Lembar Hasil Ujian Online</x-slot:header>

    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Scorecard Card -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 text-center shadow-xs">
            <div class="inline-flex w-20 h-20 rounded-full {{ $attempt->score >= 75 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} items-center justify-center font-extrabold text-3xl mb-3 shadow-inner">
                {{ $attempt->score }}
            </div>
            <h2 class="text-xl font-bold text-slate-900">{{ $exam->title }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ $exam->subject->name }} • {{ $exam->schoolClass->name }}</p>

            <div class="grid grid-cols-3 gap-3 max-w-md mx-auto mt-6 pt-6 border-t border-slate-100 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block mb-1">Benar</span>
                    <span class="text-base font-bold text-emerald-600">{{ $attempt->total_correct }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block mb-1">Total Soal</span>
                    <span class="text-base font-bold text-slate-800">{{ $attempt->total_questions }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block mb-1">Status</span>
                    <span class="text-xs font-bold {{ $attempt->score >= 75 ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $attempt->score >= 75 ? 'Tuntas' : 'Perlu Evaluasi' }}
                    </span>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-center gap-3">
                <a href="{{ route('student.exams.index') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                    Kembali ke Jadwal Ujian
                </a>
                <a href="{{ route('student.grades.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-xs transition">
                    Lihat Transkrip Nilai
                </a>
            </div>
        </div>

        <!-- Answers Breakdown -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Rincian Jawaban Anda</h3>

            <div class="space-y-4">
                @foreach($answers as $idx => $ans)
                    <div class="p-4 rounded-xl border {{ $ans->is_correct ? 'border-emerald-200 bg-emerald-50/20' : 'border-rose-200 bg-rose-50/20' }}">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold {{ $ans->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                                Soal No. {{ $idx + 1 }} • {{ $ans->is_correct ? 'Jawaban Benar' : 'Jawaban Salah' }}
                            </span>
                            <span class="text-xs font-mono font-bold text-slate-700">+{{ $ans->points_earned }} Poin</span>
                        </div>

                        <p class="text-xs sm:text-sm font-semibold text-slate-900 mb-2">{{ $ans->question->question_text }}</p>

                        <div class="text-xs text-slate-600">
                            Jawaban yang Anda pilih:
                            <span class="font-bold {{ $ans->is_correct ? 'text-emerald-700' : 'text-rose-700' }}">
                                ({{ $ans->selectedOption?->option_label ?? '-' }}) {{ $ans->selectedOption?->option_text ?? 'Tidak dijawab' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>

