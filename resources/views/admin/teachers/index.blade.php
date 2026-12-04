<x-layouts.app>
    <x-slot:title>Data Guru</x-slot:title>
    <x-slot:header>Manajemen Tenaga Pendidik</x-slot:header>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <!-- Header Actions -->
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.teachers.index') }}" class="w-full sm:w-80 flex items-center relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIP..."
                       class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500">
            </form>

            <a href="{{ route('admin.teachers.create') }}" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Guru Baru</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Guru</th>
                        <th class="px-4 py-3 font-semibold">NIP</th>
                        <th class="px-4 py-3 font-semibold">Gelar</th>
                        <th class="px-4 py-3 font-semibold">Kontak</th>
                        <th class="px-4 py-3 font-semibold">Wali Kelas</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($teachers as $teacher)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                        {{ strtoupper(substr($teacher->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $teacher->user->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $teacher->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-mono text-slate-700">{{ $teacher->nip }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">{{ $teacher->qualification ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $teacher->phone_number ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs">
                                @if($teacher->homeroomClasses->isNotEmpty())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700">
                                        {{ $teacher->homeroomClasses->pluck('name')->join(', ') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirm('Hapus data guru ini?')">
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
                            <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-400">Belum ada data guru ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($teachers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

