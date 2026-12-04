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

class ExamTest extends TestCase
{
    use RefreshDatabase;

    protected User $teacherUser;

    protected Teacher $teacher;

    protected User $studentUser;

    protected Student $student;

    protected SchoolClass $schoolClass;

    protected Subject $subject;

    protected Exam $exam;

    protected Question $q1;

    protected Question $q2;

    protected ExamOption $q1Correct;

    protected ExamOption $q1Wrong;

    protected ExamOption $q2Correct;

    protected ExamOption $q2Wrong;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        Role::create(['name' => 'student', 'guard_name' => 'web']);

        $year = AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $this->teacherUser = User::create(['name' => 'Pak Guru', 'email' => 'guru@schoolhub.test', 'password' => Hash::make('password')]);
        $this->teacherUser->assignRole('teacher');
        $this->teacher = Teacher::create(['user_id' => $this->teacherUser->id, 'nip' => '9901', 'gender' => 'L']);

        $this->subject = Subject::create(['code' => 'MAT-10', 'name' => 'Matematika']);

        $this->schoolClass = SchoolClass::create([
            'name' => 'X MIPA 1',
            'grade_level' => '10',
            'academic_year_id' => $year->id,
            'homeroom_teacher_id' => $this->teacher->id,
        ]);

        ClassSubject::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
        ]);

        $this->studentUser = User::create(['name' => 'Siswa Pintar', 'email' => 'siswa@schoolhub.test', 'password' => Hash::make('password')]);
        $this->studentUser->assignRole('student');
        $this->student = Student::create(['user_id' => $this->studentUser->id, 'nis' => '8801', 'gender' => 'L']);
        $this->student->classes()->attach($this->schoolClass->id);

        // Setup Exam with 2 questions (50 points each)
        $this->exam = Exam::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Ujian Harian Matematika',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addHours(2),
            'duration_minutes' => 60,
            'total_points' => 100.00,
            'is_published' => true,
        ]);

        $this->q1 = Question::create([
            'exam_id' => $this->exam->id,
            'question_text' => 'Berapakah 2 + 2?',
            'points' => 50,
            'question_order' => 1,
        ]);
        $this->q1Correct = ExamOption::create(['question_id' => $this->q1->id, 'option_label' => 'A', 'option_text' => '4', 'is_correct' => true]);
        $this->q1Wrong = ExamOption::create(['question_id' => $this->q1->id, 'option_label' => 'B', 'option_text' => '5', 'is_correct' => false]);

        $this->q2 = Question::create([
            'exam_id' => $this->exam->id,
            'question_text' => 'Berapakah 5 x 5?',
            'points' => 50,
            'question_order' => 2,
        ]);
        $this->q2Correct = ExamOption::create(['question_id' => $this->q2->id, 'option_label' => 'A', 'option_text' => '25', 'is_correct' => true]);
        $this->q2Wrong = ExamOption::create(['question_id' => $this->q2->id, 'option_label' => 'B', 'option_text' => '20', 'is_correct' => false]);
    }

    public function test_student_can_start_exam_and_creates_attempt(): void
    {
        $response = $this->actingAs($this->studentUser)->post(route('student.exams.start', $this->exam));

        $response->assertRedirect(route('student.exams.take', $this->exam));

        $this->assertDatabaseHas('exam_attempts', [
            'exam_id' => $this->exam->id,
            'student_id' => $this->student->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_exam_score_is_calculated_accurately(): void
    {
        // Student starts exam
        $this->actingAs($this->studentUser)->post(route('student.exams.start', $this->exam));

        // Submit: Question 1 Correct (4), Question 2 Wrong (20)
        $response = $this->actingAs($this->studentUser)->post(route('student.exams.finish', $this->exam), [
            'answers' => [
                $this->q1->id => $this->q1Correct->id,
                $this->q2->id => $this->q2Wrong->id,
            ],
        ]);

        $response->assertRedirect(route('student.exams.result', $this->exam));

        // Total score should be 50.00 (1 correct out of 2)
        $this->assertDatabaseHas('exam_attempts', [
            'exam_id' => $this->exam->id,
            'student_id' => $this->student->id,
            'score' => 50.00,
            'total_correct' => 1,
            'status' => 'completed',
        ]);

        // Sync to grades table
        $this->assertDatabaseHas('grades', [
            'student_id' => $this->student->id,
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'type' => 'exam',
            'reference_id' => $this->exam->id,
            'score' => 50.00,
        ]);
    }

    public function test_student_cannot_start_expired_exam(): void
    {
        $expiredExam = Exam::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Ujian Kedaluwarsa',
            'start_time' => Carbon::now()->subDays(3),
            'end_time' => Carbon::now()->subDays(1),
            'duration_minutes' => 60,
            'total_points' => 100.00,
            'is_published' => true,
        ]);

        $response = $this->actingAs($this->studentUser)->post(route('student.exams.start', $expiredExam));

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('exam_attempts', [
            'exam_id' => $expiredExam->id,
            'student_id' => $this->student->id,
        ]);
    }
}
