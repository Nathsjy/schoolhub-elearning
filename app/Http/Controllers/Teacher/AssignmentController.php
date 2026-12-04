<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\ClassSubject;
use App\Models\Grade;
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
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $query = Assignment::with(['schoolClass', 'subject'])
            ->withCount(['submissions'])
            ->where('teacher_id', $teacher->id)
            ->latest();

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $assignments = $query->paginate(10)->withQueryString();

        $classes = ClassSubject::where('teacher_id', $teacher->id)
            ->with('schoolClass')
            ->get()
            ->pluck('schoolClass')
            ->unique('id');

        return view('teacher.assignments.index', compact('assignments', 'classes'));
    }

    public function create(): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.assignments.create', compact('classSubjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $validated = $request->validate([
            'class_subject_id' => ['required', 'string', 'regex:/^\d+-\d+$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['required', 'date', 'after:now'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,jpg,png', 'max:10240'],
        ], [
            'class_subject_id.regex' => 'Pilihan kelas dan mata pelajaran tidak valid.',
            'due_date.after' => 'Tenggat waktu pengumpulan harus lebih dari waktu sekarang.',
            'attachment.mimes' => 'Lampiran harus berformat PDF, DOC, DOCX, ZIP, JPG, atau PNG.',
        ]);

        [$classId, $subjectId] = explode('-', $validated['class_subject_id']);

        $isAllowed = ClassSubject::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak ditugaskan pada kelas dan mata pelajaran ini.');
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('assignments', 'local');
        }

        Assignment::create([
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'teacher_id' => $teacher->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'max_score' => $validated['max_score'],
            'file_attachment' => $attachmentPath,
            'published_at' => now(),
        ]);

        return redirect()->route('teacher.assignments.index')->with('success', 'Tugas baru berhasil dibuat.');
    }

    public function show(Assignment $assignment): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $assignment->load(['schoolClass.students.user', 'subject', 'submissions.student.user']);

        $students = $assignment->schoolClass->students;
        $submissions = $assignment->submissions->keyBy('student_id');

        return view('teacher.assignments.show', compact('assignment', 'students', 'submissions'));
    }

    public function edit(Assignment $assignment): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.assignments.edit', compact('assignment', 'classSubjects'));
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'class_subject_id' => ['required', 'string', 'regex:/^\d+-\d+$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'due_date' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:100'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,jpg,png', 'max:10240'],
        ]);

        [$classId, $subjectId] = explode('-', $validated['class_subject_id']);

        $isAllowed = ClassSubject::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak ditugaskan pada kelas dan mata pelajaran ini.');
        }

        $attachmentPath = $assignment->file_attachment;
        if ($request->hasFile('attachment')) {
            if ($attachmentPath) {
                Storage::disk('local')->delete($attachmentPath);
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $request->file('attachment')->store('assignments', 'local');
        }

        $assignment->update([
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'max_score' => $validated['max_score'],
            'file_attachment' => $attachmentPath,
        ]);

        return redirect()->route('teacher.assignments.show', $assignment)->with('success', 'Perubahan tugas berhasil disimpan.');
    }

    public function gradeSubmission(Request $request, Submission $submission): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        $assignment = $submission->assignment;

        if (! $teacher || $assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:'.$assignment->max_score],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'] ?? null,
            'status' => 'graded',
            'graded_by' => Auth::id(),
            'graded_at' => now(),
        ]);

        Grade::updateOrCreate(
            [
                'student_id' => $submission->student_id,
                'class_id' => $assignment->class_id,
                'subject_id' => $assignment->subject_id,
                'type' => 'assignment',
                'reference_id' => $assignment->id,
            ],
            [
                'academic_year_id' => $assignment->schoolClass->academic_year_id,
                'score' => $validated['score'],
                'weight' => 1.0,
                'notes' => 'Tugas: '.$assignment->title,
            ]
        );

        return back()->with('success', "Nilai untuk {$submission->student->user->name} berhasil disimpan.");
    }

    public function downloadAttachment(Assignment $assignment): StreamedResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! $assignment->file_attachment) {
            abort(404, 'Berkas lampiran tugas tidak ditemukan.');
        }

        $disk = Storage::disk('local')->exists($assignment->file_attachment) ? 'local' : (Storage::disk('public')->exists($assignment->file_attachment) ? 'public' : null);

        if (! $disk) {
            abort(404, 'Berkas lampiran tugas tidak ditemukan.');
        }

        return Storage::disk($disk)->download($assignment->file_attachment);
    }

    public function downloadSubmission(Submission $submission): StreamedResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $submission->assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! $submission->file_path) {
            abort(404, 'Berkas jawaban siswa tidak ditemukan.');
        }

        $disk = Storage::disk('local')->exists($submission->file_path) ? 'local' : (Storage::disk('public')->exists($submission->file_path) ? 'public' : null);

        if (! $disk) {
            abort(404, 'Berkas jawaban siswa tidak ditemukan.');
        }

        return Storage::disk($disk)->download($submission->file_path);
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $assignment->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $assignment->delete();

        return redirect()->route('teacher.assignments.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
