<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $student = Auth::user()->student;
        $currentClass = $student?->currentClass();

        if (! $student) {
            abort(403, 'Profil siswa tidak ditemukan.');
        }

        $query = Grade::where('student_id', $student->id)
            ->with(['subject', 'schoolClass', 'academicYear'])
            ->latest();

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $grades = $query->paginate(15)->withQueryString();

        // Calculate average score across all subjects
        $allStudentGrades = Grade::where('student_id', $student->id)->get();
        $averageScore = $allStudentGrades->avg('score');
        $totalAssignmentsGraded = $allStudentGrades->where('type', 'assignment')->count();
        $totalExamsCompleted = $allStudentGrades->where('type', 'exam')->count();

        $subjects = $currentClass ? $currentClass->subjects : collect();

        return view('student.grades.index', compact(
            'grades',
            'averageScore',
            'totalAssignmentsGraded',
            'totalExamsCompleted',
            'subjects'
        ));
    }
}
