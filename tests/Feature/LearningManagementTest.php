<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\Material;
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

class LearningManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $teacherUser;

    protected Teacher $teacher;

    protected User $studentUser;

    protected Student $student;

    protected SchoolClass $schoolClass;

    protected Subject $subject;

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
    }

    public function test_teacher_can_create_assignment(): void
    {
        $response = $this->actingAs($this->teacherUser)->post(route('teacher.assignments.store'), [
            'class_subject_id' => $this->schoolClass->id.'-'.$this->subject->id,
            'title' => 'Tugas Aljabar 1',
            'description' => 'Selesaikan soal nomor 1-5 di buku paket.',
            'due_date' => Carbon::now()->addDays(3)->format('Y-m-d H:i:s'),
            'max_score' => 100,
        ]);

        $response->assertRedirect(route('teacher.assignments.index'));
        $this->assertDatabaseHas('assignments', [
            'title' => 'Tugas Aljabar 1',
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
        ]);
    }

    public function test_disallowed_file_types_are_rejected(): void
    {
        Storage::fake('public');

        $fakeExeFile = UploadedFile::fake()->create('malicious.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($this->teacherUser)->post(route('teacher.materials.store'), [
            'class_subject_id' => $this->schoolClass->id.'-'.$this->subject->id,
            'title' => 'Berkas Berbahaya',
            'material_type' => 'file',
            'file' => $fakeExeFile,
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('materials', ['title' => 'Berkas Berbahaya']);
    }

    public function test_student_can_submit_assignment_and_detects_deadline(): void
    {
        Storage::fake('public');

        $activeAssignment = Assignment::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Tugas Tepat Waktu',
            'description' => 'Soal latihan.',
            'due_date' => Carbon::now()->addDays(2),
            'max_score' => 100,
        ]);

        $response1 = $this->actingAs($this->studentUser)->post(route('student.assignments.submit', $activeAssignment), [
            'notes' => 'Ini jawaban saya tepat waktu.',
        ]);

        $response1->assertSessionHas('success');
        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $activeAssignment->id,
            'student_id' => $this->student->id,
            'status' => 'submitted',
        ]);

        $pastAssignment = Assignment::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Tugas Terlambat',
            'description' => 'Soal latihan yang sudah lewat.',
            'due_date' => Carbon::now()->subDay(),
            'max_score' => 100,
        ]);

        $response2 = $this->actingAs($this->studentUser)->post(route('student.assignments.submit', $pastAssignment), [
            'notes' => 'Maaf terlambat mengumpulkan.',
        ]);

        $response2->assertSessionHas('success');
        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $pastAssignment->id,
            'student_id' => $this->student->id,
            'status' => 'late',
        ]);
    }

    public function test_teacher_can_grade_submission_and_sync_grades_table(): void
    {
        $assignment = Assignment::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Tugas Penilaian',
            'description' => 'Soal tugas.',
            'due_date' => Carbon::now()->addDays(1),
            'max_score' => 100,
        ]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $this->student->id,
            'notes' => 'Lembar jawaban tugas.',
            'submitted_at' => now(),
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($this->teacherUser)->post(route('teacher.submissions.grade', $submission), [
            'score' => 95.5,
            'feedback' => 'Sangat rapi dan penalaran logis tepat.',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'status' => 'graded',
            'score' => 95.5,
            'feedback' => 'Sangat rapi dan penalaran logis tepat.',
        ]);

        $this->assertDatabaseHas('grades', [
            'student_id' => $this->student->id,
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'type' => 'assignment',
            'reference_id' => $assignment->id,
            'score' => 95.5,
        ]);
    }

    public function test_teacher_can_manage_materials_edit_assignments_exams_grades_and_announcements(): void
    {
        Storage::fake('local');

        $pdf = UploadedFile::fake()->create('modul_bab1.pdf', 250, 'application/pdf');
        $this->actingAs($this->teacherUser)->post(route('teacher.materials.store'), [
            'class_subject_id' => $this->schoolClass->id.'-'.$this->subject->id,
            'title' => 'Modul Bab 1',
            'description' => 'Ringkasan materi',
            'material_type' => 'file',
            'file' => $pdf,
        ])->assertRedirect(route('teacher.materials.index'));

        $material = Material::where('title', 'Modul Bab 1')->firstOrFail();
        Storage::disk('local')->assertExists($material->file_path);

        $this->actingAs($this->studentUser)->get(route('student.materials.index'))->assertStatus(200)->assertSee('Modul Bab 1');
        $this->actingAs($this->studentUser)->get(route('student.materials.download', $material))->assertStatus(200);

        $assignment = Assignment::create([
            'class_id' => $this->schoolClass->id,
            'subject_id' => $this->subject->id,
            'teacher_id' => $this->teacher->id,
            'title' => 'Tugas Awal',
            'description' => 'Deskripsi awal.',
            'due_date' => Carbon::now()->addDays(2),
            'max_score' => 100,
        ]);
        $this->actingAs($this->teacherUser)->get(route('teacher.assignments.edit', $assignment))->assertStatus(200);
        $this->actingAs($this->teacherUser)->put(route('teacher.assignments.update', $assignment), [
            'class_subject_id' => $this->schoolClass->id.'-'.$this->subject->id,
            'title' => 'Tugas Diperbarui',
            'description' => 'Deskripsi baru.',
            'due_date' => Carbon::now()->addDays(3)->format('Y-m-d H:i:s'),
            'max_score' => 100,
        ])->assertRedirect(route('teacher.assignments.show', $assignment));

        $this->actingAs($this->teacherUser)->post(route('teacher.exams.store'), [
            'class_subject_id' => $this->schoolClass->id.'-'.$this->subject->id,
            'title' => 'UTS Matematika',
            'start_time' => Carbon::now()->format('Y-m-d H:i:s'),
            'end_time' => Carbon::now()->addDays(1)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
            'is_published' => true,
        ])->assertRedirect();

        $exam = Exam::where('title', 'UTS Matematika')->firstOrFail();
        $this->actingAs($this->teacherUser)->get(route('teacher.exams.edit', $exam))->assertStatus(200);
        $this->actingAs($this->teacherUser)->post(route('teacher.exams.questions.store', $exam), [
            'question_text' => 'Berapa 10 + 10?',
            'points' => 25,
            'options' => ['10', '20', '30', '40'],
            'correct_option' => 1,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('questions', ['exam_id' => $exam->id, 'question_text' => 'Berapa 10 + 10?']);

        $this->actingAs($this->teacherUser)->post(route('teacher.announcements.store'), [
            'class_id' => $this->schoolClass->id,
            'title' => 'Info Kelas X MIPA 1',
            'content' => 'Siapkan buku catatan.',
        ])->assertRedirect(route('teacher.announcements.index'));

        $this->actingAs($this->teacherUser)->get(route('teacher.grades.index', [
            'class_subject_id' => $this->schoolClass->id.'-'.$this->subject->id,
        ]))->assertStatus(200)->assertSee('Siswa Pintar');

        $this->actingAs($this->studentUser)->get(route('student.subjects.index'))->assertStatus(200)->assertSee('Matematika');
        $this->actingAs($this->studentUser)->get(route('student.subjects.show', $this->subject))->assertStatus(200);
        $this->actingAs($this->studentUser)->get(route('profile.show'))->assertStatus(200);
    }
}
