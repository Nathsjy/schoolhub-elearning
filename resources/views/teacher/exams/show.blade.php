<x-layouts.app>
    <x-slot:title>{{ $exam->title }}</x-slot:title>
    <x-slot:header>Kelola Soal & Hasil Ujian Online</x-slot:header>

    <!-- Exam Overview Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        {{ $exam->schoolClass->name }}
                    </span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ $exam->subject->name }}
                    </span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $exam->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                        {{ $exam->is_published ? 'Dipublikasikan' : 'Draft' }}
                    </span>
                </div>
                <h2 class="text-xl font-bold text-slate-900">{{ $exam->title }}</h2>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-2">
                    <span>Jadwal: <strong class="text-slate-800">{{ $exam->start_time->format('d M Y, H:i') }} - {{ $exam->end_time->format('d M Y, H:i') }} WIB</strong></span>
                    <span>Durasi: <strong class="text-slate-800">{{ $exam->duration_minutes }} Menit</strong></span>
                    <span>Acak Soal: <strong class="text-slate-800">{{ $exam->randomize_questions ? 'Ya' : 'Tidak' }}</strong></span>
                    <span>Total Soal: <strong class="text-indigo-600">{{ $exam->questions->count() }} Butir</strong></span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('teacher.exams.edit', $exam) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    Ubah Pengaturan
                </a>
                <form method="POST" action="{{ route('teacher.exams.publish', $exam) }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl {{ $exam->is_published ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }} text-xs font-semibold transition shadow-xs">
                        {{ $exam->is_published ? 'Sembunyikan (Draf)' : 'Publikasikan Sekarang' }}
                    </button>
                </form>
                <a href="{{ route('teacher.exams.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                    Kembali
                </a>
            </div>
        </div>

        @if($exam->description)
            <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-600">
                {{ $exam->description }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ currentTab: 'questions' }">
        <!-- Main Content (Questions / Results) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tab Header -->
            <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
                <button @click="currentTab = 'questions'" :class="currentTab === 'questions' ? 'text-indigo-600 border-indigo-600 font-bold' : 'text-slate-500 border-transparent'"
                        class="px-4 py-2 border-b-2 text-sm transition flex items-center gap-2">
                    <i data-lucide="help-circle" class="w-4 h-4"></i>
                    <span>Daftar Butir Soal ({{ $exam->questions->count() }})</span>
                </button>
                <button @click="currentTab = 'results'" :class="currentTab === 'results' ? 'text-indigo-600 border-indigo-600 font-bold' : 'text-slate-500 border-transparent'"
                        class="px-4 py-2 border-b-2 text-sm transition flex items-center gap-2">
                    <i data-lucide="award" class="w-4 h-4"></i>
                    <span>Hasil Ujian Siswa ({{ $exam->attempts->count() }})</span>
                </button>
            </div>

            <!-- Tab 1: Questions -->
            <div x-show="currentTab === 'questions'" class="space-y-4">
                @forelse($exam->questions as $index => $q)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                    {{ $index + 1 }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500">Bobot: {{ $q->points }} Poin</span>
                            </div>

                            <form method="POST" action="{{ route('teacher.questions.destroy', $q) }}" onsubmit="return confirm('Hapus butir soal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:text-rose-600 p-1" title="Hapus Soal">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>

                        <p class="text-sm font-semibold text-slate-900 mb-3 whitespace-pre-line">{{ $q->question_text }}</p>

                        <div class="space-y-2">
                            @foreach($q->options as $opt)
                                <div class="p-2.5 px-3.5 rounded-xl border text-xs flex items-center justify-between
                                    {{ $opt->is_correct ? 'bg-emerald-50/80 border-emerald-300 text-emerald-900 font-medium' : 'bg-slate-50/50 border-slate-200 text-slate-700' }}">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-md flex items-center justify-center font-bold text-[11px]
                                            {{ $opt->is_correct ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $opt->option_label }}
                                        </span>
                                        <span>{{ $opt->option_text }}</span>
                                    </div>
                                    @if($opt->is_correct)
                                        <span class="text-[11px] font-bold text-emerald-700 flex items-center gap-1">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Kunci Jawaban
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="p-10 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                        Belum ada soal pada ujian ini. Silakan gunakan formulir di samping untuk menambahkan soal.
                    </div>
                @endforelse
            </div>

            <!-- Tab 2: Results -->
            <div x-show="currentTab === 'results'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" style="display: none;">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Nama Siswa</th>
                                <th class="px-4 py-3 font-semibold">Mulai</th>
                                <th class="px-4 py-3 font-semibold">Selesai</th>
                                <th class="px-4 py-3 font-semibold text-center">Benar</th>
                                <th class="px-4 py-3 font-semibold text-center">Nilai Ujian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($exam->attempts as $attempt)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-3.5 font-semibold text-slate-900">
                                        {{ $attempt->student->user->name }}
                                        <div class="text-[11px] text-slate-400 font-mono font-normal">NIS: {{ $attempt->student->nis }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600">{{ $attempt->started_at->format('d M, H:i') }}</td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600">{{ $attempt->finished_at ? $attempt->finished_at->format('d M, H:i') : 'Sedang Mengerjakan' }}</td>
                                    <td class="px-4 py-3.5 text-center text-xs text-slate-700">
                                        {{ $attempt->total_correct }} / {{ $attempt->total_questions }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-bold text-base text-emerald-700">
                                        {{ $attempt->score }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada siswa yang menyelesaikan ujian ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Tambah Soal (Sidebar) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
            <h3 class="text-base font-bold text-slate-900 mb-1">Tambah Soal Baru</h3>
            <p class="text-xs text-slate-500 mb-4">Tambahkan pertanyaan pilihan ganda beserta kunci jawaban.</p>

            <form method="POST" action="{{ route('teacher.exams.questions.store', $exam) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Pertanyaan Soal</label>
                    <textarea name="question_text" rows="3" placeholder="Tuliskan teks pertanyaan di sini..." required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Bobot Poin Soal</label>
                    <input type="number" step="0.5" name="points" value="20" min="1" max="100" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="space-y-2.5 pt-1">
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">
                        Pilihan Jawaban & Kunci:
                    </label>

                    @foreach(['A', 'B', 'C', 'D', 'E'] as $idx => $lbl)
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $lbl }}
                            </span>
                            <input type="text" name="options[{{ $idx }}]" placeholder="Teks pilihan {{ $lbl }}" required
                                   class="flex-1 px-3 py-1.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                            <label class="flex items-center gap-1 cursor-pointer shrink-0 text-[11px] text-slate-500">
                                <input type="radio" name="correct_option" value="{{ $idx }}" {{ $idx === 0 ? 'checked' : '' }} class="text-indigo-600">
                                <span>Kunci</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Simpan Butir Soal</span>
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>

