<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_is_accessible_without_login_and_shows_schoolhub_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Belajar dan Mengajar Lebih Mudah dengan', false);
        $response->assertSee('SchoolHub');
        $response->assertSee('Beranda');
        $response->assertSee('Tentang');
        $response->assertSee('Fitur');
        $response->assertSee(route('login'), false);
        $response->assertSee(route('admin.login'), false);
    }

    public function test_user_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Portal pembelajaran untuk Guru dan Siswa');
    }

    public function test_admin_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('Portal Administrator');
    }
}
