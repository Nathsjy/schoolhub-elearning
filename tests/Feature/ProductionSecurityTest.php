<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductionSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_applied_to_web_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
            ->assertHeader('X-XSS-Protection', '0')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_hsts_header_is_added_on_https_requests_and_trusted_proxy_works(): void
    {
        config(['trustedproxy.proxies' => '172.16.0.0/12']);

        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '172.18.0.5',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.42',
            'HTTP_X_FORWARDED_HOST' => 'elearning.example.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])->get('/');

        $response->assertStatus(200)
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_untrusted_proxy_cannot_spoof_https_header(): void
    {
        config(['trustedproxy.proxies' => '172.16.0.0/12']);

        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '198.51.100.25',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '127.0.0.1',
        ])->get('/');

        $response->assertStatus(200)
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_demo_quick_login_helpers_are_hidden_outside_local_environment(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertDontSee('setEmail(')
            ->assertDontSee('guru1@schoolhub.test')
            ->assertDontSee('siswa1@schoolhub.test');

        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertDontSee('fillAdmin(')
            ->assertDontSee('admin@schoolhub.test');
    }

    public function test_production_seeder_creates_roles_and_academic_year_without_demo_users(): void
    {
        $this->seed(ProductionSeeder::class);

        $this->assertTrue(Role::where('name', 'admin')->exists());
        $this->assertTrue(Role::where('name', 'teacher')->exists());
        $this->assertTrue(Role::where('name', 'student')->exists());
        $this->assertSame(1, AcademicYear::where('is_active', true)->count());
        $this->assertSame(0, User::count());
    }

    public function test_create_admin_command_validates_password_strength_and_creates_admin(): void
    {
        $this->artisan('schoolhub:create-admin', [
            '--name' => 'Admin Prod',
            '--email' => 'admin.prod@schoolhub.id',
            '--password' => 'weak123',
        ])->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'admin.prod@schoolhub.id']);

        $this->artisan('schoolhub:create-admin', [
            '--name' => 'Admin Prod',
            '--email' => 'admin.prod@schoolhub.id',
            '--password' => 'SuperStrongPass!2026',
        ])->assertExitCode(0);

        $admin = User::where('email', 'admin.prod@schoolhub.id')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->is_active);
        $this->assertTrue($admin->hasRole('admin'));
    }
}
