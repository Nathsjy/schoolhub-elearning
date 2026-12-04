<x-layouts.app>
    <x-slot:title>Nilai Saya</x-slot:title>
    <x-slot:header>Buku Nilai & Transkrip Belajar</x-slot:header>

    <!-- Top Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Rata-Rata Nilai</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold {{ ($averageScore ?? 0) >= 75 ? 'text-indigo-600' : 'text-amber-600' }}">
                    {{ $averageScore ? round($averageScore, 1) : '-' }}
                </span>
                <span class="text-xs text-slate-400">/ 100</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Rata-rata akumulasi seluruh mapel</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Tugas Dinilai</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalAssignmentsGraded }}</span>
                <span class="text-xs text-slate-400">tugas selesai</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Telah dievaluasi oleh guru</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Ujian Diselesaikan</span>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalExamsCompleted }}</span>
                <span class="text-xs text-slate-400">ujian CBT</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Tercatat dalam sistem</span>
        </div>
    </div>

    <!-- Grades Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Riwayat Penilaian Personal</h3>
                <p class="text-xs text-slate-500">Seluruh perolehan nilai tugas dan ujian yang telah dipublikasikan guru.</p>
            </div>

            <form method="GET" action="{{ route('student.grades.index') }}" class="w-full sm:w-auto">
                <select name="subject_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach($subjects as $s)
                        <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Aktivitas Belajar</th>
                        <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold text-center">Bobot</th>
                        <th class="px-4 py-3 font-semibold text-center">Nilai</th>
                        <th class="px-5 py-3 font-semibold text-right">Tanggal Penilaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($grades as $grade)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                {{ $grade->notes ?: 'Penilaian Hasil Belajar' }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-indigo-700">
                                {{ $grade->subject->name }}
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $grade->type === 'exam' ? 'bg-purple-50 text-purple-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ $grade->type === 'exam' ? 'Ujian Online' : 'Tugas' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs text-slate-600 font-mono">
                                {{ $grade->weight }}x
                            </td>
                            <td class="px-4 py-3.5 text-center font-extrabold text-base {{ $grade->score >= 75 ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $grade->score }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs text-slate-500">
                                {{ $grade->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada riwayat penilaian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($grades->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $grades->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

