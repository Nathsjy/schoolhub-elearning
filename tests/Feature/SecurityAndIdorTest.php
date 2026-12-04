<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamOption;
use App\Models\Grade;
use App\Models\Question;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SecurityAndIdorTest extends TestCase
{
    use RefreshDatabase;

    protected AcademicYear $year;

    protected User $teacherUserA;

    protected Teacher $teacherA;

    protected User $teacherUserB;

    protected Teacher $teacherB;

    protected User $studentUserA;

    protected Student $studentA;

    protected User $studentUserB;

    protected Student $studentB;

    protected SchoolClass $classA;

    protected SchoolClass $classB;

    protected Subject $subject;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        Role::create(['name' => 'student', 'guard_name' => 'web']);

        $this->year = AcademicYear::create(['name' => '2025/2026', 'semester' => 'Ganjil', 'is_active' => true]);
        $this->subject = Subject::create(['code' => 'FIS-10', 'name' => 'Fisika']);

        $this->teacherUserA = User::create(['name' => 'Guru A', 'email' => 'gurua@schoolhub.test', 'password' => Hash::make('password')]);
        $this->teacherUserA->assignRole('teacher');
        $this->teacherA = Teacher::create(['user_id' => $this->teacherUserA->id, 'nip' => '1111', 'gender' => 'L']);

        $this->teacherUserB = User::create(['name' => 'Guru B', 'email' => 'gurub@schoolhub.test', 'password' => Hash::make('password')]);
        $this->teacherUserB->assignRole('teacher');
        $this->teacherB = Teacher::create(['user_id' => $this->teacherUserB->id, 'nip' => '2222', 'gender' => 'P']);

        $this->classA = SchoolClass::create(['name' => 'Kelas A', 'grade_level' => '10', 'academic_year_id' => $this->year->id, 'homeroom_teacher_id' => $this->teacherA->id]);
        $this->classB = SchoolClass::create(['name' => 'Kelas B', 'grade_level' => '10', 'academic_year_id' => $this->year->id, 'homeroom_teacher_id' => $this->teacherB->id]);

        ClassSubject::create(['class_id' => $this->classA->id, 'subject_id' => $this->subject->id, 'teacher_id' => $this->teacherA->id]);
        ClassSubject::create(['class_id' => $this->classB->id, 'subject_id' => $this->subject->id, 'teacher_id' => $this->teacherB->id]);

        $this->studentUserA = User::create(['name' => 'Siswa A', 'email' => 'siswaa@schoolhub.test', 'password' => Hash::make('password')]);
        $this->studentUserA->assignRole('student');
        $this->studentA = Student::create(['user_id' => $this->studentUserA->id, 'nis' => '1001', 'gender' => 'L']);
        $this->studentA->classes()->attach($this->classA->id);

        $this->studentUserB = User::create(['name' => 'Siswa B', 'email' => 'siswab@schoolhub.test', 'password' => Hash::make('password')]);
        $this->studentUserB->assignRole('student');
        $this->studentB = Student::create(['user_id' => $this->studentUserB->id, 'nis' => '1002', 'gender' => 'P']);
        $this->studentB->classes()->attach($this->classB->id);
    }

    public function test_teacher_cannot_create_or_modify_content_in_another_teachers_class(): void
    {
        // Teacher B tries to create assignment in Teacher A's class
        $this->actingAs($this->teacherUserB)->post(route('teacher.assignments.store'), [
            'class_subject_id' => $this->classA->id.'-'.$this->subject->id,
            'title' => 'IDOR Tugas',
            'description' => 'Percobaan penyusupan kelas.',
            'due_date' => Carbon::now()->addDays(2)->format('Y-m-d H:i:s'),
            'max_score' => 100,
        ])->assertStatus(403);

        // Teacher B tries to create exam in Teacher A's class
        $this->actingAs($this->teacherUserB)->post(route('teacher.exams.store'), [
            'class_subject_id' => $this->classA->id.'-'.$this->subject->id,
            'title' => 'IDOR Ujian',
            'start_time' => Carbon::now()->format('Y-m-d H:i:s'),
            'end_time' => Carbon::now()->addHours(2)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ])->assertStatus(403);

        // Teacher A creates assignment, Teacher B tries to view/delete it
        $assignmentA = Assignment::create([
            'class_id' => $this->classA->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacherA->id,
            'title' => 'Tugas Kelas A',
            'description' => 'Soal resmi.',
            'due_date' => Carbon::now()->addDays(2),
            'max_score' => 100,
        ]);

        $this->actingAs($this->teacherUserB)->get(route('teacher.assignments.show', $assignmentA))->assertStatus(403);
        $this->actingAs($this->teacherUserB)->delete(route('teacher.assignments.destroy', $assignmentA))->assertStatus(403);
    }

    public function test_student_cannot_access_other_students_submissions_or_grades(): void
    {
        Storage::fake('local');

        $assignmentA = Assignment::create([
            'class_id' => $this->classA->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacherA->id,
            'title' => 'Tugas Privat Kelas A',
            'description' => 'Deskripsi.',
            'due_date' => Carbon::now()->addDays(2),
            'max_score' => 100,
        ]);

        $file = UploadedFile::fake()->create('jawaban_rahasia.pdf', 100, 'application/pdf');
        $this->actingAs($this->studentUserA)->post(route('student.assignments.submit', $assignmentA), [
            'notes' => 'Jawaban Rahasia Siswa A',
            'file' => $file,
        ])->assertSessionHas('success');

        $submissionA = Submission::where('student_id', $this->studentA->id)->firstOrFail();

        // Confirm stored in private local disk, NOT public disk
        Storage::disk('local')->assertExists($submissionA->file_path);

        // Student B tries to download Student A's submission -> 403
        $this->actingAs($this->studentUserB)->get(route('student.submissions.download', $submissionA))->assertStatus(403);

        // Student B tries to view Student A's grade in /student/grades
        Grade::create([
            'student_id' => $this->studentA->id,
            'class_id' => $this->classA->id,
            'subject_id' => $this->subject->id,
            'academic_year_id' => $this->year->id,
            'type' => 'assignment',
            'reference_id' => $assignmentA->id,
            'score' => 98.5,
            'notes' => 'Nilai Rahasia Siswa A',
        ]);

        $response = $this->actingAs($this->studentUserB)->get(route('student.grades.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Nilai Rahasia Siswa A');
        $response->assertDontSee('98.5');
    }

    public function test_student_cannot_inject_questions_from_another_exam(): void
    {
        $examA = Exam::create([
            'class_id' => $this->classA->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacherA->id,
            'title' => 'Ujian A',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addHours(2),
            'duration_minutes' => 60,
            'is_published' => true,
        ]);
        $qA = Question::create(['exam_id' => $examA->id, 'question_text' => 'Soal A', 'points' => 100, 'question_order' => 1]);
        ExamOption::create(['question_id' => $qA->id, 'option_label' => 'A', 'option_text' => 'Benar A', 'is_correct' => true]);

        $examB = Exam::create([
            'class_id' => $this->classB->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacherB->id,
            'title' => 'Ujian B',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addHours(2),
            'duration_minutes' => 60,
            'is_published' => true,
        ]);
        $qB = Question::create(['exam_id' => $examB->id, 'question_text' => 'Soal B', 'points' => 100, 'question_order' => 1]);
        $optB = ExamOption::create(['question_id' => $qB->id, 'option_label' => 'A', 'option_text' => 'Benar B', 'is_correct' => true]);

        // Student A starts Exam A
        $this->actingAs($this->studentUserA)->post(route('student.exams.start', $examA));

        // Student A tries to save answer using Question B's ID
        $this->actingAs($this->studentUserA)->postJson(route('student.exams.save-answer', $examA), [
            'question_id' => $qB->id,
            'option_id' => $optB->id,
        ])->assertStatus(422);
    }

    public function test_role_manipulation_and_mass_assignment_are_prevented(): void
    {
        // Student tries to elevate own role via profile update request
        $this->actingAs($this->studentUserA)->post(route('profile.update'), [
            'phone' => '081200001111',
            'role' => 'admin',
            'roles' => ['admin'],
            'is_active' => false,
        ])->assertSessionHas('success');

        $freshUser = $this->studentUserA->fresh();
        $this->assertFalse($freshUser->hasRole('admin'));
        $this->assertTrue($freshUser->hasRole('student'));
        $this->assertTrue($freshUser->is_active);
    }

    public function test_xss_and_sql_injection_payloads_are_safely_handled(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'secadmin@schoolhub.test', 'password' => Hash::make('password')]);
        $admin->assignRole('admin');

        // XSS payload in announcement
        Announcement::create([
            'user_id' => $admin->id,
            'title' => '<script>alert("XSS")</script> Info Penting',
            'content' => '<img src=x onerror=alert(1)>',
            'target_role' => 'all',
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->studentUserA)->get(route('student.announcements.index'));
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("XSS")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;', false);

        // SQL injection attempt in search query & login
        $this->actingAs($admin)->get(route('admin.students.index', ['search' => "' OR '1'='1'; DROP TABLE users; --"]))
            ->assertStatus(200);
        $this->assertDatabaseHas('users', ['email' => 'secadmin@schoolhub.test']);

        auth()->logout();

        $this->post('/login', [
            'email' => "' OR 1=1 --@schoolhub.test",
            'password' => "' OR '1'='1",
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_malformed_class_subject_id_returns_validation_error_not_500(): void
    {
        $this->actingAs($this->teacherUserA)->post(route('teacher.assignments.store'), [
            'class_subject_id' => 'invalid-format-abc',
            'title' => 'Tugas',
            'description' => 'Desc',
            'due_date' => Carbon::now()->addDays(2)->format('Y-m-d H:i:s'),
            'max_score' => 100,
        ])->assertSessionHasErrors('class_subject_id');

        $this->actingAs($this->teacherUserA)->get(route('teacher.grades.index', ['class_subject_id' => 'malformed']))
            ->assertStatus(200);
    }
}
