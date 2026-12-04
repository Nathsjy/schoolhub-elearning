<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalClasses = SchoolClass::count();
        $totalSubjects = Subject::count();

        $activeAcademicYear = AcademicYear::where('is_active', true)->first();

        // Data for student distribution per class
        $classesWithCount = SchoolClass::withCount('students')->get();
        $classLabels = $classesWithCount->pluck('name')->toArray();
        $classStudentCounts = $classesWithCount->pluck('students_count')->toArray();

        // Recent announcements
        $recentAnnouncements = Announcement::with('author')
            ->latest()
            ->take(5)
            ->get();

        // Recent users
        $recentUsers = User::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'activeAcademicYear',
            'classLabels',
            'classStudentCounts',
            'recentAnnouncements',
            'recentUsers'
        ));
    }
}
