<x-layouts.app>
    <x-slot:title>Rekap Nilai</x-slot:title>
    <x-slot:header>Rekapitulasi Nilai Siswa</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Rekap Nilai Per Rombel</h3>
                <p class="text-xs text-slate-500">Pilih kelas dan mata pelajaran untuk melihat seluruh riwayat nilai tugas & ujian siswa.</p>
            </div>

            <form method="GET" action="{{ route('teacher.grades.index') }}" class="w-full sm:w-auto">
                <select name="class_subject_id" onchange="this.form.submit()" class="w-full sm:w-72 px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Kelas & Mapel --</option>
                    @foreach($classSubjects as $cs)
                        @php $val = $cs->class_id . '-' . $cs->subject_id; @endphp
                        <option value="{{ $val }}" {{ request('class_subject_id') == $val ? 'selected' : '' }}>
                            {{ $cs->schoolClass->name }} — {{ $cs->subject->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        @if($selectedClassSubject)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama Siswa</th>
                            <th class="px-4 py-3 font-semibold">NIS</th>
                            <th class="px-4 py-3 font-semibold text-center">Tugas Selesai</th>
                            <th class="px-4 py-3 font-semibold text-center">Ujian Selesai</th>
                            <th class="px-4 py-3 font-semibold text-center">Rata-Rata Nilai</th>
                            <th class="px-5 py-3 font-semibold text-right">Predikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($studentsGrades as $row)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $row['student']->user->name }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-mono text-slate-600">{{ $row['student']->nis }}</td>
                                <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                    {{ $row['assignment_count'] }} Tugas
                                </td>
                                <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                    {{ $row['exam_count'] }} Ujian
                                </td>
                                <td class="px-4 py-3.5 text-center font-bold text-sm">
                                    @if($row['average'] !== null)
                                        <span class="{{ $row['average'] >= 75 ? 'text-emerald-700' : 'text-amber-700' }}">
                                            {{ $row['average'] }}
                                        </span>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if($row['average'] !== null)
                                        @if($row['average'] >= 90)
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">A (Sangat Baik)</span>
                                        @elseif($row['average'] >= 80)
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">B (Baik)</span>
                                        @elseif($row['average'] >= 70)
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">C (Cukup)</span>
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">D (Perlu Bimbingan)</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-slate-400 italic">Belum Ada Nilai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Tidak ada siswa terdaftar pada kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center text-xs text-slate-400">
                Silakan pilih kelas dan mata pelajaran pada menu di atas untuk menampilkan rekapitulasi nilai.
            </div>
        @endif
    </div>
</x-layouts.app>

