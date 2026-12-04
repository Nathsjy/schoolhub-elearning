<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $currentClass = $student->currentClass();

        if (! $currentClass) {
            $assignments = collect();
            $submissions = collect();
            $subjects = collect();

            return view('student.assignments.index', compact('assignments', 'submissions', 'currentClass', 'subjects'));
        }

        $query = Assignment::where('class_id', $currentClass->id)
            ->with(['subject', 'teacher.user'])
            ->latest('due_date');

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $assignments = $query->paginate(10)->withQueryString();
        $submissions = Submission::where('student_id', $student->id)->get()->keyBy('assignment_id');
        $subjects = $currentClass->subjects;

        return view('student.assignments.index', compact('assignments', 'submissions', 'currentClass', 'subjects'));
    }

    public function show(Assignment $assignment): View
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $currentClass || $assignment->class_id != $currentClass->id) {
            abort(403, 'Tugas ini bukan bagian dari kelas Anda.');
        }

        $assignment->load(['subject', 'teacher.user']);
        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        return view('student.assignments.show', compact('assignment', 'submission'));
    }

    public function submit(Request $request, Assignment $assignment): RedirectResponse
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $currentClass || $assignment->class_id != $currentClass->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,jpg,png', 'max:10240'],
        ], [
            'file.mimes' => 'Format berkas jawaban harus PDF, DOC, DOCX, ZIP, JPG, atau PNG.',
            'file.max' => 'Ukuran berkas jawaban maksimal 10 MB.',
        ]);

        if (! $request->hasFile('file') && empty($validated['notes'])) {
            return back()->with('error', 'Mohon sertakan berkas jawaban atau isi catatan jawaban.');
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'local');
        }

        $isLate = now()->isAfter($assignment->due_date);
        $status = $isLate ? 'late' : 'submitted';

        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'graded') {
                if ($filePath) {
                    Storage::disk('local')->delete($filePath);
                }

                return back()->with('error', 'Tugas sudah dinilai oleh guru dan tidak dapat dikumpulkan ulang.');
            }

            if ($filePath && $existing->file_path) {
                Storage::disk('local')->delete($existing->file_path);
                Storage::disk('public')->delete($existing->file_path);
            }

            $existing->update([
                'file_path' => $filePath ?? $existing->file_path,
                'notes' => $validated['notes'] ?? $existing->notes,
                'submitted_at' => now(),
                'status' => $status,
            ]);
        } else {
            Submission::create([
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
                'file_path' => $filePath,
                'notes' => $validated['notes'] ?? null,
                'submitted_at' => now(),
                'status' => $status,
            ]);
        }

        $msg = $isLate
            ? 'Jawaban berhasil dikirim (Status: Terlambat karena melewati tenggat waktu).'
            : 'Jawaban tugas berhasil dikirim tepat waktu!';

        return back()->with('success', $msg);
    }

    public function downloadAttachment(Assignment $assignment): StreamedResponse
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $currentClass || $assignment->class_id != $currentClass->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! $assignment->file_attachment) {
            abort(404, 'Berkas lampiran tidak ditemukan.');
        }

        $disk = Storage::disk('local')->exists($assignment->file_attachment) ? 'local' : (Storage::disk('public')->exists($assignment->file_attachment) ? 'public' : null);

        if (! $disk) {
            abort(404, 'Berkas lampiran tidak ditemukan.');
        }

        return Storage::disk($disk)->download($assignment->file_attachment);
    }

    public function downloadSubmission(Submission $submission): StreamedResponse
    {
        $student = Auth::user()->student;

        if (! $student || $submission->student_id != $student->id) {
            abort(403, 'Anda tidak berhak mengakses berkas pengumpulan siswa lain.');
        }

        if (! $submission->file_path) {
            abort(404, 'Berkas jawaban tidak ditemukan.');
        }

        $disk = Storage::disk('local')->exists($submission->file_path) ? 'local' : (Storage::disk('public')->exists($submission->file_path) ? 'public' : null);

        if (! $disk) {
            abort(404, 'Berkas jawaban tidak ditemukan.');
        }

        return Storage::disk($disk)->download($submission->file_path);
    }
}
