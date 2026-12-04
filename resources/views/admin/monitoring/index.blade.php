<x-layouts.app>
    <x-slot:title>Pantau Pembelajaran</x-slot:title>
    <x-slot:header>Pemantauan Aktivitas Pembelajaran</x-slot:header>

    <!-- Summary KPI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Materi</span>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $summary['materials'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Tugas</span>
            <div class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $summary['assignments'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Ujian</span>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $summary['exams'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Catatan Nilai</span>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $summary['grades'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs" x-data="{ activeTab: '{{ $tab }}' }">
        <!-- Tabs -->
        <div class="px-5 pt-4 border-b border-slate-200 flex flex-wrap gap-2">
            <button type="button" @click="activeTab = 'materials'"
                    :class="activeTab === 'materials' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                    class="px-4 py-2.5 border-b-2 text-xs sm:text-sm transition">
                Materi Pembelajaran ({{ $summary['materials'] }})
            </button>
            <button type="button" @click="activeTab = 'assignments'"
                    :class="activeTab === 'assignments' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                    class="px-4 py-2.5 border-b-2 text-xs sm:text-sm transition">
                Tugas Kelas ({{ $summary['assignments'] }})
            </button>
            <button type="button" @click="activeTab = 'exams'"
                    :class="activeTab === 'exams' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                    class="px-4 py-2.5 border-b-2 text-xs sm:text-sm transition">
                Ujian Online ({{ $summary['exams'] }})
            </button>
            <button type="button" @click="activeTab = 'grades'"
                    :class="activeTab === 'grades' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                    class="px-4 py-2.5 border-b-2 text-xs sm:text-sm transition">
                Rekap Nilai ({{ $summary['grades'] }})
            </button>
        </div>

        <!-- Tab 1: Materi -->
        <div x-show="activeTab === 'materials'" class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Materi</th>
                        <th class="px-4 py-3 font-semibold">Kelas & Mapel</th>
                        <th class="px-4 py-3 font-semibold">Guru Pengunggah</th>
                        <th class="px-4 py-3 font-semibold">Format</th>
                        <th class="px-5 py-3 font-semibold text-right">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($materials as $m)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $m->title }}</td>
                            <td class="px-4 py-3 text-xs">{{ $m->schoolClass->name }} — {{ $m->subject->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $m->teacher->user->name }}</td>
                            <td class="px-4 py-3 text-xs uppercase font-semibold text-indigo-600">{{ $m->file_type ?? 'link' }}</td>
                            <td class="px-5 py-3 text-right text-xs text-slate-500">{{ $m->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data materi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab 2: Tugas -->
        <div x-show="activeTab === 'assignments'" class="overflow-x-auto" style="display: none;">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Tugas</th>
                        <th class="px-4 py-3 font-semibold">Kelas & Mapel</th>
                        <th class="px-4 py-3 font-semibold">Guru</th>
                        <th class="px-4 py-3 font-semibold text-center">Pengumpulan</th>
                        <th class="px-5 py-3 font-semibold text-right">Tenggat Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $a)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $a->title }}</td>
                            <td class="px-4 py-3 text-xs">{{ $a->schoolClass->name }} — {{ $a->subject->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $a->teacher->user->name }}</td>
                            <td class="px-4 py-3 text-center text-xs font-semibold">{{ $a->submissions_count }} Siswa</td>
                            <td class="px-5 py-3 text-right text-xs text-slate-500">{{ $a->due_date->format('d M Y, H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data tugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab 3: Ujian -->
        <div x-show="activeTab === 'exams'" class="overflow-x-auto" style="display: none;">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Ujian</th>
                        <th class="px-4 py-3 font-semibold">Kelas & Mapel</th>
                        <th class="px-4 py-3 font-semibold">Guru</th>
                        <th class="px-4 py-3 font-semibold text-center">Soal / Peserta</th>
                        <th class="px-5 py-3 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($exams as $e)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $e->title }}</td>
                            <td class="px-4 py-3 text-xs">{{ $e->schoolClass->name }} — {{ $e->subject->name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $e->teacher->user->name }}</td>
                            <td class="px-4 py-3 text-center text-xs">{{ $e->questions_count }} Soal • {{ $e->attempts_count }} Peserta</td>
                            <td class="px-5 py-3 text-right text-xs">
                                <span class="px-2 py-0.5 rounded font-semibold {{ $e->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $e->is_published ? 'Dipublikasikan' : 'Draf' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data ujian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tab 4: Nilai -->
        <div x-show="activeTab === 'grades'" class="overflow-x-auto" style="display: none;">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-3 font-semibold">Kelas & Mapel</th>
                        <th class="px-4 py-3 font-semibold">Jenis</th>
                        <th class="px-4 py-3 font-semibold">Keterangan</th>
                        <th class="px-5 py-3 font-semibold text-right">Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($grades as $g)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-semibold text-slate-900">{{ $g->student->user->name }}</td>
                            <td class="px-4 py-3 text-xs">{{ $g->schoolClass->name }} — {{ $g->subject->name }}</td>
                            <td class="px-4 py-3 text-xs">{{ $g->type === 'exam' ? 'Ujian' : 'Tugas' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $g->notes }}</td>
                            <td class="px-5 py-3 text-right font-bold text-indigo-700">{{ $g->score }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada catatan nilai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
