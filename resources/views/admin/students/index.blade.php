<x-layouts.app>
    <x-slot:title>Data Siswa</x-slot:title>
    <x-slot:header>Manajemen Data Peserta Didik</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <!-- Header Actions & Filters -->
        <div class="p-5 border-b border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.students.index') }}" class="w-full md:w-auto flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIS..."
                           class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                </div>

                <select name="class_id" onchange="this.form.submit()" class="w-full sm:w-44 px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>

                @if(request('search') || request('class_id'))
                    <a href="{{ route('admin.students.index') }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.students.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Siswa Baru</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th class="px-4 py-3 font-semibold">NIS / NISN</th>
                        <th class="px-4 py-3 font-semibold">Kelas</th>
                        <th class="px-4 py-3 font-semibold">L/P</th>
                        <th class="px-4 py-3 font-semibold">Kontak Orang Tua</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $student)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center">
                                        {{ strtoupper(substr($student->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $student->user->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $student->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-mono text-slate-700">
                                <div>{{ $student->nis }}</div>
                                <div class="text-slate-400">{{ $student->nisn ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if($student->classes->isNotEmpty())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        {{ $student->classes->pluck('name')->join(', ') }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Belum ada kelas</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold {{ $student->gender == 'L' ? 'text-blue-600' : 'text-pink-600' }}">
                                {{ $student->gender }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                <div>{{ $student->parent_name ?? '-' }}</div>
                                <div class="text-slate-400">{{ $student->parent_phone ?? $student->phone_number ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.students.edit', $student) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.students.destroy', $student) }}" class="inline" onsubmit="return confirm('Hapus data siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 ml-2">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data siswa ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

