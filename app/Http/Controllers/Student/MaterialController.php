<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $currentClass = $student->currentClass();

        if (! $currentClass) {
            $materials = collect();
            $subjects = collect();

            return view('student.materials.index', compact('materials', 'currentClass', 'subjects'));
        }

        $query = Material::where('class_id', $currentClass->id)
            ->with(['subject', 'teacher.user'])
            ->latest();

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $materials = $query->paginate(10)->withQueryString();
        $subjects = $currentClass->subjects;

        return view('student.materials.index', compact('materials', 'currentClass', 'subjects'));
    }

    public function download(Material $material): StreamedResponse
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $currentClass || $material->class_id != $currentClass->id) {
            abort(403, 'Anda tidak berhak mengakses materi dari luar kelas Anda.');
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
}
