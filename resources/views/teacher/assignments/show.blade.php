<x-layouts.app>
    <x-slot:title>{{ $assignment->title }}</x-slot:title>
    <x-slot:header>Pemeriksaan & Penilaian Tugas</x-slot:header>

    <!-- Assignment Summary Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        {{ $assignment->schoolClass->name }}
                    </span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ $assignment->subject->name }}
                    </span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                        Maksimal: {{ $assignment->max_score }} Poin
                    </span>
                </div>
                <h2 class="text-xl font-bold text-slate-900">{{ $assignment->title }}</h2>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-2">
                    <span>Tenggat Waktu: <strong class="text-slate-800">{{ $assignment->due_date->format('d M Y, H:i') }} WIB</strong></span>
                    <span>Status:
                        @if($assignment->isPastDue())
                            <span class="text-rose-600 font-semibold">Telah Berakhir</span>
                        @else
                            <span class="text-emerald-600 font-semibold">Aktif</span>
                        @endif
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($assignment->file_attachment)
                    <a href="{{ route('teacher.assignments.attachment', $assignment) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition flex items-center gap-1.5">
                        <i data-lucide="paperclip" class="w-3.5 h-3.5"></i>
                        <span>Lampiran Tugas</span>
                    </a>
                @endif
                <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                    Ubah
                </a>
                <a href="{{ route('teacher.assignments.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-semibold transition">
                    Kembali
                </a>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-700 leading-relaxed whitespace-pre-line">
            {{ $assignment->description }}
        </div>
    </div>

    <!-- Student Submissions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" x-data="{
        modalOpen: false,
        activeStudentName: '',
        activeScore: '',
        activeFeedback: '',
        activeFileUrl: '',
        activeNotes: '',
        actionUrl: '',
        openGrading(el) {
            this.activeStudentName = el.dataset.student || '';
            this.activeScore = el.dataset.score || '';
            this.activeFeedback = el.dataset.feedback || '';
            this.activeNotes = el.dataset.notes || '';
            this.activeFileUrl = el.dataset.fileUrl || '';
            this.actionUrl = el.dataset.actionUrl || '';
            this.modalOpen = true;
        }
    }">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Pengumpulan Siswa ({{ $students->count() }} Siswa)</h3>
                <p class="text-xs text-slate-500">
                    {{ $submissions->count() }} siswa sudah mengumpulkan •
                    {{ $submissions->where('status', 'graded')->count() }} telah dinilai
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-3 font-semibold">NIS</th>
                        <th class="px-4 py-3 font-semibold">Waktu Pengumpulan</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-4 py-3 font-semibold text-center">Nilai</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $student)
                        @php
                            $sub = $submissions->get($student->id);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $student->user->name }}</div>
                                <div class="text-xs text-slate-400">{{ $student->user->email }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-mono text-slate-600">{{ $student->nis }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                @if($sub)
                                    <div>{{ $sub->submitted_at->format('d M Y, H:i') }}</div>
                                    <span class="text-[10px] text-slate-400">{{ $sub->submitted_at->diffForHumans() }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum mengumpulkan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if(! $sub)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-500">
                                        Belum Dikerjakan
                                    </span>
                                @elseif($sub->status === 'graded')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Sudah Dinilai
                                    </span>
                                @elseif($sub->status === 'late')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        Sudah Dikumpulkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center font-bold text-sm">
                                @if($sub && $sub->score !== null)
                                    <span class="text-emerald-700">{{ $sub->score }}</span>
                                    <span class="text-xs text-slate-400 font-normal">/ {{ $assignment->max_score }}</span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                @if($sub)
                                    <button type="button"
                                            data-student="{{ $student->user->name }}"
                                            data-score="{{ $sub->score ?? '' }}"
                                            data-feedback="{{ $sub->feedback ?? '' }}"
                                            data-notes="{{ $sub->notes ?? '' }}"
                                            data-file-url="{{ $sub->file_path ? route('teacher.submissions.download', $sub) : '' }}"
                                            data-action-url="{{ route('teacher.submissions.grade', $sub) }}"
                                            @click="openGrading($el)"
                                            class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                                        {{ $sub->status === 'graded' ? 'Ubah Nilai' : 'Beri Nilai' }}
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400 italic">Menunggu jawaban</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Tidak ada siswa terdaftar di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Grading & Submission Inspection Modal -->
        <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" style="display: none;">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200" @click.away="modalOpen = false">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-900">Penilaian Tugas Siswa</h3>
                    <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="mt-4 space-y-4">
                    <div>
                        <span class="text-xs text-slate-400 block uppercase tracking-wider font-semibold">Nama Siswa</span>
                        <span class="text-sm font-bold text-slate-900" x-text="activeStudentName"></span>
                    </div>

                    <!-- Jawaban & Berkas Siswa -->
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Jawaban / Catatan Siswa:</span>
                        <p class="text-xs text-slate-600 whitespace-pre-line" x-text="activeNotes || 'Tidak ada catatan tambahan.'"></p>
                        
                        <template x-if="activeFileUrl">
                            <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-medium text-slate-700 flex items-center gap-1.5">
                                    <i data-lucide="file-check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Berkas Lampiran Jawaban</span>
                                </span>
                                <a :href="activeFileUrl" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline">
                                    Unduh / Lihat Berkas &rarr;
                                </a>
                            </div>
                        </template>
                    </div>

                    <form :action="actionUrl" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Masukkan Nilai (Skala 0 - {{ $assignment->max_score }})
                            </label>
                            <input type="number" step="0.1" name="score" min="0" max="{{ $assignment->max_score }}" required x-model="activeScore"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Feedback / Catatan Evaluasi Guru</label>
                            <textarea name="feedback" rows="3" placeholder="Berikan komentar membangun atau masukan koreksi..." x-model="activeFeedback"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                            <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center gap-1.5">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>Simpan Nilai</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

