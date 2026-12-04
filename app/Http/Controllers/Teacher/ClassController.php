<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $classes = SchoolClass::where(function ($q) use ($teacher) {
            $q->where('homeroom_teacher_id', $teacher->id)
                ->orWhereHas('classSubjects', function ($csq) use ($teacher) {
                    $csq->where('teacher_id', $teacher->id);
                });
        })
            ->with(['academicYear', 'homeroomTeacher.user', 'subjects' => function ($q) use ($teacher) {
                $q->wherePivot('teacher_id', $teacher->id);
            }])
            ->withCount('students')
            ->get();

        return view('teacher.classes.index', compact('classes'));
    }

    public function show(SchoolClass $schoolClass): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $isAssigned = $schoolClass->homeroom_teacher_id == $teacher->id ||
            ClassSubject::where('class_id', $schoolClass->id)->where('teacher_id', $teacher->id)->exists();

        if (! $isAssigned) {
            abort(403, 'Anda tidak memiliki hak akses mengajar pada kelas ini.');
        }

        $schoolClass->load([
            'academicYear',
            'homeroomTeacher.user',
            'students.user',
            'classSubjects' => function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->with('subject');
            },
            'materials' => function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->with('subject')->latest();
            },
            'assignments' => function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->with('subject')->withCount('submissions')->latest();
            },
            'exams' => function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id)->with('subject')->latest();
            },
        ]);

        return view('teacher.classes.show', compact('schoolClass'));
    }
}
