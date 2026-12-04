<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        Role::create(['name' => 'student', 'guard_name' => 'web']);

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_access_dashboard_and_monitoring_pages(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.monitoring.index'))->assertStatus(200);
    }

    public function test_admin_can_manage_academic_years(): void
    {
        $this->actingAs($this->admin)->post(route('admin.academic-years.store'), [
            'name' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ])->assertRedirect(route('admin.academic-years.index'));

        $year = AcademicYear::where('name', '2026/2027')->first();
        $this->assertNotNull($year);
        $this->assertTrue($year->is_active);

        // Update academic year
        $this->actingAs($this->admin)->put(route('admin.academic-years.update', $year), [
            'name' => '2026/2027 Revisi',
            'semester' => 'Genap',
        ])->assertRedirect(route('admin.academic-years.index'));

        $this->assertDatabaseHas('academic_years', [
            'id' => $year->id,
            'name' => '2026/2027 Revisi',
            'semester' => 'Genap',
        ]);

        // Cannot delete active academic year
        $this->actingAs($this->admin)->delete(route('admin.academic-years.destroy', $year))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('academic_years', ['id' => $year->id]);
    }

    public function test_admin_can_manage_teachers_students_classes_and_subjects(): void
    {
        $year = AcademicYear::create([
            'name' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        // Create Teacher
        $this->actingAs($this->admin)->post(route('admin.teachers.store'), [
            'name' => 'Guru Baru',
            'email' => 'gurubaru@schoolhub.test',
            'password' => 'password123',
            'nip' => '199901012020011001',
            'gender' => 'L',
            'qualification' => 'S.Pd',
        ])->assertRedirect(route('admin.teachers.index'));

        $teacher = Teacher::where('nip', '199901012020011001')->firstOrFail();

        // Create Subject
        $this->actingAs($this->admin)->post(route('admin.subjects.store'), [
            'code' => 'KIM-10',
            'name' => 'Kimia Dasar',
            'description' => 'Dasar ilmu kimia.',
        ])->assertRedirect(route('admin.subjects.index'));

        $subject = Subject::where('code', 'KIM-10')->firstOrFail();

        // Create Class
        $this->actingAs($this->admin)->post(route('admin.classes.store'), [
            'academic_year_id' => $year->id,
            'name' => 'X MIPA 2',
            'grade_level' => '10',
            'homeroom_teacher_id' => $teacher->id,
        ])->assertRedirect(route('admin.classes.index'));

        $class = SchoolClass::where('name', 'X MIPA 2')->firstOrFail();

        // Create Student assigned to Class
        $this->actingAs($this->admin)->post(route('admin.students.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@schoolhub.test',
            'password' => 'password123',
            'nis' => '20259999',
            'gender' => 'P',
            'class_id' => $class->id,
        ])->assertRedirect(route('admin.students.index'));

        $student = Student::where('nis', '20259999')->firstOrFail();

        // Assign Subject & Teacher to Class
        $this->actingAs($this->admin)->post(route('admin.classes.subjects.assign', $class), [
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('class_subjects', [
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
        ]);

        // View class detail & edit page
        $this->actingAs($this->admin)->get(route('admin.classes.show', $class))
            ->assertStatus(200)
            ->assertSee('Siswa Baru')
            ->assertSee('Kimia Dasar');
        $this->actingAs($this->admin)->get(route('admin.classes.edit', $class))
            ->assertStatus(200)
            ->assertSee('X MIPA 2');
    }

    public function test_admin_can_manage_users_and_announcements(): void
    {
        $studentUser = User::create([
            'name' => 'Siswa Uji',
            'email' => 'siswauji@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $studentUser->assignRole('student');

        // Toggle active status
        $this->actingAs($this->admin)->post(route('admin.users.toggle-active', $studentUser))
            ->assertSessionHas('success');
        $this->assertFalse($studentUser->fresh()->is_active);

        // Cannot deactivate self
        $this->actingAs($this->admin)->post(route('admin.users.toggle-active', $this->admin))
            ->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);

        // Reset password
        $this->actingAs($this->admin)->post(route('admin.users.reset-password', $studentUser), [
            'new_password' => 'newsecret123',
        ])->assertSessionHas('success');
        $this->assertTrue(Hash::check('newsecret123', $studentUser->fresh()->password));

        // Announcements create & update
        $this->actingAs($this->admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Libur',
            'content' => 'Sekolah libur nasional.',
            'target_role' => 'all',
        ])->assertRedirect(route('admin.announcements.index'));

        $ann = Announcement::where('title', 'Pengumuman Libur')->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.announcements.update', $ann), [
            'title' => 'Pengumuman Libur Diperbarui',
            'content' => 'Sekolah libur 2 hari.',
            'target_role' => 'student',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'id' => $ann->id,
            'title' => 'Pengumuman Libur Diperbarui',
            'target_role' => 'student',
        ]);
    }
}
