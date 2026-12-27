<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_public_routes_return_success(): void
    {
        $routes = [
            '/',
            '/berita',
            '/berita/poliban-gelar-innovation-career-expo-2026',
            '/pengumuman',
            '/pengumuman/jadwal-registrasi-ulang-semester-genap-2026-2027',
            '/portofolio',
            '/portofolio?page=2',
            '/portofolio?tags[]=laravel',
            '/portofolio?q=Barito&tags[]=iot&tags[]=laravel',
            '/portofolio/sistem-monitoring-kualitas-air-sungai-barito',
            '/admin/login',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_portfolio_search_tag_filter_pagination_and_empty_states(): void
    {
        // Halaman 1 (6 item) dan halaman 2 (item ke-7)
        $page1 = $this->get('/portofolio');
        $page1->assertOk()->assertSee('7 proyek ditemukan');

        $page2 = $this->get('/portofolio?page=2');
        $page2->assertOk()->assertSee('Sistem Monitoring Kualitas Air Sungai Barito Berbasis IoT');

        // Pencarian berdasarkan judul
        $search = $this->get('/portofolio?q=Sasirangan');
        $search->assertOk()
            ->assertSee('Dashboard Analitik &amp; Kasir Digital UMKM Sasirangan', false)
            ->assertDontSee('Sistem Monitoring Kualitas Air Sungai Barito Berbasis IoT');

        // Filter multi-tag
        $filtered = $this->get('/portofolio?tags[]=iot&tags[]=laravel');
        $filtered->assertOk()
            ->assertSee('Sistem Monitoring Kualitas Air Sungai Barito Berbasis IoT')
            ->assertDontSee('Sistem Informasi Pemetaan Infrastruktur Jembatan Lahan Rawa');

        // Empty state saat filter tidak menemukan hasil
        $emptyFilter = $this->get('/portofolio?q=tidak-ada-proyek-seperti-ini');
        $emptyFilter->assertOk()->assertSee('Proyek tidak ditemukan');

        // Empty state saat tabel student_projects kosong
        StudentProject::query()->delete();
        $emptyDb = $this->get('/portofolio');
        $emptyDb->assertOk()->assertSee('Belum ada proyek mahasiswa');
    }
}
