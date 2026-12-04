<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        $classes = SchoolClass::with(['academicYear', 'homeroomTeacher.user'])
            ->withCount(['students', 'subjects'])
            ->latest()
            ->paginate(10);

        $academicYears = AcademicYear::where('is_active', true)->get();
        $teachers = Teacher::with('user')->get();

        return view('admin.classes.index', compact('classes', 'academicYears', 'teachers'));
    }

    public function create(): View
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->latest()->get();
        $teachers = Teacher::with('user')->get();

        return view('admin.classes.create', compact('academicYears', 'teachers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:100'],
            'grade_level' => ['required', 'string', 'max:20'],
            'homeroom_teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        SchoolClass::create($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Kelas baru berhasil dibuat.');
    }

    public function show(SchoolClass $schoolClass): View
    {
        $schoolClass->load([
            'academicYear',
            'homeroomTeacher.user',
            'students.user',
            'classSubjects.subject',
            'classSubjects.teacher.user',
        ]);

        // Get students not yet in this class
        $currentStudentIds = $schoolClass->students->pluck('id')->toArray();
        $availableStudents = Student::with('user')
            ->whereNotIn('id', $currentStudentIds)
            ->get();

        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::with('user')->get();

        return view('admin.classes.show', compact('schoolClass', 'availableStudents', 'subjects', 'teachers'));
    }

    public function edit(SchoolClass $schoolClass): View
    {
        $academicYears = AcademicYear::orderByDesc('is_active')->latest()->get();
        $teachers = Teacher::with('user')->get();

        return view('admin.classes.edit', compact('schoolClass', 'academicYears', 'teachers'));
    }

    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:100'],
            'grade_level' => ['required', 'string', 'max:20'],
            'homeroom_teacher_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $schoolClass->update($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dihapus.');
    }

    public function addStudent(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
        ]);

        if (! $schoolClass->students()->where('students.id', $request->student_id)->exists()) {
            $schoolClass->students()->attach($request->student_id);

            return back()->with('success', 'Siswa berhasil dimasukkan ke kelas.');
        }

        return back()->with('error', 'Siswa sudah terdaftar di kelas ini.');
    }

    public function removeStudent(SchoolClass $schoolClass, Student $student): RedirectResponse
    {
        $schoolClass->students()->detach($student->id);

        return back()->with('success', 'Siswa dikeluarkan dari kelas.');
    }

    public function assignSubject(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
        ]);

        $cs = ClassSubject::updateOrCreate(
            ['class_id' => $schoolClass->id, 'subject_id' => $validated['subject_id']],
            ['teacher_id' => $validated['teacher_id']]
        );

        TeacherAssignment::updateOrCreate(
            [
                'teacher_id' => $validated['teacher_id'],
                'class_subject_id' => $cs->id,
                'academic_year_id' => $schoolClass->academic_year_id,
            ],
            ['notes' => 'Penugasan mata pelajaran '.$cs->subject->name]
        );

        return back()->with('success', 'Mata pelajaran dan guru pengampu berhasil ditetapkan ke kelas.');
    }

    public function removeSubject(SchoolClass $schoolClass, ClassSubject $classSubject): RedirectResponse
    {
        $classSubject->delete();

        return back()->with('success', 'Mata pelajaran dihapus dari kelas.');
    }
}
