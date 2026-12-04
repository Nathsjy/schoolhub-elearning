<x-layouts.app>
    <x-slot:title>Ujian Online</x-slot:title>
    <x-slot:header>Jadwal Ujian Online</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Ujian Berbasis Komputer (CBT)</h3>
            <p class="text-xs text-slate-500">Ujian online resmi yang terjadwal untuk kelas {{ $currentClass->name ?? '' }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Ujian</th>
                        <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                        <th class="px-4 py-3 font-semibold">Jadwal Pelaksanaan</th>
                        <th class="px-4 py-3 font-semibold text-center">Durasi</th>
                        <th class="px-4 py-3 font-semibold text-center">Jumlah Soal</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($exams as $ex)
                        @php
                            $attempt = $attempts->get($ex->id);
                            $isOpen = $ex->isOpen();
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <span class="font-bold text-slate-900 block">{{ $ex->title }}</span>
                                <span class="text-xs text-slate-400">Guru: {{ $ex->teacher->user->name }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-indigo-700">
                                {{ $ex->subject->name }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <div>{{ $ex->start_time->format('d M, H:i') }} - {{ $ex->end_time->format('d M Y, H:i') }} WIB</div>
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                {{ $ex->duration_minutes }} Menit
                            </td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                {{ $ex->questions_count }} Butir
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($attempt && $attempt->status !== 'in_progress')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Selesai (Skor: {{ $attempt->score }})
                                    </span>
                                @elseif($attempt && $attempt->status === 'in_progress')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Sedang Berjalan
                                    </span>
                                @elseif($isOpen)
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        Dibuka
                                    </span>
                                @elseif(now()->isBefore($ex->start_time))
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-500">
                                        Belum Dimulai
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-600 border border-rose-200">
                                        Sudah Ditutup
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if($attempt && $attempt->status !== 'in_progress')
                                    <a href="{{ route('student.exams.result', $ex) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                        Lihat Hasil
                                    </a>
                                @elseif($isOpen || ($attempt && $attempt->status === 'in_progress'))
                                    <a href="{{ route('student.exams.show', $ex) }}" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                                        {{ $attempt ? 'Lanjutkan' : 'Ikuti Ujian' }} &rarr;
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tidak Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada ujian online yang dijadwalkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>

