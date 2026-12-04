<x-layouts.app>
    <x-slot:title>{{ $material->title }}</x-slot:title>
    <x-slot:header>Detail Materi Pembelajaran</x-slot:header>

    <div class="max-w-4xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        {{ $material->schoolClass->name }}
                    </span>
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ $material->subject->name }}
                    </span>
                </div>
                <h2 class="text-xl font-bold text-slate-900">{{ $material->title }}</h2>
                <span class="text-xs text-slate-400 mt-1 block">Diterbitkan pada {{ $material->created_at->format('d M Y, H:i') }}</span>
            </div>

            <div class="flex items-center gap-2">
                @if($material->file_path)
                    <a href="{{ route('teacher.materials.download', $material) }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition flex items-center gap-2 shadow-xs">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Unduh Berkas</span>
                    </a>
                @endif
                <a href="{{ route('teacher.materials.edit', $material) }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-xs transition">
                    Edit
                </a>
            </div>
        </div>

        <div class="prose max-w-none text-sm text-slate-700 mb-8 whitespace-pre-line leading-relaxed">
            {{ $material->description ?? 'Tidak ada deskripsi tambahan.' }}
        </div>

        @if($material->external_link)
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Tautan Video / Eksternal</h4>
                <a href="{{ $material->external_link }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 break-all flex items-center gap-2">
                    <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $material->external_link }}</span>
                </a>
            </div>
        @elseif($material->file_path)
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xs uppercase">
                        {{ $material->file_type }}
                    </div>
                    <div>
                        <h5 class="text-xs font-semibold text-slate-900">{{ basename($material->file_path) }}</h5>
                        <span class="text-[11px] text-slate-400">Ukuran: {{ round(($material->file_size ?? 0) / 1024) }} KB</span>
                    </div>
                </div>
                <a href="{{ route('teacher.materials.download', $material) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                    Unduh File &rarr;
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>

