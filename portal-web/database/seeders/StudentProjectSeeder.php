<?php

namespace Database\Seeders;

use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class StudentProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Sistem Monitoring Kualitas Air Sungai Barito Berbasis IoT',
                'slug' => 'sistem-monitoring-kualitas-air-sungai-barito',
                'student_name' => 'Ahmad Fauzi',
                'description' => 'Platform pemantauan parameter kualitas air sungai (pH, suhu, dan kekeruhan) secara berkala menggunakan sensor IoT bertenaga surya yang terintegrasi dengan dashboard web Laravel dan database MySQL.',
                'thumbnail' => 'images/proyek-barito.png',
                'project_url' => 'https://github.com/poliban-informatika/monitoring-air-barito',
                'tags' => ['iot', 'laravel', 'mysql'],
            ],
            [
                'title' => 'Dashboard Analitik & Kasir Digital UMKM Sasirangan',
                'slug' => 'dashboard-analitik-kasir-umkm-sasirangan',
                'student_name' => 'Dimas Pratama',
                'description' => 'Aplikasi kasir berbasis web dan rekap analitik penjualan harian bagi pengrajin kain Sasirangan Kalimantan Selatan, dibangun dengan Laravel, Tailwind CSS, Alpine.js, dan MySQL.',
                'thumbnail' => 'images/proyek-sasirangan.png',
                'project_url' => 'https://github.com/poliban-informatika/kasir-umkm-sasirangan',
                'tags' => ['laravel', 'tailwind-css', 'alpinejs', 'mysql'],
            ],
            [
                'title' => 'Sistem Informasi Pemetaan Infrastruktur Jembatan Lahan Rawa',
                'slug' => 'pemodelan-struktur-jembatan-lahan-rawa',
                'student_name' => 'Rina Marlina',
                'description' => 'Aplikasi visualisasi data pemodelan BIM dan pemetaan kondisi struktur jembatan di wilayah lahan rawa menggunakan REST API dan basis data spasial PostgreSQL.',
                'thumbnail' => 'images/proyek-jembatan.png',
                'project_url' => 'https://github.com/poliban-informatika/sistem-jembatan-rawa',
                'tags' => ['bim', 'postgresql', 'rest-api', 'tailwind-css'],
            ],
            [
                'title' => 'Deteksi Dini Penyakit Daun Padi Kalimantan Menggunakan Computer Vision',
                'slug' => 'deteksi-penyakit-daun-padi-computer-vision',
                'student_name' => 'Nadia Putri',
                'description' => 'Model klasifikasi citra daun padi berbasis Python dan Machine Learning untuk membantu petani mengenali gejala hama dan penyakit tanaman secara cepat melalui layanan REST API.',
                'thumbnail' => 'images/fasilitas-lab.jpg',
                'project_url' => 'https://github.com/poliban-informatika/deteksi-daun-padi-ml',
                'tags' => ['python', 'machine-learning', 'rest-api'],
            ],
            [
                'title' => 'Portal Layanan Akademik & Presensi Praktikum Berbasis QR Code',
                'slug' => 'portal-presensi-praktikum-qr-code',
                'student_name' => 'Muhammad Rizky',
                'description' => 'Sistem pencatatan kehadiran praktikum laboratorium Teknik Informatika berbasis pemindaian QR Code dinamis dengan antarmuka responsif dan laporan otomatis per semester.',
                'thumbnail' => 'images/berita-expo.jpg',
                'project_url' => 'https://github.com/poliban-informatika/presensi-lab-qr',
                'tags' => ['laravel', 'tailwind-css', 'alpinejs', 'postgresql'],
            ],
            [
                'title' => 'Aplikasi Mobile Pelaporan & Pemeliharaan Fasilitas Kampus POLIBAN',
                'slug' => 'aplikasi-mobile-pelaporan-fasilitas-kampus',
                'student_name' => 'Siti Aisyah',
                'description' => 'Aplikasi mobile untuk mahasiswa dan dosen dalam melaporkan kerusakan sarana kelas atau laboratorium secara terstruktur, dilengkapi rancangan UI/UX aksesibel dan REST API.',
                'thumbnail' => 'images/sambutan-kampus.jpg',
                'project_url' => 'https://github.com/poliban-informatika/lapor-fasilitas-poliban',
                'tags' => ['mobile-app', 'rest-api', 'uiux'],
            ],
            [
                'title' => 'Sistem Klasifikasi Berita Kampus Berbasis Natural Language Processing',
                'slug' => 'sistem-klasifikasi-berita-kampus-nlp',
                'student_name' => 'Akhmad Rizal',
                'description' => 'Aplikasi web berbasis Laravel dan Python untuk mengelompokkan artikel berita serta pengumuman akademik secara otomatis menggunakan algoritma pemrosesan bahasa alami dan REST API.',
                'thumbnail' => 'images/berita-mou.jpg',
                'project_url' => 'https://github.com/akhmadrizal/klasifikasi-berita-nlp',
                'tags' => ['laravel', 'python', 'machine-learning', 'rest-api'],
            ],
        ];

        $tagIdsBySlug = Tag::pluck('id', 'slug');

        foreach ($projects as $item) {
            $tagSlugs = $item['tags'];
            unset($item['tags']);

            $project = StudentProject::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );

            $tagIds = collect($tagSlugs)
                ->map(fn (string $slug) => $tagIdsBySlug->get($slug))
                ->filter()
                ->values()
                ->all();

            $project->tags()->sync($tagIds);
        }
    }
}
