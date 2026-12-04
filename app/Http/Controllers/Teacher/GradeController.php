<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Grade;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->get();

        $selectedClassSubject = null;
        $studentsGrades = [];

        if ($request->filled('class_subject_id') && preg_match('/^\d+-\d+$/', (string) $request->class_subject_id)) {
            [$classId, $subjectId] = explode('-', (string) $request->class_subject_id);

            $selectedClassSubject = $classSubjects->first(function ($cs) use ($classId, $subjectId) {
                return $cs->class_id == $classId && $cs->subject_id == $subjectId;
            });

            if ($selectedClassSubject) {
                $class = SchoolClass::with('students.user')->find($classId);

                if ($class) {
                    $grades = Grade::where('class_id', $classId)
                        ->where('subject_id', $subjectId)
                        ->get();

                    foreach ($class->students as $student) {
                        $studentGrades = $grades->where('student_id', $student->id);
                        $avgScore = $studentGrades->avg('score');

                        $studentsGrades[] = [
                            'student' => $student,
                            'assignment_count' => $studentGrades->where('type', 'assignment')->count(),
                            'exam_count' => $studentGrades->where('type', 'exam')->count(),
                            'average' => $avgScore !== null ? round($avgScore, 1) : null,
                            'grades' => $studentGrades,
                        ];
                    }
                }
            }
        }

        return view('teacher.grades.index', compact('classSubjects', 'selectedClassSubject', 'studentsGrades'));
    }
}
