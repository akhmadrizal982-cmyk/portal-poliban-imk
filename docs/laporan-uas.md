# Draf Isi Laporan UAS — Mata Kuliah Interaksi Manusia dan Komputer (IMK)

> **Judul Project:** Portal Institut Informatika (Identitas Institusi: **Politeknik Negeri Banjarmasin / POLIBAN**) — **Modul Khusus: Portofolio Proyek Mahasiswa dengan Tag**  
> **Disusun oleh:** Akhmad Rizal (`C030325062@mahasiswa.poliban.ac.id`)  
> **Status Dokumen:** Siap disalin/disesuaikan ke template laporan Microsoft Word (`.docx`).  
> **Catatan Kejujuran:** Seluruh isi di bawah ini disusun berdasarkan kondisi nyata file, kode, database, dan pengujian yang benar-benar ada di workspace project per **28 Desember 2026**. Bagian yang belum dijalankan secara lokal/online (seperti push GitHub, deployment live Vercel/Supabase, atau riwayat revisi di dalam Google Stitch) ditandai dengan placeholder `[Lengkapi ...]` agar Anda dapat mengisinya sesuai bukti asli Anda.

---

## Daftar Isi Materi Laporan (19 Bagian)

1. [Pendahuluan](#1-pendahuluan)
2. [PRD (Product Requirements Document)](#2-prd-product-requirements-document)
3. [AGENTS.md dan Prompt Desain](#3-agentsmd-dan-prompt-desain)
4. [Desain Awal Google Stitch](#4-desain-awal-google-stitch)
5. [Revisi Pertama](#5-revisi-pertama)
6. [Revisi Kedua](#6-revisi-kedua)
7. [Integrasi MCP Stitch dengan Antigravity](#7-integrasi-mcp-stitch-dengan-antigravity)
8. [Ekspor Desain](#8-ekspor-desain)
9. [Instalasi OpenCode](#9-instalasi-opencode)
10. [Repository Git](#10-repository-git)
11. [Frontend Portal](#11-frontend-portal)
12. [Tampilan Desktop](#12-tampilan-desktop)
13. [Tampilan Mobile](#13-tampilan-mobile)
14. [Modul Portofolio dan Tag](#14-modul-portofolio-dan-tag)
15. [Fitur Admin dan CRUD](#15-fitur-admin-dan-crud)
16. [Database](#16-database)
17. [Project Online](#17-project-online)
18. [Pengujian](#18-pengujian)
19. [Kesimpulan](#19-kesimpulan)
20. [Daftar Screenshot yang Perlu Diambil](#20-daftar-screenshot-yang-perlu-diambil)

---

## 1. Pendahuluan

### 1.1 Latar Belakang
Portal institusi perguruan tinggi berperan sebagai wajah digital resmi sekaligus pusat informasi bagi mahasiswa, calon mahasiswa, dosen, dan mitra industri. Perguruan tinggi vokasi seperti **Politeknik Negeri Banjarmasin (POLIBAN)** menghasilkan banyak karya nyata mahasiswa berupa aplikasi web, sistem Internet of Things (IoT), desain rekayasa, dan produk digital lainnya. Namun, karya-karya tersebut sering kali tersebar dan sulit ditelusuri berdasarkan teknologi maupun topik keahlian.

Melalui project Ujian Akhir Semester (UAS) mata kuliah **Interaksi Manusia dan Komputer (IMK)** ini, dirancang dan dibangun **Portal Institut Informatika** dengan identitas institusi **Politeknik Negeri Banjarmasin (POLIBAN)** yang dilengkapi modul khusus **Portofolio Proyek Mahasiswa dengan Tag**. Fokus utama perancangan diarahkan pada penerapan prinsip IMK: hierarki visual yang jelas, konsistensi antarmuka, kejelasan navigasi, *feedback* sistem yang informatif, aksesibilitas dasar, serta responsivitas pada dua ukuran layar target: **Desktop (`1366px`)** dan **Mobile (`360px`)**.

### 1.2 Tujuan Project
1. Menerapkan prinsip Interaksi Manusia dan Komputer (IMK) dalam perancangan hingga implementasi antarmuka web yang nyaman digunakan di desktop maupun mobile.
2. Menyediakan portal informasi institusi yang terstruktur (Profil/Sambutan, Visi & Misi, Program Studi, Fasilitas Kampus, Berita Terbaru, dan Pengumuman).
3. Membangun modul khusus **Portofolio Proyek Mahasiswa** yang terhubung ke database dengan fitur pencarian judul, filter **tag** (*many-to-many*), halaman detail proyek, dan pagination.
4. Menyediakan panel **Admin** terproteksi autentikasi untuk mengelola data proyek mahasiswa dan tag (CRUD).

### 1.3 Ruang Lingkup & Teknologi
- **Backend Framework:** Laravel `13.49.0` (PHP `8.4.29`)
- **Template Engine:** Laravel Blade (`.blade.php`)
- **Styling:** Tailwind CSS `v4` (terkompilasi via Vite `7.x`)
- **Interaksi Ringan:** Alpine.js `v3.17.6`
- **Database Lokal:** MariaDB `10.4.32` (XAMPP, database `portal_poliban`)
- **Target Database Produksi:** PostgreSQL (Supabase) — konfigurasi siap, belum di-deploy live
- **Target Hosting:** Vercel — konfigurasi siap, belum di-deploy live

---

## 2. PRD (Product Requirements Document)

Dokumen kebutuhan produk disusun di [docs/PRD.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/docs/PRD.md). Ringkasan isi PRD:

1. **Identitas & Pengguna Website:**
   - **Pengunjung Umum / Publik:** Mengakses profil kampus, visi-misi, fasilitas, berita, pengumuman, dan portofolio.
   - **Calon Mahasiswa:** Melihat informasi jurusan/program studi (5 jurusan, 19 prodi) dan hasil karya mahasiswa.
   - **Mitra Industri / Rekruter:** Menelusuri proyek mahasiswa berdasarkan tag keahlian (seperti `Laravel`, `IoT`, `Python`, `Tailwind CSS`) dan membuka tautan proyek.
   - **Admin / Pengelola Portal:** Mengelola proyek mahasiswa, tag, serta menghubungkan tag ke proyek melalui panel `/admin`.
2. **Fitur Halaman Publik:**
   - Navbar sticky dengan wordmark `POLIBAN — Politeknik Negeri Banjarmasin` dan menu **Beranda**, **Profil**, **Program Studi**, **Berita**, **Portofolio**, dan **Login Admin**.
   - Hero section, Sambutan Institusi, Berita Terbaru, Pengumuman, Visi & Misi, Program Studi, Fasilitas Kampus, Preview Portofolio, dan Footer.
3. **Fitur Modul Khusus Portofolio & Tag:**
   - Katalog `/portofolio` berbasis database dengan filter multi-tag/single-tag (`?tag=...` / `?tags[]=...`), pencarian judul (`?q=...`), pagination, *empty state*, dan halaman detail `/portofolio/{slug}`.
4. **Fitur Admin:**
   - Login/logout terproteksi middleware `auth`, Dashboard ringkas, CRUD Proyek Mahasiswa (`student_projects`), CRUD Tag (`tags`), serta penghubungan tag ke proyek (`project_tag`).

---

## 3. AGENTS.md dan Prompt Desain

### 3.1 `AGENTS.md`
File [AGENTS.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/AGENTS.md) dibuat di root folder project sebagai panduan kerja wajib bagi pengembang dan asisten AI. Aturan utama di dalamnya meliputi:
- Stack teknologi wajib: Laravel 13, Blade, Tailwind CSS via Vite, Alpine.js, MySQL lokal, serta kompatibilitas PostgreSQL Supabase & Vercel.
- Aturan kompatibilitas database lintas driver (dilarang memakai `ENUM` mentah atau raw SQL khusus satu DBMS; pencarian teks memperhatikan `LIKE` di MySQL vs `ILIKE` di PostgreSQL).
- Aturan keselamatan file: dilarang menghapus atau menimpa file asli pengguna (`beranda_desktop_1366px.html`, `beranda_mobile_360px.html`, `poliban_portal_design_system.md`), dilarang meng-commit `.env`, dan dilarang mengklaim fitur berhasil sebelum diuji nyata.
- Standar IMK & responsivitas pada ukuran `360px` dan `1366px`.

### 3.2 Prompt Desain & Struktur Project
- [docs/prompt-desain.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/docs/prompt-desain.md): Berisi design tokens POLIBAN (palet warna, tipografi, grid, radius, transisi), standar komponen UI, serta **prompt desain siap pakai** untuk halaman Katalog Portofolio (`/portofolio`), Detail Proyek (`/portofolio/{slug}`), Login Admin (`/admin/login`), dan Dashboard/CRUD Admin.
- [docs/struktur-project.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/docs/struktur-project.md): Berisi struktur direktori tugas dan arsitektur MVC aplikasi Laravel 13 di `portal-web/`.

---

## 4. Desain Awal Google Stitch

Perancangan visual awal dilakukan menggunakan **Google Stitch** untuk menghasilkan rancangan antarmuka Portal Politeknik Negeri Banjarmasin (POLIBAN) dengan pendekatan *academic flat matte*.

- **Hasil akhir rancangan dari Google Stitch yang tersimpan di workspace:**
  - [beranda_desktop_1366px.html](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/beranda_desktop_1366px.html)
  - [beranda_mobile_360px.html](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/beranda_mobile_360px.html)
  - [poliban_portal_design_system.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/poliban_portal_design_system.md)
- **Catatan Riwayat Iterasi Awal:** Proses pembuatan draf awal di dalam aplikasi Google Stitch dilakukan sebelum tahap implementasi kode Laravel di workspace ini.  
  `[Lengkapi dengan catatan Anda dari riwayat Google Stitch: prompt awal yang Anda masukkan ke Google Stitch, tampilan awal yang dihasilkan, dan kekurangan pada draf pertama sebelum direvisi.]`

---

## 5. Revisi Pertama

`[Lengkapi bagian ini berdasarkan riwayat revisi pertama yang Anda lakukan di Google Stitch, misalnya: penyesuaian identitas institusi ke Politeknik Negeri Banjarmasin (POLIBAN), perbaikan susunan section beranda (Hero, Sambutan, Berita, Pengumuman, Visi-Misi), atau penyesuaian palet warna navy #00163C dan aksen emas #C59B27.]`

---

## 6. Revisi Kedua

`[Lengkapi bagian ini berdasarkan riwayat revisi kedua di Google Stitch hingga menghasilkan desain final yang diekspor ke beranda_desktop_1366px.html, beranda_mobile_360px.html, dan poliban_portal_design_system.md—misalnya penyempurnaan bagian Program Studi, Fasilitas Kampus, Preview Portofolio Mahasiswa dengan tag, serta tata letak responsif 360px.]`

---

## 7. Integrasi MCP Stitch dengan Antigravity

- **Status di Workspace:** Saat pengembangan kode di Antigravity dimulai, hasil desain dari Google Stitch sudah tersedia dalam bentuk file lokal di root folder (`beranda_desktop_1366px.html`, `beranda_mobile_360px.html`, dan `poliban_portal_design_system.md`). Antigravity membaca file rancangan dan *design system* tersebut secara langsung sebagai acuan token CSS, struktur seksi, dan tata letak responsif.
- `[Jika Anda melakukan konfigurasi/pengujian koneksi MCP Stitch secara langsung di pengaturan Antigravity sebelumnya, tuliskan langkah singkat konfigurasi MCP Stitch tersebut di sini beserta screenshot pengaturannya.]`

---

## 8. Ekspor Desain

Hasil desain dari Google Stitch diekspor dan disimpan utuh di root workspace tanpa diubah/ditimpa:

1. [beranda_desktop_1366px.html](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/beranda_desktop_1366px.html) — Prototipe HTML halaman beranda untuk viewport desktop `1366px`.
2. [beranda_mobile_360px.html](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/beranda_mobile_360px.html) — Prototipe HTML halaman beranda untuk viewport mobile `360px`.
3. [poliban_portal_design_system.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/poliban_portal_design_system.md) — Spesifikasi *design system* resmi (warna `#00163C`, `#0F2B5B`, `#295EA8`, `#C59B27`, `#F7F9FB`, tipografi `Red Hat Text`, `Instrument Sans`, `Red Hat Mono`, ikon `Material Symbols Outlined`, serta aturan *flat matte* dan radius).

> **Temuan saat implementasi:** Link gambar eksternal bawaan hasil ekspor Stitch (`lh3.googleusercontent.com/aida/...`) tidak dapat dimuat langsung oleh pengunjung tanpa sesi login Google (mengembalikan HTML halaman login). Masalah ini diperbaiki pada tahap implementasi Laravel dengan menyediakan 8 aset gambar lokal di `portal-web/public/images/`.

---

## 9. Instalasi OpenCode

- **Status Verifikasi di Lingkungan Lokal:** Pada pemeriksaan sistem tanggal 28 Desember 2026 (`Get-Command opencode`), CLI `opencode` **tidak ditemukan/tidak terinstal** pada `PATH` Windows di komputer ini, dan seluruh tahap implementasi aplikasi Laravel 13 (`portal-web/`), database, pengujian, serta dokumentasi pada sesi ini dikerjakan melalui **Antigravity**.
- `[Jika Anda sebelumnya pernah menginstal atau mencoba OpenCode untuk keperluan laporan tugas, lengkapi langkah instalasi dan screenshot terminal OpenCode Anda di bagian ini; atau jelaskan bahwa pengembangan kode dilanjutkan langsung menggunakan Antigravity.]`

---

## 10. Repository Git

- **Konfigurasi yang Sudah Dibuat:**
  - File [.gitignore](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/.gitignore) di root workspace dan [portal-web/.gitignore](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/.gitignore) sudah disiapkan agar file sensitif (`.env`) serta folder besar (`vendor/`, `node_modules/`, log) tidak ikut ter-commit.
- **Status Saat Ini:** Folder `c:\Users\USER\Downloads\folder tugas IMK` **belum diinisialisasi sebagai repository Git** (`Test-Path .git` = `False`) dan **belum di-push ke GitHub**.
- **URL Repository GitHub:** `[Isi URL repository GitHub Anda setelah menjalankan git init, commit, dan push sesuai docs/deployment.md Langkah C]`

---

## 11. Frontend Portal

Implementasi frontend berada di dalam folder `portal-web/` menggunakan **Laravel Blade**, **Tailwind CSS v4** (`@tailwindcss/vite`), dan **Alpine.js v3.17.6**.

### 11.1 Pemetaan Design System ke Tailwind CSS
Token warna, font, dan komponen dari `poliban_portal_design_system.md` didefinisikan di [portal-web/resources/css/app.css](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/css/app.css):
- **Palet Warna:** `light-primary` (`#00163C`), `light-primary-container` (`#0F2B5B`), `light-secondary` (`#295EA8`), `light-secondary-container` (`#D6E3FF`), `gold` (`#C59B27`), `light-background` (`#F7F9FB`), `light-outline-variant` (`#C4C6D0`).
- **Tipografi:** `Red Hat Text` (judul & display), `Instrument Sans` (isi & navigasi), `Red Hat Mono` (kicker, tanggal, dan tag).
- **Alpine.js:** Diinisialisasi di [portal-web/resources/js/app.js](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/js/app.js) untuk menu *drawer* mobile, modal konfirmasi hapus di admin, dan notifikasi *dismissible*.

### 11.2 Struktur Blade Layout & Komponen Reusable
- **Layout:** [layouts/app.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/layouts/app.blade.php) (publik) dan [layouts/admin.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/layouts/admin.blade.php) (admin).
- **Partials:** [partials/navbar.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/partials/navbar.blade.php) dan [partials/footer.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/partials/footer.blade.php).
- **Komponen:** `project-card.blade.php`, `news-card.blade.php`, `announcement-card.blade.php`, `department-card.blade.php`, `tag-chip.blade.php`.
- **Halaman Publik Utama:** [home.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/home.blade.php) memuat 11 bagian sesuai ketentuan:
  1. Navbar dengan wordmark resmi POLIBAN
  2. Menu Beranda, Profil, Program Studi, Berita, Portofolio, dan Login Admin
  3. Hero section (judul, deskripsi, gambar kampus, tombol `Jelajahi Kampus` & `Portofolio Mahasiswa`)
  4. Sambutan institusi
  5. Berita terbaru + halaman `/berita` & `/berita/{slug}`
  6. Pengumuman resmi + halaman `/pengumuman` & `/pengumuman/{slug}`
  7. Visi dan Misi (band biru `#0F2B5B` dengan ikon centang emas)
  8. Program Studi (5 jurusan & 19 prodi POLIBAN)
  9. Fasilitas Kampus
  10. Preview Portofolio Proyek Mahasiswa (diambil langsung dari database MySQL)
  11. Footer institusi

> **Catatan sumber data:** Data **Portofolio Proyek Mahasiswa** dan **Tag** diambil langsung dari database MySQL (`student_projects`, `tags`, `project_tag`). Sementara itu, data contoh Berita, Pengumuman, dan Program Studi saat ini disajikan melalui kelas [SamplePortalData.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Support/SamplePortalData.php) agar ringkas sesuai ruang lingkup tahap ini.

---

## 12. Tampilan Desktop

Pengujian tampilan desktop dilakukan pada viewport **`1366x768`** di `http://127.0.0.1:8000`:
- Menggunakan container terpusat `max-w-[1248px] mx-auto px-6` dengan grid 12 kolom yang proporsional.
- Navbar sticky setinggi `80px` menampilkan 6 menu utama secara horizontal dengan indikator aktif garis bawah emas (`border-gold`).
- Seksi Berita & Pengumuman tersusun dalam grid 2 kolom asimetris (`8` kolom berita + `4` kolom pengumuman).
- Kartu Program Studi dan Kartu Portofolio tersusun 3 kolom sejajar pada desktop.
- Hasil audit browser menunjukkan lebar dokumen `1351px <= 1366px` (**0 *horizontal overflow***) dan seluruh 8 gambar lokal dimuat dengan `HTTP 200`.

---

## 13. Tampilan Mobile

Pengujian tampilan mobile dilakukan pada viewport **`360x800`** di `http://127.0.0.1:8000` dan `http://127.0.0.1:8000/portofolio`:
- Navbar setinggi `64px` menyederhanakan menu menjadi tombol *hamburger* yang membuka *drawer* vertikal menggunakan **Alpine.js** (`x-data`, `aria-expanded`) berisi seluruh 6 tautan navigasi.
- Seluruh seksi beranda (Hero, Sambutan, Berita, Pengumuman, Visi-Misi, Program Studi, Fasilitas, Portofolio, Footer) tersusun 1 kolom vertikal yang rapi dengan padding `px-4` (`16px`).
- Pada halaman `/portofolio`, input pencarian, dropdown filter tag, dan tombol aksi memiliki area sentuh nyaman (`min-h-[44px]`), serta chip tag membungkus (*wrap*) rapi tanpa memotong layar.
- Hasil audit browser menunjukkan lebar dokumen `345px <= 360px` (**0 *horizontal overflow***).

---

## 14. Modul Portofolio dan Tag

Modul ini ditangani oleh [PortfolioController.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Http/Controllers/PortfolioController.php), [portfolio/index.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/portfolio/index.blade.php), dan [portfolio/show.blade.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/resources/views/portfolio/show.blade.php).

Fitur yang telah diimplementasikan dan diuji:
1. **Halaman Daftar Proyek (`/portofolio`):** Menampilkan kartu proyek dari database (`thumbnail`, judul, nama mahasiswa, ringkasan deskripsi, daftar tag, dan tombol `Lihat Detail`).
2. **Filter Berdasarkan Tag:** Mendukung klik chip tag tunggal (`?tag=python`) maupun kombinasi multi-tag (`?tags[]=iot&tags[]=laravel`) melalui query relasi *many-to-many* (`scopeWithAllTagSlugs`).
3. **Pencarian Berdasarkan Judul:** Pencarian kata kunci (`?q=...`) kompatibel lintas database (`LIKE` pada MySQL dan `ILIKE` pada PostgreSQL).
4. **Pagination & Empty State:** Menampilkan pagination Laravel (`withQueryString()`) serta tampilan *empty state* yang jelas dengan tombol `Reset Filter` jika hasil pencarian/filter kosong.
5. **Halaman Detail Proyek (`/portofolio/{slug}`):** Menampilkan breadcrumb, gambar ukuran penuh, nama mahasiswa, daftar tag yang dapat diklik, deskripsi lengkap, tautan eksternal proyek, dan daftar proyek terkait.

---

## 15. Fitur Admin dan CRUD

Panel admin berada di bawah prefix `/admin` dan dilindungi middleware autentikasi (`auth`).

1. **Autentikasi (`/admin/login`, `/admin/logout`):**
   - Ditangani oleh [AuthController.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Http/Controllers/Admin/AuthController.php) dengan proteksi CSRF (`@csrf`), *rate limiting* (`throttle:10,1`), dan password ter-hash (`Hash::make` / `bcrypt`).
   - Pengunjung tanpa login yang mengakses `/admin`, `/admin/projects`, atau `/admin/tags` otomatis dialihkan ke `/admin/login`.
   - Tidak ada kredensial admin tetap (*hardcoded*) di kode maupun seeder. Akun admin dibuat aman melalui perintah CLI: `php artisan admin:create` ([CreateAdminUserCommand.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Console/Commands/CreateAdminUserCommand.php)).
2. **Dashboard Admin (`/admin`):**
   - Menampilkan ringkasan statistik jumlah proyek, jumlah tag, total keterhubungan tag, serta daftar proyek terbaru.
3. **CRUD Proyek Mahasiswa (`/admin/projects`):**
   - Tambah, lihat, ubah, dan hapus proyek mahasiswa ([ProjectController.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Http/Controllers/Admin/ProjectController.php)) dengan validasi [StudentProjectRequest.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Http/Requests/StudentProjectRequest.php).
   - Mendukung upload thumbnail gambar maupun pemilihan/pembaruan banyak tag sekaligus (`$project->tags()->sync(...)`).
   - Penghapusan dilengkapi modal konfirmasi Alpine.js.
4. **CRUD Tag (`/admin/tags`):**
   - Tambah, lihat, ubah, dan hapus tag ([TagController.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Http/Controllers/Admin/TagController.php)) dengan validasi keunikan nama dan pembuatan `slug` otomatis ([TagRequest.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Http/Requests/TagRequest.php)).

---

## 16. Database

Database lokal menggunakan **MariaDB `10.4.32`** (XAMPP) dengan nama database **`portal_poliban`**.

### 16.1 Struktur Tabel Utama Modul Portofolio
1. **`student_projects`** (`2026_12_27_000001_create_student_projects_table.php`):
   - `id`, `title`, `slug` (unik), `student_name`, `description`, `thumbnail` (nullable), `project_url` (nullable), `created_at`, `updated_at`.
2. **`tags`** (`2026_12_27_000002_create_tags_table.php`):
   - `id`, `name` (unik), `slug` (unik), `created_at`, `updated_at`.
3. **`project_tag`** (`2026_12_27_000003_create_project_tag_table.php`):
   - `id`, `student_project_id` (*foreign key* ke `student_projects.id` dengan `cascadeOnDelete()`), `tag_id` (*foreign key* ke `tags.id` dengan `cascadeOnDelete()`), `unique(['student_project_id', 'tag_id'])`, `created_at`, `updated_at`.
4. **Tabel Bawaan Laravel:** `users` (akun admin), `sessions`, `cache`, `jobs`.

### 16.2 Relasi Eloquent & Seeder
- Model [StudentProject.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Models/StudentProject.php) memiliki relasi `belongsToMany(Tag::class, 'project_tag')`.
- Model [Tag.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/app/Models/Tag.php) memiliki relasi `belongsToMany(StudentProject::class, 'project_tag')`.
- Seeder mengisi **12 tag** teknologi informatika (`TagSeeder.php`), **7 proyek mahasiswa** (`StudentProjectSeeder.php`, termasuk proyek karya **Akhmad Rizal**), dan **25 relasi** pada tabel `project_tag`.
- Seluruh migrasi ditulis menggunakan Laravel Schema Builder standar tanpa `ENUM` mentah agar kompatibel dengan **MySQL lokal** maupun **PostgreSQL Supabase**.

---

## 17. Project Online

- **Status Saat Ini:** Aplikasi **belum di-deploy ke server produksi online** (masih berjalan di lingkungan lokal `http://127.0.0.1:8000`).
- **Persiapan Deployment yang Sudah Selesai Dikerjakan (di [docs/deployment.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/docs/deployment.md)):**
  1. [portal-web/api/index.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/api/index.php) dan [portal-web/bootstrap/app.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/bootstrap/app.php): Menangani keterbatasan filesystem *read-only* Vercel dengan mengarahkan `storage` dan cache ke `/tmp/storage` saat variabel `VERCEL` aktif.
  2. [portal-web/vercel.json](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/vercel.json): Konfigurasi routing aset statis (`/build/*`, `/images/*`) dan runtime `vercel-php@0.8.0`.
  3. [portal-web/.env.example](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/.env.example): Contoh konfigurasi aman untuk MySQL lokal dan placeholder PostgreSQL Supabase (tanpa kredensial asli).
  4. Penjelasan keterbatasan serverless Vercel (session/cache harus memakai driver `database`/`cookie`, dan upload file baru memerlukan Supabase Storage/object storage).
- **URL Website Online:** `[Isi URL website Vercel setelah Anda menyelesaikan langkah deployment manual di docs/deployment.md]`

---

## 18. Pengujian

Seluruh audit dan pengujian lokal terdokumentasi lengkap di [docs/testing.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/docs/testing.md). Ringkasan hasil pengujian nyata:

1. **Build Frontend (`npm run build`):** Berhasil tanpa error (`1.15s` saat audit, `1.07s` setelah persiapan deployment).
2. **Pengujian Otomatis (`php artisan test`):** **11 passed (100 assertions)** dalam `2.79s`, mencakup:
   - `PublicPagesTest`: seluruh halaman publik mengembalikan status sukses; pencarian, filter tag, pagination, dan *empty state* berjalan benar.
   - `StudentProjectDatabaseTest`: tabel, kolom, relasi *many-to-many*, `cascadeOnDelete`, dan aturan validasi berjalan benar.
   - `AdminCrudTest`: proteksi tamu pada route `/admin`, login/logout admin, serta CRUD proyek (termasuk tag & thumbnail) dan CRUD tag berjalan benar.
3. **Pengujian Browser Nyata (`1366x768` Desktop & `360x800` Mobile):**
   - Seluruh 18 poin pemeriksaan pada daftar audit dinyatakan **LULUS**.
   - `0` error konsol browser, `0` request jaringan gagal, `0` *horizontal overflow* di desktop maupun mobile.
   - Pengujian live di **PostgreSQL Supabase** dan **Vercel** belum dilakukan karena tahap deployment online dilakukan secara manual oleh mahasiswa.

---

## 19. Kesimpulan

1. Perancangan dan implementasi **Portal Institut Informatika (Politeknik Negeri Banjarmasin / POLIBAN)** dengan modul khusus **Portofolio Proyek Mahasiswa dengan Tag** berhasil diselesaikan pada lingkungan lokal menggunakan **Laravel 13**, **Blade**, **Tailwind CSS**, **Alpine.js**, dan **MariaDB/MySQL**.
2. Penerapan prinsip IMK—meliputi konsistensi visual sesuai *design system*, hierarki informasi yang jelas, navigasi *drawer* mobile, *feedback* validasi form, *empty state* pencarian, serta modal konfirmasi hapus—membuat portal mudah dipahami dan responsif pada ukuran layar `360px` maupun `1366px`.
3. Modul portofolio berbasis relasi *many-to-many* (`student_projects` ↔ `project_tag` ↔ `tags`) serta panel admin terproteksi autentikasi telah lulus **11 pengujian otomatis (100 assertions)** dan **18 poin audit aplikasi**.
4. Konfigurasi deployment ke **PostgreSQL Supabase** dan **Vercel** telah disiapkan dan didokumentasikan di `docs/deployment.md`, sehingga siap untuk dilanjutkan ke tahap publikasi online.

---

## 20. Daftar Screenshot yang Perlu Diambil

Berikut daftar screenshot yang disarankan untuk dilampirkan di setiap bab pada template laporan Word Anda:

| No | Bagian Laporan | Screenshot yang Perlu Diambil |
| :---: | --- | --- |
| 1 | **Bagian 2 (PRD)** | Cuplikan isi file `docs/PRD.md` (tabel fitur atau struktur ERD). |
| 2 | **Bagian 3 (AGENTS.md & Prompt Desain)** | Cuplikan file `AGENTS.md` dan `docs/prompt-desain.md` di editor kode. |
| 3 | **Bagian 4 (Desain Awal Google Stitch)** | Tampilan kanvas draf awal proyek Anda di aplikasi web Google Stitch. |
| 4 | **Bagian 5 (Revisi Pertama)** | Tampilan revisi pertama di Google Stitch (menunjukkan perubahan prompt/tampilan). |
| 5 | **Bagian 6 (Revisi Kedua)** | Tampilan revisi kedua (final) di Google Stitch sebelum diekspor. |
| 6 | **Bagian 7 (Integrasi MCP Stitch & Antigravity)** | Pengaturan/daftar MCP di Antigravity *(jika digunakan)* atau Antigravity membaca file desain Stitch. |
| 7 | **Bagian 8 (Ekspor Desain)** | Daftar file hasil ekspor (`beranda_desktop_1366px.html`, `beranda_mobile_360px.html`, `poliban_portal_design_system.md`) di Explorer/editor, serta preview salah satu file HTML tersebut. |
| 8 | **Bagian 9 (Instalasi OpenCode)** | Terminal/tampilan OpenCode *(jika Anda menginstalnya secara terpisah)* atau workspace Antigravity tempat implementasi Laravel dijalankan. |
| 9 | **Bagian 10 (Repository Git)** | Terminal hasil `git status` / `git push` dan halaman repository GitHub Anda setelah di-push. |
| 10 | **Bagian 11 (Frontend Portal)** | Struktur folder `portal-web/resources/views/` di editor serta halaman Beranda (`http://127.0.0.1:8000`). |
| 11 | **Bagian 12 (Tampilan Desktop)** | Screenshot halaman Beranda dan Katalog Portofolio pada lebar browser `1366px` (DevTools Responsive Mode `1366x768`). |
| 12 | **Bagian 13 (Tampilan Mobile)** | Screenshot halaman Beranda, Drawer Menu Mobile terbuka, dan Katalog Portofolio pada lebar `360px` (DevTools `360x800`). |
| 13 | **Bagian 14 (Modul Portofolio & Tag)** | Screenshot halaman `/portofolio` dengan filter tag aktif, hasil pencarian judul, *empty state*, dan halaman detail `/portofolio/{slug}`. |
| 14 | **Bagian 15 (Fitur Admin & CRUD)** | Screenshot halaman `/admin/login`, Dashboard `/admin`, form tambah/edit proyek dengan centang tag, tabel tag `/admin/tags`, dan modal konfirmasi hapus. |
| 15 | **Bagian 16 (Database)** | Screenshot phpMyAdmin (`http://localhost/phpmyadmin`) atau terminal MySQL yang menampilkan tabel `student_projects`, `tags`, dan `project_tag` beserta isinya. |
| 16 | **Bagian 17 (Project Online)** | Screenshot dashboard Supabase (koneksi database), dashboard Vercel (status *Deployed*), dan website yang sudah terbuka di URL `https://....vercel.app` setelah langkah di `docs/deployment.md` selesai. |
| 17 | **Bagian 18 (Pengujian)** | Screenshot terminal hasil `php artisan test` (`11 passed (100 assertions)`) dan `npm run build`. |
