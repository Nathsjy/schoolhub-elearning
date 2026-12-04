<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user()->teacher;

        if (! $teacher) {
            abort(403, 'Profil tenaga pengajar belum terhubung.');
        }

        // Classes taught by teacher
        $classIds = ClassSubject::where('teacher_id', $teacher->id)->pluck('class_id')->unique();
        $totalClasses = $classIds->count();

        // Total unique students in those classes
        $totalStudents = Student::whereHas('classes', function ($q) use ($classIds) {
            $q->whereIn('classes.id', $classIds);
        })->count();

        // Active assignments
        $activeAssignments = Assignment::where('teacher_id', $teacher->id)
            ->where('due_date', '>=', now())
            ->count();

        // Ungraded submissions
        $ungradedSubmissionsCount = Submission::whereHas('assignment', function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })->whereIn('status', ['submitted', 'late'])->count();

        // Recent student submissions needing attention
        $recentSubmissions = Submission::with(['assignment.schoolClass', 'assignment.subject', 'student.user'])
            ->whereHas('assignment', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->latest('submitted_at')
            ->take(6)
            ->get();

        // Teacher's classes with subjects
        $myClasses = SchoolClass::whereIn('id', $classIds)
            ->with(['academicYear', 'subjects' => function ($q) use ($teacher) {
                $q->wherePivot('teacher_id', $teacher->id);
            }])
            ->withCount('students')
            ->get();

        // Active exams
        $activeExams = Exam::where('teacher_id', $teacher->id)
            ->where('is_published', true)
            ->where('end_time', '>=', now())
            ->count();

        return view('teacher.dashboard', compact(
            'teacher',
            'totalClasses',
            'totalStudents',
            'activeAssignments',
            'ungradedSubmissionsCount',
            'recentSubmissions',
            'myClasses',
            'activeExams'
        ));
    }
}
