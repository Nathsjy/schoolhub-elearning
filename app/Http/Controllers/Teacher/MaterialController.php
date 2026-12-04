<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $query = Material::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->latest();

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $materials = $query->paginate(10)->withQueryString();

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        $classes = $classSubjects->pluck('schoolClass')->unique('id');
        $subjects = $classSubjects->pluck('subject')->unique('id');

        return view('teacher.materials.index', compact('materials', 'classes', 'subjects'));
    }

    public function create(): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.materials.create', compact('classSubjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $validated = $request->validate([
            'class_subject_id' => ['required', 'string', 'regex:/^\d+-\d+$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'material_type' => ['required', 'in:file,link'],
            'file' => ['nullable', 'required_if:material_type,file', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:20480'],
            'external_link' => ['nullable', 'required_if:material_type,link', 'url', 'max:500'],
        ], [
            'class_subject_id.regex' => 'Pilihan kelas dan mata pelajaran tidak valid.',
            'file.mimes' => 'Format berkas harus berupa PDF, DOC, DOCX, PPT, PPTX, JPG, atau PNG.',
            'file.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);

        [$classId, $subjectId] = explode('-', $validated['class_subject_id']);

        $isAllowed = ClassSubject::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak ditugaskan pada kelas dan mata pelajaran ini.');
        }

        $filePath = null;
        $fileType = $validated['material_type'];
        $fileSize = null;

        if ($request->hasFile('file') && $validated['material_type'] === 'file') {
            $uploaded = $request->file('file');
            $fileType = strtolower($uploaded->getClientOriginalExtension());
            $fileSize = $uploaded->getSize();
            $filePath = $uploaded->store('materials', 'local');
        }

        Material::create([
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'teacher_id' => $teacher->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'external_link' => $validated['material_type'] === 'link' ? $validated['external_link'] : null,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'published_at' => now(),
        ]);

        return redirect()->route('teacher.materials.index')->with('success', 'Materi pembelajaran berhasil diunggah.');
    }

    public function show(Material $material): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $material->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $material->load(['schoolClass', 'subject']);

        return view('teacher.materials.show', compact('material'));
    }

    public function download(Material $material): StreamedResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $material->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! $material->file_path) {
            abort(404, 'Berkas materi tidak ditemukan.');
        }

        $disk = Storage::disk('local')->exists($material->file_path) ? 'local' : (Storage::disk('public')->exists($material->file_path) ? 'public' : null);

        if (! $disk) {
            abort(404, 'Berkas materi tidak ditemukan.');
        }

        return Storage::disk($disk)->download($material->file_path, $material->title.'.'.$material->file_type);
    }

    public function edit(Material $material): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $material->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.materials.edit', compact('material', 'classSubjects'));
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $material->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'class_subject_id' => ['required', 'string', 'regex:/^\d+-\d+$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'material_type' => ['required', 'in:file,link'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:20480'],
            'external_link' => ['nullable', 'required_if:material_type,link', 'url', 'max:500'],
        ]);

        [$classId, $subjectId] = explode('-', $validated['class_subject_id']);

        $isAllowed = ClassSubject::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak ditugaskan pada kelas dan mata pelajaran ini.');
        }

        $updateData = [
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if ($validated['material_type'] === 'link') {
            $updateData['external_link'] = $validated['external_link'];
            $updateData['file_type'] = 'link';
        } elseif ($request->hasFile('file')) {
            if ($material->file_path) {
                Storage::disk('local')->delete($material->file_path);
                Storage::disk('public')->delete($material->file_path);
            }
            $uploaded = $request->file('file');
            $updateData['file_path'] = $uploaded->store('materials', 'local');
            $updateData['file_type'] = strtolower($uploaded->getClientOriginalExtension());
            $updateData['file_size'] = $uploaded->getSize();
            $updateData['external_link'] = null;
        }

        $material->update($updateData);

        return redirect()->route('teacher.materials.index')->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $material->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($material->file_path) {
            Storage::disk('local')->delete($material->file_path);
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()->route('teacher.materials.index')->with('success', 'Materi pembelajaran berhasil dihapus.');
    }
}
