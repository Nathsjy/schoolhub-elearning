<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
        Role::create(['name' => 'student', 'guard_name' => 'web']);
    }

    public function test_admin_can_login_via_admin_portal_only(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Admin cannot login via standard /login
        $blockedResponse = $this->post('/login', [
            'email' => 'admin@schoolhub.test',
            'password' => 'password',
        ]);
        $blockedResponse->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin CAN login via /admin/login
        $response = $this->post('/admin/login', [
            'email' => 'admin@schoolhub.test',
            'password' => 'password',
        ]);
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_teacher_and_student_cannot_login_via_admin_portal(): void
    {
        $teacher = User::create([
            'name' => 'Teacher Test',
            'email' => 'teacher@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $teacher->assignRole('teacher');

        $student = User::create([
            'name' => 'Student Test',
            'email' => 'student@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $student->assignRole('student');

        $this->post('/admin/login', [
            'email' => 'teacher@schoolhub.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => 'student@schoolhub.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_teacher_is_redirected_to_teacher_dashboard_on_login(): void
    {
        $teacher = User::create([
            'name' => 'Teacher Test',
            'email' => 'teacher@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $teacher->assignRole('teacher');

        $response = $this->post('/login', [
            'email' => 'teacher@schoolhub.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('teacher.dashboard'));
        $this->assertAuthenticatedAs($teacher);
    }

    public function test_student_is_redirected_to_student_dashboard_on_login(): void
    {
        $student = User::create([
            'name' => 'Student Test',
            'email' => 'student@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $student->assignRole('student');

        $response = $this->post('/login', [
            'email' => 'student@schoolhub.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
    }

    public function test_login_validates_empty_wrong_password_and_unregistered_email(): void
    {
        $user = User::create([
            'name' => 'Student Test',
            'email' => 'student@schoolhub.test',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);
        $user->assignRole('student');

        // Empty form
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);

        // Wrong password
        $this->post('/login', [
            'email' => 'student@schoolhub.test',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('email');

        // Unregistered account
        $this->post('/login', [
            'email' => 'unknown@schoolhub.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => false,
        ]);
        $user->assignRole('student');

        $response = $this->post('/login', [
            'email' => 'inactive@schoolhub.test',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_clears_session_and_redirects_by_role(): void
    {
        $student = User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $student->assignRole('student');

        $this->actingAs($student)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/student/dashboard')->assertRedirect(route('login'));

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin)->post('/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_rate_limiting_blocks_excessive_login_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'brute@schoolhub.test',
                'password' => 'wrong',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'brute@schoolhub.test',
            'password' => 'wrong',
        ]);

        $response->assertStatus(429);
    }

    public function test_authenticated_non_admin_cannot_open_admin_login_page(): void
    {
        $student = User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@schoolhub.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $student->assignRole('student');

        $this->actingAs($student)->get('/admin/login')->assertStatus(403);
    }
}
