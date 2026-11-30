<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebKelasTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_200(): void
    {
        $this->seed();

        foreach (['/', '/profil', '/anggota', '/jadwal', '/pengumuman', '/galeri', '/login'] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $this->seed();

        $user = User::where('email', 'admin@webkelas.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/admin')
            ->assertStatus(200);

        $this->actingAs($user)
            ->get('/admin/members')
            ->assertStatus(200);
    }
}
