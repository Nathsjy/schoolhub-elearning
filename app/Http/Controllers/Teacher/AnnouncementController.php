<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $classIds = ClassSubject::where('teacher_id', $teacher->id)->pluck('class_id')->unique();
        $classes = SchoolClass::whereIn('id', $classIds)->orderBy('name')->get();

        $announcements = Announcement::where('user_id', Auth::id())
            ->with('schoolClass')
            ->latest()
            ->paginate(10);

        return view('teacher.announcements.index', compact('announcements', 'classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = Auth::user()->teacher;
        abort_if(! $teacher, 403, 'Profil guru tidak ditemukan.');

        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $isAllowed = ClassSubject::where('class_id', $validated['class_id'])
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (! $isAllowed) {
            abort(403, 'Anda tidak mengajar pada kelas ini.');
        }

        Announcement::create([
            'user_id' => Auth::id(),
            'class_id' => $validated['class_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_role' => 'student',
            'published_at' => now(),
        ]);

        return redirect()->route('teacher.announcements.index')->with('success', 'Pengumuman kelas berhasil dipublikasikan.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        if ($announcement->user_id != Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $announcement->delete();

        return redirect()->route('teacher.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
