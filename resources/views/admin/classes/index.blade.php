<x-layouts.app>
    <x-slot:title>Manajemen Kelas</x-slot:title>
    <x-slot:header>Manajemen Rombongan Belajar (Kelas)</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <!-- Header Actions -->
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Kelas</h3>
                <p class="text-xs text-slate-500">Kelola ruang kelas, wali kelas, serta kurikulum per kelas.</p>
            </div>

            <a href="{{ route('admin.classes.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Buat Kelas Baru</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Kelas</th>
                        <th class="px-4 py-3 font-semibold">Tingkat</th>
                        <th class="px-4 py-3 font-semibold">Tahun Ajaran</th>
                        <th class="px-4 py-3 font-semibold">Wali Kelas</th>
                        <th class="px-4 py-3 font-semibold text-center">Total Siswa</th>
                        <th class="px-4 py-3 font-semibold text-center">Total Mapel</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($classes as $c)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.classes.show', $c) }}" class="font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                                    {{ $c->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700">
                                    Kelas {{ $c->grade_level }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                {{ $c->academicYear->name }} ({{ $c->academicYear->semester }})
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                {{ $c->homeroomTeacher?->user->name ?? 'Belum Ditentukan' }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-center text-slate-900">
                                {{ $c->students_count }} Siswa
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-center text-slate-900">
                                {{ $c->subjects_count }} Mapel
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.classes.show', $c) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Detail
                                </a>
                                <a href="{{ route('admin.classes.edit', $c) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-800">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.classes.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus kelas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 ml-1">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada kelas terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($classes->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $classes->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

