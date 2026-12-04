<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $student = Auth::user()->student;

        if (! $student) {
            abort(403, 'Profil siswa belum terhubung dengan akun Anda.');
        }

        $currentClass = $student->currentClass();
        $classId = $currentClass?->id;

        // Total subjects in student's class
        $totalSubjects = $currentClass ? $currentClass->subjects()->count() : 0;

        // Assignments for this class
        $classAssignments = $classId
            ? Assignment::where('class_id', $classId)->with('subject')->get()
            : collect();

        $mySubmissions = Submission::where('student_id', $student->id)->get()->keyBy('assignment_id');

        $pendingAssignmentsCount = 0;
        $submittedAssignmentsCount = 0;

        foreach ($classAssignments as $asg) {
            if ($mySubmissions->has($asg->id)) {
                $submittedAssignmentsCount++;
            } else {
                $pendingAssignmentsCount++;
            }
        }

        // Active / upcoming exams
        $upcomingExams = $classId
            ? Exam::where('class_id', $classId)
                ->where('is_published', true)
                ->where('end_time', '>=', now())
                ->with('subject')
                ->take(3)
                ->get()
            : collect();

        // Recent grades
        $recentGrades = Grade::where('student_id', $student->id)
            ->with(['subject', 'schoolClass'])
            ->latest()
            ->take(5)
            ->get();

        // Announcements (All or Student role or student's class)
        $announcements = Announcement::where(function ($q) {
            $q->where('target_role', 'all')
                ->orWhere('target_role', 'student');
        })
            ->where(function ($q) use ($classId) {
                $q->whereNull('class_id')
                    ->orWhere('class_id', $classId);
            })
            ->with('author')
            ->latest()
            ->take(4)
            ->get();

        return view('student.dashboard', compact(
            'student',
            'currentClass',
            'totalSubjects',
            'pendingAssignmentsCount',
            'submittedAssignmentsCount',
            'classAssignments',
            'mySubmissions',
            'upcomingExams',
            'recentGrades',
            'announcements'
        ));
    }
}
