<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Lihat Jadwal Kelas');
        $response->assertSee('Direktori Anggota');
    }

    public function test_public_pages_use_the_joyful_surface_system(): void
    {
        foreach (['/profil', '/anggota', '/jadwal', '/pengumuman', '/galeri'] as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('joyful-surface', false);
        }
    }

    public function test_public_layout_exposes_accessible_motion_states(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('page-enter', false);
        $response->assertSee('mobile-menu-enter', false);
        $response->assertSee('aria-expanded="false"', false);
        $response->assertSee("setAttribute('aria-expanded', String(!isOpen))", false);
    }

    public function test_gallery_lightbox_is_accessible(): void
    {
        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertSee('role="dialog"', false);
        $response->assertSee('aria-modal="true"', false);
        $response->assertSee('aria-label="Tutup pratinjau gambar"', false);
    }
}
