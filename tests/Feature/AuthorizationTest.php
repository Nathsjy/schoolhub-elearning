<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Material;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        Role::create(['name' => 'student', 'guard_name' => 'web']);
    }

    public function test_unauthorized_user_cannot_access_protected_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/teacher/dashboard')->assertRedirect(route('login'));
        $this->get('/student/dashboard')->assertRedirect(route('login'));

        // Student trying to access admin or teacher dashboard
        $studentUser = User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $studentUser->assignRole('student');

        $this->actingAs($studentUser)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($studentUser)->get('/teacher/dashboard')->assertStatus(403);

        // Teacher trying to access admin or student dashboard
        $teacherUser = User::create([
            'name' => 'Guru Test',
            'email' => 'guru@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $teacherUser->assignRole('teacher');

        $this->actingAs($teacherUser)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($teacherUser)->get('/student/dashboard')->assertStatus(403);

        // Admin trying to access teacher or student dashboard
        $adminUser = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $adminUser->assignRole('admin');

        $this->actingAs($adminUser)->get('/teacher/dashboard')->assertStatus(403);
        $this->actingAs($adminUser)->get('/student/dashboard')->assertStatus(403);
    }

    public function test_teacher_can_only_access_assigned_classes(): void
    {
        $year = AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $teacherUser1 = User::create(['name' => 'Guru 1', 'email' => 'guru1@schoolhub.test', 'password' => Hash::make('password')]);
        $teacherUser1->assignRole('teacher');
        $teacher1 = Teacher::create(['user_id' => $teacherUser1->id, 'nip' => '1001', 'gender' => 'L']);

        $teacherUser2 = User::create(['name' => 'Guru 2', 'email' => 'guru2@schoolhub.test', 'password' => Hash::make('password')]);
        $teacherUser2->assignRole('teacher');
        $teacher2 = Teacher::create(['user_id' => $teacherUser2->id, 'nip' => '1002', 'gender' => 'P']);

        $classA = SchoolClass::create(['name' => 'Kelas A', 'grade_level' => '10', 'academic_year_id' => $year->id, 'homeroom_teacher_id' => $teacher1->id]);
        $classB = SchoolClass::create(['name' => 'Kelas B', 'grade_level' => '10', 'academic_year_id' => $year->id, 'homeroom_teacher_id' => $teacher2->id]);

        // Guru 1 can access Class A
        $this->actingAs($teacherUser1)->get(route('teacher.classes.show', $classA))->assertStatus(200);

        // Guru 1 cannot access Class B (which belongs to Guru 2)
        $this->actingAs($teacherUser1)->get(route('teacher.classes.show', $classB))->assertStatus(403);
    }

    public function test_student_can_only_access_their_class_materials(): void
    {
        $year = AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        $teacherUser = User::create(['name' => 'Guru', 'email' => 'guru@schoolhub.test', 'password' => Hash::make('password')]);
        $teacherUser->assignRole('teacher');
        $teacher = Teacher::create(['user_id' => $teacherUser->id, 'nip' => '2001', 'gender' => 'L']);

        $subject = Subject::create(['code' => 'MAT-1', 'name' => 'Matematika']);

        $class1 = SchoolClass::create(['name' => 'Kelas 1', 'grade_level' => '10', 'academic_year_id' => $year->id]);
        $class2 = SchoolClass::create(['name' => 'Kelas 2', 'grade_level' => '10', 'academic_year_id' => $year->id]);

        $studentUser = User::create(['name' => 'Siswa 1', 'email' => 'siswa1@schoolhub.test', 'password' => Hash::make('password')]);
        $studentUser->assignRole('student');
        $student = Student::create(['user_id' => $studentUser->id, 'nis' => '3001', 'gender' => 'L']);
        $student->classes()->attach($class1->id);

        $materialInClass2 = Material::create([
            'class_id' => $class2->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'title' => 'Materi Rahasia Kelas 2',
            'file_type' => 'pdf',
            'file_path' => 'materials/test.pdf',
        ]);

        // Student 1 (in Class 1) should not be able to download Class 2's material
        $this->actingAs($studentUser)
            ->get(route('student.materials.download', $materialInClass2))
            ->assertStatus(403);
    }
}
