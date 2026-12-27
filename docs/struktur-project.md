# Struktur Project & Arsitektur Sistem

Dokumen ini menjelaskan struktur folder tugas saat ini serta **rencana struktur aplikasi Laravel 13** yang akan dibuat pada tahap implementasi berikutnya.

> **Status:** Dokumentasi perencanaan. Folder aplikasi `portal-web/` **belum dibuat** pada tahap ini.

---

## 1. Struktur Folder Utama Tugas (`folder tugas IMK/`)

Ketiga file asli milik pengguna **tetap disimpan utuh di lokasi semula** dan tidak boleh dihapus atau ditimpa:

```text
folder tugas IMK/
├── AGENTS.md                        # Aturan kerja pengembang & AI assistant
├── beranda_desktop_1366px.html      # Rancangan Beranda Desktop 1366px (ASLI - jaga utuh)
├── beranda_mobile_360px.html        # Rancangan Beranda Mobile 360px (ASLI - jaga utuh)
├── poliban_portal_design_system.md  # Design System POLIBAN (ASLI - jaga utuh)
├── docs/
│   ├── PRD.md                       # Kebutuhan produk, fitur, RBAC, ERD & kriteria sukses
│   ├── prompt-desain.md             # Token desain & prompt antarmuka halaman lanjutan
│   └── struktur-project.md          # Dokumen struktur folder & arsitektur ini
└── portal-web/                      # [RENCANA] Project aplikasi Laravel 13
```

---

## 2. Rencana Struktur Aplikasi Laravel 13 (`portal-web/`)

```text
portal-web/
├── api/
│   └── index.php                    # Entry point serverless untuk deployment Vercel
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php             # Halaman beranda (data dinamis ringkas)
│   │   │   ├── PortfolioController.php        # Katalog, filter tag, pencarian, detail proyek
│   │   │   ├── NewsController.php             # Daftar & detail berita
│   │   │   ├── AnnouncementController.php     # Daftar & detail pengumuman
│   │   │   └── Admin/
│   │   │       ├── AuthController.php         # Login & logout admin
│   │   │       ├── DashboardController.php    # Statistik ringkas admin
│   │   │       ├── ProjectController.php      # CRUD proyek mahasiswa + upload gambar + tag
│   │   │       ├── TagController.php          # CRUD tag
│   │   │       ├── NewsController.php         # CRUD berita
│   │   │       ├── AnnouncementController.php # CRUD pengumuman
│   │   │       └── ProgramController.php      # CRUD jurusan & program studi
│   │   └── Requests/
│   │       ├── StoreProjectRequest.php        # Validasi tambah proyek
│   │       ├── UpdateProjectRequest.php       # Validasi ubah proyek
│   │       ├── TagRequest.php                 # Validasi tag
│   │       ├── NewsRequest.php                # Validasi berita
│   │       └── AnnouncementRequest.php        # Validasi pengumuman
│   └── Models/
│       ├── User.php
│       ├── Department.php
│       ├── StudyProgram.php
│       ├── Project.php
│       ├── Tag.php
│       ├── News.php
│       └── Announcement.php
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_departments_table.php
│   │   ├── ..._create_study_programs_table.php
│   │   ├── ..._create_projects_table.php
│   │   ├── ..._create_tags_table.php
│   │   ├── ..._create_project_tag_table.php
│   │   ├── ..._create_news_table.php
│   │   └── ..._create_announcements_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── AdminUserSeeder.php      # Akun admin lokal (password dari .env / hanya untuk dev)
│       ├── AcademicSeeder.php       # 5 jurusan & 19 program studi POLIBAN
│       ├── TagSeeder.php            # Contoh tag (Laravel, IoT, Tailwind CSS, MySQL, dll.)
│       ├── ProjectSeeder.php        # Contoh proyek mahasiswa sesuai preview beranda
│       └── ContentSeeder.php        # Contoh berita & pengumuman awal
├── public/
│   └── images/                      # Aset gambar statis kampus (hero, profil, fasilitas)
├── resources/
│   ├── css/
│   │   └── app.css                  # Konfigurasi Tailwind CSS + token desain POLIBAN
│   ├── js/
│   │   └── app.js                   # Inisialisasi Alpine.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php        # Layout publik (sticky header + drawer mobile + footer)
│       │   └── admin.blade.php      # Layout admin (sidebar navy + topbar + flash alert)
│       ├── components/
│       │   ├── project-card.blade.php       # Komponen kartu proyek (reusable di beranda & katalog)
│       │   ├── news-card.blade.php          # Komponen kartu berita
│       │   ├── tag-chip.blade.php           # Komponen pill badge/filter tag
│       │   ├── status-badge.blade.php       # Badge Draft / Published / Penting
│       │   ├── flash-alert.blade.php        # Notifikasi sukses/error (dismissible Alpine.js)
│       │   └── confirm-modal.blade.php      # Modal konfirmasi hapus (Alpine.js)
│       ├── home.blade.php                   # Gabungan responsif 360px & 1366px dari prototipe beranda
│       ├── portfolio/
│       │   ├── index.blade.php              # Katalog portofolio + pencarian + filter tag
│       │   └── show.blade.php               # Detail proyek + proyek terkait
│       ├── news/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── announcements/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── admin/
│           ├── auth/
│           │   └── login.blade.php
│           ├── dashboard.blade.php
│           ├── projects/            # index, create, edit, _form
│           ├── tags/                # index, create, edit
│           ├── news/                # index, create, edit
│           ├── announcements/       # index, create, edit
│           └── programs/            # index, create, edit
├── routes/
│   └── web.php                      # Seluruh route publik dan admin (prefix /admin)
├── storage/
├── .env.example                     # Contoh konfigurasi (MySQL lokal & catatan Supabase PostgreSQL)
├── .gitignore                       # Pastikan .env, vendor/, node_modules/ tidak ter-commit
├── composer.json
├── package.json
├── vercel.json                      # Konfigurasi routing & runtime Vercel
└── vite.config.js
```

---

## 3. Alur Arsitektur Aplikasi

```mermaid
flowchart LR
    U["Pengguna (Mobile 360px / Desktop 1366px)"] --> R["routes/web.php"]
    R --> C["Controller + FormRequest"]
    C --> M["Eloquent Model"]
    M --> D["Database (MySQL Lokal / PostgreSQL Supabase)"]
    C --> S["Storage (Local public / Supabase Storage)"]
    C --> V["Blade View + Tailwind CSS + Alpine.js"]
    V --> U
```

Penjelasan singkat bagi mahasiswa:
- **`routes/web.php`**: peta alamat URL aplikasi (mis. `/`, `/portofolio`, `/portofolio/{slug}`, `/admin/projects`).
- **`Controller`**: menerima request dari pengguna, mengambil/menyimpan data lewat Model, lalu mengirim data ke View.
- **`FormRequest`**: tempat aturan validasi input agar Controller tetap rapi dan mudah dibaca.
- **`Model` (Eloquent)**: penghubung kode PHP ke tabel database, termasuk relasi `belongsToMany` antara `Project` dan `Tag`.
- **`Blade View`**: kerangka HTML dinamis yang memakai class **Tailwind CSS** dan interaksi ringan **Alpine.js**.

---

## 4. Pemetaan File Desain ke File Blade

| File Desain Asli | Hasil di Laravel 13 (Rencana) |
| --- | --- |
| `poliban_portal_design_system.md` | Token warna, font, radius, dan spacing di `resources/css/app.css` |
| `beranda_desktop_1366px.html` + `beranda_mobile_360px.html` | Disatukan menjadi satu tampilan responsif di `resources/views/layouts/app.blade.php` & `resources/views/home.blade.php` |
| Drawer menu JavaScript murni pada versi `360px` | Dikonversi ke **Alpine.js** (`x-data`, `x-show`, `@click`) pada header |
| 3 kartu preview portofolio statis | Komponen dinamis `components/project-card.blade.php` dari database |

---

## 5. Strategi Lingkungan (Lokal vs Produksi)

| Aspek | Pengembangan Lokal | Produksi (Deployment) |
| --- | --- | --- |
| PHP & Web Server | `PHP 8.4.29` (`php artisan serve`) | Vercel (container FrankenPHP / `vercel-php`) |
| Database | MySQL/MariaDB lokal (XAMPP `10.4.32`) | PostgreSQL **Supabase** (`DB_CONNECTION=pgsql`, `sslmode=require`) |
| Media / Upload Gambar | Disk lokal `public` (`storage:link`) | **Supabase Storage** (karena disk Vercel bersifat *read-only*) |
| Asset CSS/JS | `npm run dev` / `npm run build` (Vite) | Hasil build Vite (`public/build/`) |
| Kredensial | File `.env` lokal (tidak masuk Git) | Environment Variables di dashboard Vercel |

---

## 6. Rencana Tahapan Implementasi Berikutnya

Setelah dokumentasi ini disetujui, pengerjaan akan dilakukan bertahap dan terukur:

1. **Inisialisasi project Laravel 13** di `portal-web/`, pasang Tailwind CSS & Alpine.js, dan terapkan design token POLIBAN.
2. **Database & Seeder:** buat migrasi portabel (MySQL & PostgreSQL), model Eloquent beserta relasi, serta seeder awal (jurusan, prodi, tag, contoh proyek, berita, pengumuman, admin lokal).
3. **Halaman Publik:** bangun layout responsif (`360px` & `1366px`), Beranda, Berita, dan Pengumuman.
4. **Modul Portofolio & Filter Tag:** bangun katalog `/portofolio` (pencarian, multi-tag filter, filter prodi, pengurutan, pagination, empty state) dan detail `/portofolio/{slug}`.
5. **Panel Admin:** bangun login/logout, dashboard statistik, serta CRUD Proyek (upload gambar + multi-tag), Tag, Berita, Pengumuman, dan Program Studi.
6. **Pengujian Menyeluruh:** uji fungsional, validasi, RBAC, tampilan `360px` & `1366px`, serta build produksi.
7. **Koneksi Supabase & Deployment Vercel:** uji migrasi ke PostgreSQL Supabase, hubungkan penyimpanan gambar, atur `api/index.php` & `vercel.json`, dan verifikasi live URL.
