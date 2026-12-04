<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamOption;
use App\Models\Question;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ResponsiveMarkupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        Role::create(['name' => 'student', 'guard_name' => 'web']);
    }

    public function test_public_and_auth_pages_have_responsive_viewport_and_navigation_controls(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
        $home->assertSee('mobileMenuOpen', false);
        $home->assertSee('md:hidden', false);
        $home->assertSee('lg:grid-cols-12', false);

        $login = $this->get('/login');
        $login->assertStatus(200);
        $login->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
        $login->assertSee('max-w-md', false);

        $adminLogin = $this->get('/admin/login');
        $adminLogin->assertStatus(200);
        $adminLogin->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
        $adminLogin->assertSee('max-w-md', false);
    }

    public function test_dashboard_and_core_pages_render_responsive_drawer_and_table_wrappers(): void
    {
        $year = AcademicYear::create(['name' => '2025/2026', 'semester' => 'Ganjil', 'is_active' => true]);
        $subject = Subject::create(['code' => 'MAT-10', 'name' => 'Matematika']);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@schoolhub.test', 'password' => Hash::make('password')]);
        $admin->assignRole('admin');

        $teacherUser = User::create(['name' => 'Guru', 'email' => 'guru@schoolhub.test', 'password' => Hash::make('password')]);
        $teacherUser->assignRole('teacher');
        $teacher = Teacher::create(['user_id' => $teacherUser->id, 'nip' => '1001', 'gender' => 'L']);

        $class = SchoolClass::create(['name' => 'X MIPA 1', 'grade_level' => '10', 'academic_year_id' => $year->id, 'homeroom_teacher_id' => $teacher->id]);
        ClassSubject::create(['class_id' => $class->id, 'subject_id' => $subject->id, 'teacher_id' => $teacher->id]);

        $studentUser = User::create(['name' => 'Siswa', 'email' => 'siswa@schoolhub.test', 'password' => Hash::make('password')]);
        $studentUser->assignRole('student');
        $student = Student::create(['user_id' => $studentUser->id, 'nis' => '2001', 'gender' => 'L']);
        $student->classes()->attach($class->id);

        $exam = Exam::create([
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'title' => 'Ujian Responsif',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addHours(2),
            'duration_minutes' => 60,
            'is_published' => true,
        ]);
        $q = Question::create(['exam_id' => $exam->id, 'question_text' => '1+1?', 'points' => 100, 'question_order' => 1]);
        ExamOption::create(['question_id' => $q->id, 'option_label' => 'A', 'option_text' => '2', 'is_correct' => true]);

        // Admin pages
        foreach (['admin.dashboard', 'admin.users.index', 'admin.teachers.index', 'admin.students.index', 'admin.classes.index', 'admin.subjects.index', 'admin.monitoring.index', 'admin.announcements.index'] as $routeName) {
            $resp = $this->actingAs($admin)->get(route($routeName));
            $resp->assertStatus(200);
            $resp->assertSee('sidebarOpen', false);
        }

        // Teacher pages
        foreach (['teacher.dashboard', 'teacher.classes.index', 'teacher.materials.index', 'teacher.assignments.index', 'teacher.exams.index', 'teacher.grades.index', 'teacher.announcements.index'] as $routeName) {
            $resp = $this->actingAs($teacherUser)->get(route($routeName));
            $resp->assertStatus(200);
            $resp->assertSee('sidebarOpen', false);
        }

        // Student pages & live exam view
        foreach (['student.dashboard', 'student.subjects.index', 'student.materials.index', 'student.assignments.index', 'student.exams.index', 'student.grades.index', 'student.announcements.index'] as $routeName) {
            $resp = $this->actingAs($studentUser)->get(route($routeName));
            $resp->assertStatus(200);
            $resp->assertSee('sidebarOpen', false);
        }

        // Start & inspect live exam taking responsive header
        $this->actingAs($studentUser)->post(route('student.exams.start', $exam));
        $take = $this->actingAs($studentUser)->get(route('student.exams.take', $exam));
        $take->assertStatus(200);
        $take->assertSee('flex-wrap', false);
        $take->assertSee('min-w-0', false);
    }
}
