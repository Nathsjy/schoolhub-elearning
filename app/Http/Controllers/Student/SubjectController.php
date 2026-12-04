<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Material;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $currentClass = $student->currentClass();

        $subjects = $currentClass
            ? $currentClass->subjects()->withPivot('teacher_id')->get()
            : collect();

        return view('student.subjects.index', compact('subjects', 'currentClass'));
    }

    public function show(Subject $subject): View
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $student || ! $currentClass || ! $currentClass->subjects()->where('subjects.id', $subject->id)->exists()) {
            abort(403, 'Mata pelajaran ini tidak termasuk dalam kelas Anda.');
        }

        $materials = Material::where('class_id', $currentClass->id)
            ->where('subject_id', $subject->id)
            ->latest()
            ->get();

        $assignments = Assignment::where('class_id', $currentClass->id)
            ->where('subject_id', $subject->id)
            ->with(['submissions' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            }])
            ->latest()
            ->get();

        $exams = Exam::where('class_id', $currentClass->id)
            ->where('subject_id', $subject->id)
            ->where('is_published', true)
            ->with(['attempts' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            }])
            ->latest()
            ->get();

        return view('student.subjects.show', compact('subject', 'currentClass', 'materials', 'assignments', 'exams'));
    }
}
