<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LearningMonitorController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\AnnouncementController as StudentAnnouncementController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ExamController as StudentExamController;
use App\Http\Controllers\Student\GradeController as StudentGradeController;
use App\Http\Controllers\Student\MaterialController as StudentMaterialController;
use App\Http\Controllers\Student\SubjectController as StudentSubjectController;
use App\Http\Controllers\Teacher\AnnouncementController as TeacherAnnouncementController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\ClassController as TeacherClassController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\ExamController as TeacherExamController;
use App\Http\Controllers\Teacher\GradeController as TeacherGradeController;
use App\Http\Controllers\Teacher\MaterialController as TeacherMaterialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SchoolHub E-Learning
|--------------------------------------------------------------------------
*/

// Public Homepage / Landing Page
Route::get('/', fn () => view('home'))->name('home');

// Guru & Siswa Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');

// Separated Administrator Authentication Routes
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.submit')->middleware('throttle:5,1');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Profile Management (All authenticated roles)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Administrator Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Academic Years
    Route::resource('academic-years', AcademicYearController::class)->except(['create', 'show', 'edit']);
    Route::post('academic-years/{academicYear}/set-active', [AcademicYearController::class, 'setActive'])->name('academic-years.set-active');

    // User Account Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::post('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');

    // Teachers
    Route::resource('teachers', AdminTeacherController::class);

    // Students
    Route::resource('students', AdminStudentController::class);

    // Classes & Class Members
    Route::resource('classes', SchoolClassController::class)->parameters(['classes' => 'schoolClass']);
    Route::post('classes/{schoolClass}/students', [SchoolClassController::class, 'addStudent'])->name('classes.students.add');
    Route::delete('classes/{schoolClass}/students/{student}', [SchoolClassController::class, 'removeStudent'])->name('classes.students.remove');
    Route::post('classes/{schoolClass}/subjects', [SchoolClassController::class, 'assignSubject'])->name('classes.subjects.assign');
    Route::delete('classes/{schoolClass}/subjects/{classSubject}', [SchoolClassController::class, 'removeSubject'])->name('classes.subjects.remove');

    // Subjects
    Route::resource('subjects', AdminSubjectController::class)->except(['create', 'show', 'edit']);

    // Learning Activity Monitoring (Materials, Assignments, Exams, Grades)
    Route::get('/monitoring', [LearningMonitorController::class, 'index'])->name('monitoring.index');

    // Announcements
    Route::resource('announcements', AdminAnnouncementController::class)->except(['create', 'show', 'edit']);
});

/*
|--------------------------------------------------------------------------
| Teacher Routes (plus Indonesian alias /guru/dashboard)
|--------------------------------------------------------------------------
*/
Route::get('/guru/dashboard', fn () => redirect()->route('teacher.dashboard'))
    ->middleware(['auth', 'role:teacher'])
    ->name('guru.dashboard');

Route::prefix('teacher')->name('teacher.')->middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

    // Classes
    Route::get('/classes', [TeacherClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/{schoolClass}', [TeacherClassController::class, 'show'])->name('classes.show');

    // Materials
    Route::resource('materials', TeacherMaterialController::class);
    Route::get('materials/{material}/download', [TeacherMaterialController::class, 'download'])->name('materials.download');

    // Assignments & Submissions
    Route::resource('assignments', TeacherAssignmentController::class);
    Route::get('assignments/{assignment}/attachment', [TeacherAssignmentController::class, 'downloadAttachment'])->name('assignments.attachment');
    Route::post('submissions/{submission}/grade', [TeacherAssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
    Route::get('submissions/{submission}/download', [TeacherAssignmentController::class, 'downloadSubmission'])->name('submissions.download');

    // Online Exams
    Route::resource('exams', TeacherExamController::class);
    Route::post('exams/{exam}/publish', [TeacherExamController::class, 'togglePublish'])->name('exams.publish');
    Route::post('exams/{exam}/questions', [TeacherExamController::class, 'storeQuestion'])->name('exams.questions.store');
    Route::delete('questions/{question}', [TeacherExamController::class, 'destroyQuestion'])->name('questions.destroy');

    // Grades Recap
    Route::get('/grades', [TeacherGradeController::class, 'index'])->name('grades.index');

    // Class Announcements
    Route::get('/announcements', [TeacherAnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [TeacherAnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [TeacherAnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

/*
|--------------------------------------------------------------------------
| Student Routes (plus Indonesian alias /siswa/dashboard)
|--------------------------------------------------------------------------
*/
Route::get('/siswa/dashboard', fn () => redirect()->route('student.dashboard'))
    ->middleware(['auth', 'role:student'])
    ->name('siswa.dashboard');

Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // Subjects
    Route::get('/subjects', [StudentSubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/{subject}', [StudentSubjectController::class, 'show'])->name('subjects.show');

    // Materials
    Route::get('/materials', [StudentMaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material}/download', [StudentMaterialController::class, 'download'])->name('materials.download');

    // Assignments
    Route::get('/assignments', [StudentAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [StudentAssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [StudentAssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('/assignments/{assignment}/attachment', [StudentAssignmentController::class, 'downloadAttachment'])->name('assignments.attachment');
    Route::get('/submissions/{submission}/download', [StudentAssignmentController::class, 'downloadSubmission'])->name('submissions.download');

    // Online Exams
    Route::get('/exams', [StudentExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{exam}', [StudentExamController::class, 'show'])->name('exams.show');
    Route::post('/exams/{exam}/start', [StudentExamController::class, 'start'])->name('exams.start');
    Route::get('/exams/{exam}/take', [StudentExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/save-answer', [StudentExamController::class, 'saveAnswer'])->name('exams.save-answer');
    Route::post('/exams/{exam}/finish', [StudentExamController::class, 'finish'])->name('exams.finish');
    Route::get('/exams/{exam}/result', [StudentExamController::class, 'result'])->name('exams.result');

    // Personal Grades
    Route::get('/grades', [StudentGradeController::class, 'index'])->name('grades.index');

    // Announcements
    Route::get('/announcements', [StudentAnnouncementController::class, 'index'])->name('announcements.index');
});
