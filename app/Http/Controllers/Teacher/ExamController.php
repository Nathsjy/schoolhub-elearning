<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamOption;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $query = Exam::with(['schoolClass', 'subject'])
            ->withCount(['questions', 'attempts'])
            ->where('teacher_id', $teacher->id)
            ->latest();

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $exams = $query->paginate(10)->withQueryString();

        $classes = ClassSubject::where('teacher_id', $teacher->id)
            ->with('schoolClass')
            ->get()
            ->pluck('schoolClass')
            ->unique('id');

        return view('teacher.exams.index', compact('exams', 'classes'));
    }

    public function create(): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.exams.create', compact('classSubjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $validated = $request->validate([
            'class_subject_id' => ['required', 'string', 'regex:/^\d+-\d+$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'randomize_questions' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'class_subject_id.regex' => 'Pilihan kelas dan mata pelajaran tidak valid.',
            'end_time.after' => 'Waktu selesai ujian harus lebih lambat dari waktu mulai.',
        ]);

        [$classId, $subjectId] = explode('-', $validated['class_subject_id']);

        $isAllowed = ClassSubject::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak ditugaskan pada kelas dan mata pelajaran ini.');
        }

        $exam = Exam::create([
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'teacher_id' => $teacher->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'duration_minutes' => $validated['duration_minutes'],
            'randomize_questions' => $request->boolean('randomize_questions'),
            'is_published' => $request->boolean('is_published'),
            'total_points' => 100.00,
        ]);

        return redirect()->route('teacher.exams.show', $exam)->with('success', 'Ujian berhasil dibuat. Silakan tambahkan butir soal di bawah.');
    }

    public function show(Exam $exam): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $exam->load([
            'schoolClass',
            'subject',
            'questions.options',
            'attempts.student.user',
        ]);

        return view('teacher.exams.show', compact('exam'));
    }

    public function edit(Exam $exam): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        return view('teacher.exams.edit', compact('exam', 'classSubjects'));
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'class_subject_id' => ['required', 'string', 'regex:/^\d+-\d+$/'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'randomize_questions' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        [$classId, $subjectId] = explode('-', $validated['class_subject_id']);

        $isAllowed = ClassSubject::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak ditugaskan pada kelas dan mata pelajaran ini.');
        }

        $exam->update([
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'duration_minutes' => $validated['duration_minutes'],
            'randomize_questions' => $request->boolean('randomize_questions'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('teacher.exams.show', $exam)->with('success', 'Pengaturan ujian berhasil diperbarui.');
    }

    public function togglePublish(Exam $exam): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $exam->update([
            'is_published' => ! $exam->is_published,
        ]);

        $status = $exam->is_published ? 'dipublikasikan' : 'disembunyikan (draft)';

        return back()->with('success', "Status ujian berhasil diubah menjadi {$status}.");
    }

    public function storeQuestion(Request $request, Exam $exam): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $validated = $request->validate([
            'question_text' => ['required', 'string'],
            'points' => ['required', 'numeric', 'min:1', 'max:100'],
            'options' => ['required', 'array', 'min:2', 'max:5'],
            'options.*' => ['required', 'string'],
            'correct_option' => ['required', 'integer', 'min:0', 'max:4'],
        ]);

        DB::transaction(function () use ($exam, $validated) {
            $questionCount = $exam->questions()->count();

            $question = Question::create([
                'exam_id' => $exam->id,
                'question_text' => $validated['question_text'],
                'points' => $validated['points'],
                'question_order' => $questionCount + 1,
            ]);

            $labels = ['A', 'B', 'C', 'D', 'E'];
            foreach ($validated['options'] as $idx => $optText) {
                ExamOption::create([
                    'question_id' => $question->id,
                    'option_label' => $labels[$idx] ?? chr(65 + $idx),
                    'option_text' => $optText,
                    'is_correct' => ((int) $validated['correct_option'] === (int) $idx),
                ]);
            }

            $totalPoints = $exam->questions()->sum('points');
            $exam->update(['total_points' => $totalPoints]);
        });

        return back()->with('success', 'Butir soal dan pilihan jawaban berhasil ditambahkan.');
    }

    public function destroyQuestion(Question $question): RedirectResponse
    {
        $exam = $question->exam;
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $question->delete();

        $totalPoints = $exam->questions()->sum('points');
        $exam->update(['total_points' => $totalPoints]);

        return back()->with('success', 'Soal berhasil dihapus.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher || $exam->teacher_id != $teacher->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $exam->delete();

        return redirect()->route('teacher.exams.index')->with('success', 'Ujian berhasil dihapus.');
    }
}
