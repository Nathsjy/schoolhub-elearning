<x-layouts.app>
    <x-slot:title>Pengumuman</x-slot:title>
    <x-slot:header>Pusat Informasi & Pengumuman</x-slot:header>

    <div class="max-w-4xl mx-auto space-y-4">
        @forelse($announcements as $ann)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        @if($ann->class_id)
                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Pengumuman Kelas
                            </span>
                        @else
                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                Pengumuman Sekolah
                            </span>
                        @endif
                    </div>
                    <span class="text-xs text-slate-400">{{ $ann->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $ann->title }}</h3>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line mb-4">{{ $ann->content }}</p>

                <div class="pt-3 border-t border-slate-100 text-xs text-slate-400">
                    Diterbitkan oleh: <strong class="text-slate-700">{{ $ann->author->name }}</strong>
                </div>
            </div>
        @empty
            <div class="p-12 bg-white rounded-2xl border border-slate-200 text-center text-xs text-slate-400">
                Belum ada pengumuman untuk Anda saat ini.
            </div>
        @endforelse

        @if($announcements->hasPages())
            <div class="p-4 bg-white rounded-2xl border border-slate-200">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

