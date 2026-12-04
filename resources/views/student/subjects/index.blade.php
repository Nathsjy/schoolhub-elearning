<x-layouts.app>
    <x-slot:title>Mata Pelajaran</x-slot:title>
    <x-slot:header>Mata Pelajaran Kelas {{ $currentClass->name ?? '' }}</x-slot:header>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($subjects as $subject)
            @php
                $teacher = \App\Models\Teacher::with('user')->find($subject->pivot->teacher_id);
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-indigo-50 text-indigo-700">
                            {{ $subject->code }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 mb-1">{{ $subject->name }}</h3>
                    <p class="text-xs text-slate-500 mb-4 line-clamp-2">{{ $subject->description ?? 'Kurikulum pembelajaran terpadu.' }}</p>

                    <div class="pt-3 border-t border-slate-100 text-xs">
                        <span class="text-slate-400 block mb-0.5">Guru Pengampu:</span>
                        <span class="font-semibold text-slate-800">{{ $teacher?->user->name ?? 'Belum Ditentukan' }}</span>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('student.subjects.show', $subject) }}" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition flex items-center justify-center gap-1.5 shadow-xs">
                        <span>Akses Pembelajaran</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 p-12 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                Belum ada mata pelajaran terdaftar untuk kelas Anda saat ini.
            </div>
        @endforelse
    </div>
</x-layouts.app>

