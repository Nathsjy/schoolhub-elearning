<x-layouts.app>
    <x-slot:title>Tugas Saya</x-slot:title>
    <x-slot:header>Daftar Tugas & Pengumpulan</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Tugas Kelas {{ $currentClass->name ?? '' }}</h3>
                <p class="text-xs text-slate-500">Perhatikan batas waktu pengumpulan tugas untuk menghindari status terlambat.</p>
            </div>

            @if($currentClass)
                <form method="GET" action="{{ route('student.assignments.index') }}" class="w-full sm:w-auto">
                    <select name="subject_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul Tugas</th>
                        <th class="px-4 py-3 font-semibold">Mata Pelajaran</th>
                        <th class="px-4 py-3 font-semibold">Tenggat Waktu</th>
                        <th class="px-4 py-3 font-semibold text-center">Status</th>
                        <th class="px-4 py-3 font-semibold text-center">Nilai</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $asg)
                        @php $sub = $submissions->get($asg->id); @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('student.assignments.show', $asg) }}" class="font-bold text-slate-900 hover:text-indigo-600 block">
                                    {{ $asg->title }}
                                </a>
                                <p class="text-xs text-slate-400 line-clamp-1">{{ Str::limit($asg->description, 80) }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-indigo-700">
                                {{ $asg->subject->name }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <div>{{ $asg->due_date->format('d M Y, H:i') }} WIB</div>
                                <span class="text-[11px] {{ $asg->isPastDue() ? 'text-rose-500 font-semibold' : 'text-slate-400' }}">
                                    {{ $asg->isPastDue() ? 'Sudah lewat deadline' : $asg->due_date->diffForHumans() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if(! $sub)
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-500">
                                        Belum Dikerjakan
                                    </span>
                                @elseif($sub->status === 'graded')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Sudah Dinilai
                                    </span>
                                @elseif($sub->status === 'late')
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        Sudah Dikumpulkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center font-bold text-sm">
                                @if($sub && $sub->score !== null)
                                    <span class="text-emerald-700">{{ $sub->score }}</span>
                                    <span class="text-xs text-slate-400 font-normal">/ {{ $asg->max_score }}</span>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('student.assignments.show', $asg) }}" class="px-3.5 py-1.5 rounded-lg {{ ! $sub ? 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} text-xs font-semibold transition">
                                    {{ ! $sub ? 'Kerjakan' : 'Lihat' }} &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Tidak ada tugas ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assignments->isNotEmpty() && $assignments->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

