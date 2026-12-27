<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Data contoh terstruktur sementara untuk halaman publik Portal POLIBAN.
 * Digunakan sebelum tahap migrasi database MySQL lokal & PostgreSQL Supabase.
 */
class SamplePortalData
{
    public static function news(): array
    {
        return [
            [
                'title' => 'POLIBAN Gelar Innovation & Career Expo 2026 Bersama Mitra Industri',
                'slug' => 'poliban-gelar-innovation-career-expo-2026',
                'date' => '18 Desember 2026',
                'category' => 'Kegiatan Akademik',
                'image' => 'images/berita-expo.jpg',
                'alt' => 'Innovation and Career Expo POLIBAN',
                'excerpt' => 'Pameran karya tugas akhir mahasiswa dan bursa kerja terpadu diikuti lebih dari 30 perusahaan mitra regional dan nasional.',
                'content' => [
                    'Politeknik Negeri Banjarmasin (POLIBAN) kembali menyelenggarakan Innovation & Career Expo 2026 di Gedung Serbaguna kampus Kayu Tangi. Kegiatan ini menjadi ruang temu antara inovator muda POLIBAN dengan mitra industri dari sektor teknologi informasi, konstruksi, manufaktur, serta perbankan.',
                    'Lebih dari 45 prototipe karya tugas akhir mahasiswa ditampilkan, mulai dari sistem monitoring lingkungan berbasis IoT, dashboard analitik untuk UMKM lokal, hingga permodelan infrastruktur lahan rawa.',
                    'Selain pameran karya, lebih dari 30 perusahaan mitra turut membuka sesi rekrutmen langsung, wawancara kerja, dan sosialisasi program magang industri bersertifikat untuk mahasiswa semester akhir.',
                ],
            ],
            [
                'title' => 'Perkuat Sinergi Vokasi, POLIBAN Teken MoU dengan Lima Mitra Strategis',
                'slug' => 'poliban-teken-mou-lima-mitra-strategis',
                'date' => '12 Desember 2026',
                'category' => 'Kerja Sama',
                'image' => 'images/berita-mou.jpg',
                'alt' => 'Penandatanganan MoU Kerjasama Industri POLIBAN',
                'excerpt' => 'Kerja sama mencakup program magang industri terstruktur, penyelarasan kurikulum, serta rekrutmen lulusan.',
                'content' => [
                    'Dalam rangka memperkuat keterkaitan pendidikan vokasi dengan kebutuhan dunia kerja, Politeknik Negeri Banjarmasin menandatangani nota kesepahaman (MoU) bersama lima perusahaan mitra strategis.',
                    'Ruang lingkup kerja sama meliputi penyusunan kurikulum berbasis industri, pengiriman praktisi mengajar ke kelas dan laboratorium, pelaksanaan magang terstruktur satu semester, serta uji kompetensi lulusan.',
                    'Pimpinan institusi berharap kolaborasi berkelanjutan ini mampu mempercepat serapan lulusan sekaligus membuka lebih banyak proyek terapan bersama bagi mahasiswa di seluruh jurusan.',
                ],
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'title' => 'Jadwal Registrasi Ulang Semester Genap 2026/2027',
                'slug' => 'jadwal-registrasi-ulang-semester-genap-2026-2027',
                'date' => '24 Desember 2026',
                'excerpt' => 'Pembayaran UKT dan pengisian KRS dibuka mulai 5 Januari 2027.',
                'important' => true,
                'content' => [
                    'Seluruh mahasiswa aktif Diploma 3 (D3) dan Sarjana Terapan (D4) Politeknik Negeri Banjarmasin diwajibkan melakukan registrasi ulang untuk Semester Genap Tahun Akademik 2026/2027.',
                    'Periode pembayaran Uang Kuliah Tunggal (UKT) dan pengisian Kartu Rencana Studi (KRS) dibuka mulai 5 Januari 2027 hingga 20 Januari 2027 melalui layanan akademik kampus.',
                    'Mahasiswa yang memerlukan konsultasi perwalian atau informasi penyesuaian UKT dapat menghubungi bagian akademik jurusan masing-masing pada jam kerja.',
                ],
            ],
            [
                'title' => 'Penerimaan Mahasiswa Baru Jalur Prestasi Vokasi (SNBP)',
                'slug' => 'penerimaan-mahasiswa-baru-jalur-prestasi-vokasi',
                'date' => '19 Desember 2026',
                'excerpt' => 'Panduan pemilihan program studi D3 dan Sarjana Terapan D4 POLIBAN.',
                'important' => false,
                'content' => [
                    'Calon mahasiswa lulusan SMA/SMK/MA tahun 2027 dapat mendaftarkan diri ke Politeknik Negeri Banjarmasin melalui jalur Seleksi Nasional Berdasarkan Prestasi (SNBP).',
                    'Pastikan pilihan program studi sesuai minat dan jenjang yang tersedia di lima jurusan POLIBAN: Teknik Sipil, Teknik Mesin, Teknik Elektro, Akuntansi, serta Administrasi Bisnis.',
                    'Informasi daya tampung, jadwal resmi, dan persyaratan berkas diumumkan melalui laman penerimaan resmi institusi.',
                ],
            ],
            [
                'title' => 'Pengumpulan Proposal Inovasi Mahasiswa 2027',
                'slug' => 'pengumpulan-proposal-inovasi-mahasiswa-2027',
                'date' => '10 Desember 2026',
                'excerpt' => 'Batas akhir unggah proposal hibah riset terapan melalui portal akademik.',
                'important' => false,
                'content' => [
                    'Unit Penelitian dan Pengabdian kepada Masyarakat membuka kesempatan pengajuan proposal hibah inovasi dan riset terapan bagi tim mahasiswa lintas program studi.',
                    'Proposal yang lolos seleksi akan memperoleh pendanaan pengembangan prototipe serta pendampingan dosen pembimbing untuk dipamerkan pada Innovation Expo tahun berikutnya.',
                    'Batas akhir pengumpulan berkas adalah 31 Januari 2027 pukul 23.59 WITA.',
                ],
            ],
        ];
    }

    public static function departments(): array
    {
        return [
            [
                'name' => 'Jurusan Teknik Sipil',
                'shortName' => 'Teknik Sipil',
                'icon' => 'engineering',
                'programs' => 'D4 Teknik Bangunan Rawa, D4 Teknologi Rekayasa Konstruksi Jalan & Jembatan, D3 Teknik Sipil, D3 Geodesi, D3 Pertambangan.',
            ],
            [
                'name' => 'Jurusan Teknik Mesin',
                'shortName' => 'Teknik Mesin',
                'icon' => 'precision_manufacturing',
                'programs' => 'D3 Teknik Mesin, D3 Teknik Otomotif, D3 Teknik Alat Berat, serta Teknologi Rekayasa Pemeliharaan Alat Berat.',
            ],
            [
                'name' => 'Jurusan Teknik Elektro',
                'shortName' => 'Teknik Elektro & TI',
                'icon' => 'memory',
                'programs' => 'D4 Sistem Informasi Kota Cerdas, D4 Teknologi Rekayasa Otomasi, D4 Pembangkit Energi, D3 Teknik Informatika, D3 Teknik Listrik.',
            ],
            [
                'name' => 'Jurusan Akuntansi',
                'shortName' => 'Akuntansi',
                'icon' => 'account_balance',
                'programs' => 'D4 Akuntansi Lembaga Keuangan Syariah (ALKS), D3 Akuntansi, dan D3 Komputerisasi Akuntansi.',
            ],
            [
                'name' => 'Jurusan Administrasi Bisnis',
                'shortName' => 'Administrasi Bisnis',
                'icon' => 'business_center',
                'programs' => 'D4 Bisnis Digital, D3 Administrasi Bisnis, dan D3 Manajemen Informatika berbasis kebutuhan industri digital.',
            ],
        ];
    }

    public static function projects(): array
    {
        return [
            [
                'title' => 'Sistem Monitoring Kualitas Air Sungai Barito',
                'slug' => 'sistem-monitoring-kualitas-air-sungai-barito',
                'study_program' => 'D3 Teknik Informatika',
                'department' => 'Jurusan Teknik Elektro',
                'author' => 'Ahmad Fauzi',
                'year' => 2026,
                'published_at' => '20 Desember 2026',
                'image' => 'images/proyek-barito.png',
                'alt' => 'Sistem Monitoring Kualitas Air Sungai Barito',
                'summary' => 'Platform pemantauan pH, kekeruhan, dan suhu air sungai secara berkala berbasis sensor IoT dan dashboard web Laravel.',
                'description' => [
                    'Sungai Barito memiliki peran vital bagi kehidupan masyarakat Kalimantan Selatan. Proyek ini menghadirkan stasiun sensor mandiri bertenaga surya untuk membaca parameter kualitas air seperti pH, suhu, dan tingkat kekeruhan.',
                    'Data sensor dikirim ke aplikasi web berbasis Laravel secara berkala untuk divisualisasikan dalam grafik historis serta peringatan dini apabila parameter melewati ambang batas wajar.',
                    'Pengujian dilakukan di laboratorium rekayasa dan lingkungan sekitar Kayu Tangi untuk memvalidasi ketahanan perangkat dan keakuratan pembacaan data.',
                ],
                'tags' => [
                    ['name' => 'IoT', 'slug' => 'iot'],
                    ['name' => 'Laravel', 'slug' => 'laravel'],
                    ['name' => 'MySQL', 'slug' => 'mysql'],
                ],
                'demo_url' => null,
                'repo_url' => null,
                'featured' => true,
            ],
            [
                'title' => 'Pemodelan Struktur Jembatan Lahan Rawa',
                'slug' => 'pemodelan-struktur-jembatan-lahan-rawa',
                'study_program' => 'D4 Teknik Bangunan Rawa',
                'department' => 'Jurusan Teknik Sipil',
                'author' => 'Rina Marlina',
                'year' => 2026,
                'published_at' => '15 Desember 2026',
                'image' => 'images/proyek-jembatan.png',
                'alt' => 'Pemodelan Struktur Jembatan Rawa Kalimantan',
                'summary' => 'Perancangan struktur dan visualisasi 3D jembatan beton bertulang pada kondisi tanah lunak lahan rawa Kalimantan Selatan.',
                'description' => [
                    'Karakteristik tanah lunak di wilayah rawa menuntut pendekatan desain pondasi dan distribusi beban yang cermat. Proyek ini menyajikan pemodelan digital terintegrasi berbasis AutoCAD dan konsep Building Information Modeling (BIM).',
                    'Hasil pemodelan membantu mahasiswa dan praktisi memvisualisasikan elemen struktur, estimasi kebutuhan material, serta tahapan konstruksi secara lebih akurat.',
                    'Studi kasus mengacu pada standar perencanaan jembatan nasional dan kondisi geografis dataran rendah Banjarmasin.',
                ],
                'tags' => [
                    ['name' => 'AutoCAD', 'slug' => 'autocad'],
                    ['name' => 'BIM', 'slug' => 'bim'],
                ],
                'demo_url' => null,
                'repo_url' => null,
                'featured' => true,
            ],
            [
                'title' => 'Dashboard Analitik & Kasir UMKM Sasirangan',
                'slug' => 'dashboard-analitik-kasir-umkm-sasirangan',
                'study_program' => 'D4 Bisnis Digital',
                'department' => 'Jurusan Administrasi Bisnis',
                'author' => 'Dimas Pratama',
                'year' => 2026,
                'published_at' => '11 Desember 2026',
                'image' => 'images/proyek-sasirangan.png',
                'alt' => 'Sistem Akuntansi Digital UMKM Sasirangan',
                'summary' => 'Aplikasi kasir sederhana dan laporan penjualan harian untuk pengrajin serta pelaku UMKM kain Sasirangan lokal.',
                'description' => [
                    'Banyak pelaku UMKM Sasirangan masih mencatat transaksi penjualan dan stok kain secara manual. Proyek ini membangun antarmuka kasir berbasis web yang ringan dan mudah digunakan dari tablet maupun laptop.',
                    'Fitur utama mencakup pencatatan transaksi, rekap omzet harian/bulanan, pengelompokan motif produk terlaris, serta ekspor laporan penjualan.',
                    'Tampilan dirancang responsif menggunakan Tailwind CSS agar pemilik usaha nyaman memantau data dari layar HP maupun desktop.',
                ],
                'tags' => [
                    ['name' => 'Tailwind CSS', 'slug' => 'tailwind-css'],
                    ['name' => 'MySQL', 'slug' => 'mysql'],
                    ['name' => 'Laravel', 'slug' => 'laravel'],
                ],
                'demo_url' => null,
                'repo_url' => null,
                'featured' => true,
            ],
        ];
    }

    /**
     * Daftar tag unik beserta jumlah proyek yang menggunakan tag tersebut.
     */
    public static function tagsWithCount(): array
    {
        $counts = [];

        foreach (self::projects() as $project) {
            foreach ($project['tags'] as $tag) {
                $slug = $tag['slug'];
                if (! isset($counts[$slug])) {
                    $counts[$slug] = [
                        'name' => $tag['name'],
                        'slug' => $slug,
                        'count' => 0,
                    ];
                }
                $counts[$slug]['count']++;
            }
        }

        ksort($counts);

        return array_values($counts);
    }

    public static function studyProgramsFromProjects(): array
    {
        return collect(self::projects())
            ->pluck('study_program')
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public static function findProjectBySlug(string $slug): ?array
    {
        return collect(self::projects())->firstWhere('slug', $slug);
    }

    public static function relatedProjects(array $currentProject, int $limit = 3): array
    {
        $currentTags = collect($currentProject['tags'])->pluck('slug')->all();

        return collect(self::projects())
            ->reject(fn (array $item) => $item['slug'] === $currentProject['slug'])
            ->filter(function (array $item) use ($currentTags) {
                $itemTags = collect($item['tags'])->pluck('slug')->all();
                return count(array_intersect($currentTags, $itemTags)) > 0;
            })
            ->take($limit)
            ->values()
            ->all();
    }

    public static function findNewsBySlug(string $slug): ?array
    {
        return collect(self::news())->firstWhere('slug', $slug);
    }

    public static function findAnnouncementBySlug(string $slug): ?array
    {
        return collect(self::announcements())->firstWhere('slug', $slug);
    }

    public static function slugMatchesQuery(string $haystack, string $query): bool
    {
        return Str::contains(Str::lower($haystack), Str::lower($query));
    }
}
