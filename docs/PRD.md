# Product Requirements Document (PRD)

## Informasi Dokumen

| Atribut | Detail |
| --- | --- |
| **Judul Tugas / Project** | Portal Institut Informatika — Modul Khusus: Portofolio Proyek Mahasiswa dengan Tag |
| **Identitas Institusi di Website** | **Politeknik Negeri Banjarmasin (POLIBAN)** *(disepakati menggunakan desain sistem dan file HTML yang telah dibuat)* |
| **Mata Kuliah** | Interaksi Manusia dan Komputer (IMK) — Project UAS |
| **Teknologi Utama** | Laravel 13, Blade, Tailwind CSS, Alpine.js |
| **Database** | MySQL / MariaDB lokal (dev) & PostgreSQL Supabase (produksi) |
| **Target Deployment** | Vercel |
| **Target Layar Utama** | Mobile `360px` & Desktop `1366px` |
| **Status Dokumen** | Draf Awal — Menunggu Implementasi |

---

## 1. Latar Belakang Project

Portal institusi perguruan tinggi berfungsi sebagai wajah digital resmi sekaligus pusat informasi bagi mahasiswa, calon mahasiswa, dosen, dan mitra industri. Selain memuat profil kampus, program studi, berita, dan pengumuman, perguruan tinggi vokasi seperti **Politeknik Negeri Banjarmasin (POLIBAN)** menghasilkan banyak karya nyata berupa proyek tugas akhir, aplikasi, sistem IoT, desain rekayasa, dan produk digital mahasiswa.

Selama ini, informasi karya mahasiswa sering kali tersebar atau sulit ditelusuri kembali berdasarkan bidang teknologi maupun topik. Akibatnya, calon mahasiswa dan mitra industri kesulitan menemukan contoh kompetensi lulusan secara cepat.

Melalui project UAS IMK ini, dirancang dan nantinya dibangun sebuah **Portal Institusi Perguruan Tinggi dengan Modul Khusus Portofolio Proyek Mahasiswa Berbasis Tag** yang mengutamakan kejelasan navigasi, konsistensi antarmuka, responsivitas di perangkat mobile (`360px`) maupun desktop (`1366px`), serta kemudahan pengelolaan konten oleh admin.

---

## 2. Tujuan Project

1. **Tujuan Akademik (IMK):** Menerapkan prinsip Interaksi Manusia dan Komputer (hierarki visual, konsistensi, kejelasan navigasi, *affordance*, feedback sistem, aksesibilitas dasar, dan desain responsif `360px` & `1366px`).
2. **Tujuan Fungsional:** Menyediakan portal informasi kampus yang terstruktur sekaligus modul **Portofolio Proyek Mahasiswa** yang dapat dicari dan difilter secara cepat menggunakan **tag**.
3. **Tujuan Pengelolaan:** Menyediakan panel **Admin** sederhana dan aman untuk mengelola data portofolio proyek, tag, berita, pengumuman, dan program studi.
4. **Tujuan Teknis:** Membangun aplikasi menggunakan **Laravel 13**, **Blade**, **Tailwind CSS**, dan **Alpine.js** yang berjalan lancar di **MySQL lokal** serta siap bermigrasi ke **PostgreSQL Supabase** dan di-deploy ke **Vercel**.

---

## 3. Pengguna Website

| Kelompok Pengguna | Deskripsi & Kebutuhan Utama |
| --- | --- |
| **Pengunjung Umum / Publik** | Masyarakat umum yang ingin mengenal profil kampus, visi-misi, fasilitas, berita, pengumuman, dan melihat karya mahasiswa. |
| **Calon Mahasiswa** | Mempelajari daftar jurusan & program studi (D3/D4), prospek karya yang dihasilkan mahasiswa, dan informasi penerimaan. |
| **Mitra Industri / Rekruter** | Menelusuri portofolio proyek mahasiswa berdasarkan keahlian/teknologi melalui filter **tag** (mis. `Laravel`, `IoT`, `Tailwind CSS`, `MySQL`, `BIM`) dan membuka detail karya atau tautan demo/repositori. |
| **Admin / Pengelola Portal** | Staf/pengelola yang bertugas menambah, mengubah, mempublikasikan, atau menghapus data portofolio proyek mahasiswa, tag, berita, pengumuman, dan program studi. |

> **Catatan:** Pada versi awal (v1), mahasiswa tidak memiliki akun login mandiri. Data karya mahasiswa diinput dan dikelola oleh Admin. Penambahan peran akun Mahasiswa dapat menjadi pengembangan lanjutan jika disetujui.

---

## 4. Fitur Halaman Publik

Tampilan halaman publik mengacu langsung pada rancangan yang sudah dibuat di `beranda_desktop_1366px.html`, `beranda_mobile_360px.html`, dan `poliban_portal_design_system.md`:

1. **Header Sticky & Navigasi Utama**
   - Brand wordmark resmi `POLIBAN — Politeknik Negeri Banjarmasin` (tanpa logo tiruan).
   - Menu navigasi: **Beranda**, **Profil**, **Akademik**, **Berita**, **Portofolio** (dan tautan **Admin** secara diskret di footer atau route `/admin/login`).
   - Pada layar `360px`, navigasi berubah menjadi tombol menu *hamburger* dengan *drawer* menggunakan **Alpine.js** dan atribut `aria-expanded`.
2. **Halaman Beranda (`/`)**
   - **Hero Section:** Foto gedung kampus dengan *dark navy scrim*, badge institusi, judul utama, ringkasan singkat, tombol `Jelajahi Kampus` dan `Portofolio Mahasiswa`.
   - **Sambutan Institusi (`#profil`):** Foto pimpinan, judul sambutan, paragraf sambutan, identitas direktorat, dan badge akreditasi BAN-PT.
   - **Berita Terbaru (`#berita`):** Menampilkan berita terbaru yang dipublikasikan (maks. 2 kartu di beranda desktop / ringkas di mobile) beserta tautan ke daftar & detail berita.
   - **Pengumuman Resmi:** Daftar pengumuman terbaru (maks. 3 di beranda desktop / ringkas di mobile) dengan penanda badge `Penting` bila diperlukan.
   - **Visi & Misi:** Band latar biru tua (`primary-container`) dengan kartu Visi dan daftar Misi berikon centang emas.
   - **Program Studi Unggulan (`#akademik`):** Ringkasan 5 jurusan & program studi (D3 & D4) dalam grid kartu responsif, ditambah kartu sorotan panduan kurikulum & akreditasi.
   - **Fasilitas Kampus:** Informasi ringkas sarana prasarana (Laboratorium Terpadu, Bengkel Rekayasa, Perpustakaan Digital, Gedung Serbaguna) beserta foto.
   - **Preview Portofolio Proyek Mahasiswa (`#portofolio`):** Menampilkan maksimal 3 proyek unggulan/terbaru berstatus `published` dengan tag teknologi, tautan `Lihat Detail`, dan tombol `Lihat Semua Portofolio`.
3. **Halaman Berita & Pengumuman**
   - `/berita` — Daftar berita terpublikasi dengan pagination dan pencarian sederhana.
   - `/berita/{slug}` — Detail artikel berita lengkap (judul, kategori, tanggal format Indonesia, gambar, isi berita).
   - `/pengumuman` — Daftar pengumuman resmi terpublikasi dengan penanda prioritas `Penting`.
   - `/pengumuman/{slug}` — Detail pengumuman.
4. **Footer Institusi**
   - Identitas Politeknik Negeri Banjarmasin, alamat kampus (Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin Utara), tautan navigasi cepat, kontak resmi (email & telepon), hak cipta, dan tautan akses pengelola (`/admin/login`).

---

## 5. Fitur Portofolio Proyek Mahasiswa (Modul Khusus)

1. **Halaman Katalog Portofolio (`/portofolio`)**
   - Menampilkan proyek mahasiswa yang berstatus **`published`** saja (proyek `draft` tersembunyi dari publik).
   - **Grid responsif:** 1 kolom (`360px`), 2 kolom (`md`), 3 kolom (`lg` / `1366px`).
   - Setiap kartu proyek menampilkan: gambar thumbnail, label program studi, judul proyek, nama mahasiswa (dan tahun/angkatan), maksimal beberapa badge tag (dapat diklik), serta tautan `Lihat Detail`.
   - **Pencarian kata kunci** berdasarkan judul proyek, ringkasan, nama mahasiswa, atau nama program studi.
   - **Filter program studi** (dropdown pilihan jurusan/prodi).
   - **Pengurutan sederhana:** Terbaru (default), Judul A–Z, atau Tahun terbaru.
   - **Pagination** yang mempertahankan parameter query filter/pencarian aktif (`withQueryString()`).
   - **Empty state** informatif ketika tidak ada proyek yang cocok dengan kombinasi pencarian/tag, lengkap dengan tombol `Reset Filter`.
2. **Halaman Detail Proyek (`/portofolio/{slug}`)**
   - Breadcrumb (`Beranda / Portofolio / Judul Proyek`).
   - Gambar utama proyek (rasio konsisten dan `alt` deskriptif).
   - Informasi metadata: judul, nama mahasiswa, program studi, jurusan, tahun pembuatan, tanggal publikasi.
   - Daftar **tag proyek** yang dapat diklik untuk membuka daftar proyek lain dengan tag tersebut.
   - Ringkasan singkat & deskripsi lengkap proyek (alur masalah, solusi, fitur/teknologi utama).
   - Tautan eksternal opsional: **Live Demo** dan **Source Code / Repositori** (hanya ditampilkan jika diisi oleh admin).
   - Bagian **Proyek Terkait** (maksimal 3 proyek lain yang memiliki tag serupa).
   - Tombol jelas: `Kembali ke Portofolio`.

---

## 6. Fitur Tag dan Filter

1. **Relasi Many-to-Many:** Satu proyek dapat memiliki banyak tag, dan satu tag dapat digunakan oleh banyak proyek (tabel pivot `project_tag`).
2. **Chip Filter Tag Interaktif:**
   - Menampilkan daftar tag aktif yang memiliki proyek terpublikasi.
   - Mendukung **filter satu tag maupun kombinasi multi-tag** melalui URL query parameter (contoh: `/portofolio?tags[]=laravel&tags[]=iot`), sehingga tautan hasil filter dapat disalin, di-refresh, atau di-bookmark tanpa kehilangan state.
   - Menampilkan status visual jelas pada tag yang sedang aktif (warna `light-primary` / `light-secondary` kontras tinggi).
   - Menyediakan **tombol `Reset Filter`** dan ringkasan hasil (contoh: `Menampilkan 3 proyek untuk tag: Laravel, IoT`).
   - Pada layar `360px`, daftar chip tag dapat di-wrap dengan rapi atau menggunakan panel toggle Alpine.js agar tidak memenuhi tinggi layar secara berlebihan.
3. **Navigasi Tag Lintas Halaman:** Mengklik badge tag pada kartu di Beranda maupun di halaman Detail Proyek langsung mengarahkan pengguna ke `/portofolio?tags[]={slug}`.
4. **Jumlah Proyek per Tag:** Setiap tag pada area filter dapat menampilkan jumlah proyek `published` terkait (format angka `tabular-nums`).
5. **Integritas Slug Tag:** Nama dan `slug` tag wajib unik (tidak duplikat, dinormalisasi huruf kecil dan tanda hubung).

---

## 7. Fitur Admin

Seluruh route admin berada di bawah prefix `/admin` dan dilindungi middleware autentikasi.

1. **Autentikasi Admin**
   - `/admin/login` — Form login (email & password), pesan error jelas jika gagal, proteksi CSRF dan rate limiting dasar.
   - Logout aman (`POST /admin/logout`) dengan invalidasi session.
2. **Dashboard Admin (`/admin`)**
   - Kartu statistik ringkas (`tabular-nums`): Total Proyek (`published` & `draft`), Total Tag, Total Berita, Total Pengumuman, Total Program Studi.
   - Tabel daftar 5 proyek terbaru dengan akses cepat ke tombol Edit/Lihat.
3. **Manajemen Portofolio Proyek (`/admin/projects`)**
   - Daftar proyek dengan pencarian, filter status (`all`/`draft`/`published`), filter prodi, dan pagination.
   - **Tambah & Edit Proyek:** input judul (auto-generate slug unik), nama mahasiswa, NIM (opsional), pilihan program studi, tahun, ringkasan, deskripsi lengkap, upload/ganti gambar (validasi tipe `jpg/jpeg/png/webp` dan batas ukuran mis. `2 MB`), tautan demo & repositori (opsional, validasi URL), centang **multi-tag**, penanda **Proyek Unggulan (Featured)** untuk preview beranda, dan status (`draft` / `published`).
   - **Hapus Proyek:** dengan **modal konfirmasi Alpine.js** sebelum menghapus data dan file gambar terkait.
4. **Manajemen Tag (`/admin/tags`)**
   - Daftar tag beserta jumlah proyek yang menggunakan tag tersebut.
   - **Tambah & Edit Tag:** nama tag dan slug otomatis unik (validasi duplikasi).
   - **Hapus Tag:** dengan modal konfirmasi Alpine.js yang menampilkan peringatan jika tag masih terhubung ke proyek.
5. **Manajemen Berita (`/admin/news`)**
   - CRUD lengkap: judul, slug, kategori, ringkasan, isi berita, gambar (opsional), tanggal terbit, dan status (`draft` / `published`).
6. **Manajemen Pengumuman (`/admin/announcements`)**
   - CRUD lengkap: judul, slug, ringkasan, isi pengumuman, penanda `Penting` (`is_important`), tanggal terbit, dan status (`draft` / `published`).
7. **Manajemen Jurusan & Program Studi (`/admin/programs`)**
   - CRUD sederhana untuk data jurusan (ikon Material Symbols, nama, deskripsi ringkas) dan program studi (jenjang `D3`/`D4`, nama, kode opsional) agar daftar akademik di beranda dan dropdown proyek konsisten.

---

## 8. Hak Akses Pengguna

| Fitur / Aksi | Pengunjung Publik | Admin |
| --- | :---: | :---: |
| Melihat Beranda, Profil, Akademik, Visi-Misi, Fasilitas | ✅ | ✅ |
| Melihat daftar & detail Berita / Pengumuman (`published`) | ✅ | ✅ |
| Melihat katalog & detail Portofolio (`published`) | ✅ | ✅ |
| Mencari proyek & memfilter berdasarkan tag / program studi | ✅ | ✅ |
| Melihat proyek berstatus `draft` | ❌ | ✅ |
| Mengakses Dashboard `/admin` | ❌ | ✅ |
| Tambah / Edit / Hapus / Publish Portofolio Proyek | ❌ | ✅ |
| Tambah / Edit / Hapus Tag | ❌ | ✅ |
| Tambah / Edit / Hapus Berita & Pengumuman | ❌ | ✅ |
| Kelola Jurusan & Program Studi | ❌ | ✅ |
| Login / Logout Admin | Login saja | ✅ |

> **Aturan keamanan:** Setiap route mutasi (`POST`, `PUT`, `PATCH`, `DELETE`) pada area `/admin` wajib melewati middleware `auth`, proteksi `@csrf`, dan validasi melalui `FormRequest`.

---

## 9. Kebutuhan Database

### 9.1 Strategi Dual-Database (MySQL Lokal → PostgreSQL Supabase)
- Pengembangan awal menggunakan **MySQL/MariaDB lokal** (XAMPP).
- Produksi menggunakan **PostgreSQL di Supabase** (`sslmode=require`).
- Seluruh skema dibuat dengan **Laravel Migrations** tanpa tipe data atau sintaks spesifik satu DBMS (hindari `ENUM` DB mentah; gunakan `string`).
- Untuk data awal demo/testing lokal, gunakan Laravel **Database Seeder** (`php artisan db:seed`). Jangan menyimpan password asli atau kredensial produksi di dalam repository.

### 9.2 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        timestamps created_updated
    }
    DEPARTMENTS {
        bigint id PK
        string name
        string slug UK
        string icon
        text description
        int sort_order
        timestamps created_updated
    }
    STUDY_PROGRAMS {
        bigint id PK
        bigint department_id FK
        string name
        string slug UK
        string degree_level
        timestamps created_updated
    }
    PROJECTS {
        bigint id PK
        bigint study_program_id FK
        bigint created_by FK
        string title
        string slug UK
        string student_name
        string student_nim
        int year
        text summary
        text description
        string thumbnail_path
        string demo_url
        string repo_url
        boolean is_featured
        string status
        timestamp published_at
        timestamps created_updated
    }
    TAGS {
        bigint id PK
        string name UK
        string slug UK
        timestamps created_updated
    }
    PROJECT_TAG {
        bigint project_id FK
        bigint tag_id FK
    }
    NEWS {
        bigint id PK
        bigint created_by FK
        string title
        string slug UK
        string category
        text excerpt
        text content
        string image_path
        string status
        timestamp published_at
        timestamps created_updated
    }
    ANNOUNCEMENTS {
        bigint id PK
        bigint created_by FK
        string title
        string slug UK
        text excerpt
        text content
        boolean is_important
        string status
        timestamp published_at
        timestamps created_updated
    }

    DEPARTMENTS ||--o{ STUDY_PROGRAMS : memiliki
    STUDY_PROGRAMS ||--o{ PROJECTS : menaungi
    USERS ||--o{ PROJECTS : mengelola
    PROJECTS ||--o{ PROJECT_TAG : diberi
    TAGS ||--o{ PROJECT_TAG : mengelompokkan
    USERS ||--o{ NEWS : menulis
    USERS ||--o{ ANNOUNCEMENTS : menerbitkan
```

### 9.3 Ringkasan Tabel Utama & Aturan Integritas

| Tabel | Tujuan | Catatan Kolom & Relasi Penting |
| --- | --- | --- |
| `users` | Akun pengelola (admin) | `email` unik, `password` ter-hash, `role` default `'admin'` |
| `departments` | Data jurusan (5 jurusan POLIBAN) | `slug` unik, `icon` (nama ikon Material Symbols), `sort_order` |
| `study_programs` | Program studi D3/D4 | `department_id` FK (`cascadeOnDelete`), `degree_level` (`D3` / `D4`) |
| `projects` | Data portofolio proyek mahasiswa | `study_program_id` FK (`restrictOnDelete` atau `nullOnDelete`), `created_by` FK (`nullOnDelete`), `slug` unik, `status` (`draft`/`published`), indeks pada `status`, `is_featured`, `year`, `published_at` |
| `tags` | Master tag teknologi/topik | `name` unik, `slug` unik |
| `project_tag` | Pivot many-to-many proyek ↔ tag | Primary key gabungan (`project_id`, `tag_id`), keduanya `cascadeOnDelete` |
| `news` | Berita kampus | `slug` unik, `status` (`draft`/`published`), `published_at` |
| `announcements` | Pengumuman resmi | `slug` unik, `is_important` boolean, `status` (`draft`/`published`) |
| Tabel bawaan Laravel | Sistem framework | `migrations`, `sessions`, `cache`, `cache_locks`, `password_reset_tokens` |

> **Catatan Penyimpanan Gambar:** Kolom `thumbnail_path` dan `image_path` menyimpan path relatif (bukan URL localhost hardcoded), sehingga URL dapat dihasilkan via `Storage::url()` baik saat memakai disk `public` lokal maupun Supabase Storage di produksi.

---

## 10. Kebutuhan Non-Fungsional & IMK

1. **Responsivitas:** Tampilan bersih tanpa *horizontal scroll* pada **`360px` (mobile)** dan **`1366px` (desktop)**, serta transisi rapi di ukuran tablet.
2. **Usability & IMK:** Navigasi konsisten, label tombol berupa kata kerja yang jelas (`Jelajahi Kampus`, `Lihat Detail`, `Kembali ke Portofolio`, `Simpan Proyek`, `Reset Filter`), konfirmasi sebelum hapus, pesan error validasi mudah dipahami dalam Bahasa Indonesia.
3. **Aksesibilitas Dasar:** Kontras warna memenuhi keterbacaan, semantic landmark (`header`, `nav`, `main`, `section`, `article`, `footer`), focus ring terlihat, atribut `alt` dan `aria-label` lengkap.
4. **Keamanan Dasar:** Password ter-hash, CSRF token aktif, validasi input server-side via `FormRequest`, escaping output Blade (`{{ }}`), validasi MIME/ekstensi gambar yang diunggah, tidak ada kredensial di Git.
5. **Kinerja:** Eager loading (`with(['studyProgram', 'tags'])`) untuk mencegah masalah *N+1 query*, pagination pada katalog dan tabel admin.

---

## 11. Kriteria Keberhasilan Project

Project dianggap selesai dan siap dipresentasikan pada UAS IMK apabila seluruh kriteria berikut terpenuhi dan **telah diuji**:

- [ ] Seluruh fitur halaman publik (Beranda, Profil, Visi-Misi, Program Studi, Fasilitas, Berita, Pengumuman, Preview Portofolio) tampil rapi sesuai desain sistem POLIBAN.
- [ ] Halaman `/portofolio` menampilkan data proyek `published` dari database dengan pagination.
- [ ] Filter **tag** (tunggal & multi-tag), filter program studi, pencarian kata kunci, pengurutan, dan tombol `Reset Filter` berfungsi akurat dan tersimpan di URL query string.
- [ ] Mengklik badge tag pada kartu proyek atau halaman detail mengarahkan ke hasil filter yang benar.
- [ ] Halaman detail proyek menampilkan metadata lengkap, tag, deskripsi, tautan opsional, dan proyek terkait.
- [ ] Login/logout admin berfungsi; pengguna tanpa login tidak dapat mengakses `/admin/*`.
- [ ] Admin dapat melakukan CRUD lengkap untuk **Proyek (termasuk multi-tag & upload gambar)**, **Tag**, **Berita**, **Pengumuman**, serta **Jurusan/Program Studi** dengan validasi dan modal konfirmasi hapus.
- [ ] Perubahan status `draft` ↔ `published` benar-benar menyembunyikan/menampilkan item di halaman publik.
- [ ] Seluruh tampilan lolos pengujian visual di lebar layar **`360px`** dan **`1366px`** tanpa elemen terpotong atau overflow.
- [ ] Migrasi & seeder berjalan bersih di **MySQL lokal** dan diuji kompatibilitasnya pada **PostgreSQL Supabase**.
- [ ] Aplikasi berhasil di-build (`npm run build`) dan siap/berhasil di-deploy ke **Vercel** dengan environment variable produksi asli (bukan placeholder).
- [ ] Ketiga file asli pengguna (`beranda_desktop_1366px.html`, `beranda_mobile_360px.html`, `poliban_portal_design_system.md`) tetap utuh dan tidak rusak.

---

## 12. Di Luar Cakupan (Out of Scope v1)

Fitur berikut **tidak termasuk** dalam versi awal dan tidak boleh ditambahkan tanpa persetujuan pengguna:

- Pendaftaran akun publik / login mahasiswa mandiri.
- Sistem komentar, rating, like, atau bookmark oleh pengunjung.
- Dark mode switcher *(token warna dark sudah tersedia di design system, namun tampilan default dan cakupan UAS fokus pada light mode)*.
- Fitur real-time chat, notifikasi push, atau queue worker background.
- Integrasi pembayaran atau SIAKAD eksternal.
