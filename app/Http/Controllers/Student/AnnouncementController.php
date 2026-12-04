<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $student = Auth::user()->student;
        abort_if(! $student, 403, 'Profil siswa tidak ditemukan.');

        $currentClass = $student->currentClass();
        $classId = $currentClass?->id;

        $announcements = Announcement::where(function ($q) {
            $q->where('target_role', 'all')
                ->orWhere('target_role', 'student');
        })
            ->where(function ($q) use ($classId) {
                $q->whereNull('class_id')
                    ->orWhere('class_id', $classId);
            })
            ->with('author')
            ->latest('published_at')
            ->paginate(10);

        return view('student.announcements.index', compact('announcements'));
    }
}
