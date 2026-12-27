# Laporan Audit & Pengujian Lengkap (`docs/testing.md`)

> **Project:** Portal Politeknik Negeri Banjarmasin (POLIBAN) — Modul Khusus Portofolio Proyek Mahasiswa dengan Tag  
> **Tanggal Audit:** 27 Desember 2026  
> **Lingkungan Lokal:** Windows 11, PHP `8.4.29`, Laravel `13.49.0`, MariaDB `10.4.32` (`portal_poliban`), Node.js `v24.19.0`, Vite `7.3.8`  
> **URL Pengujian:** `http://127.0.0.1:8000`

---

## 1. Ringkasan Eksekutif

Seluruh **18 poin pemeriksaan** telah diuji secara nyata melalui build frontend Vite, inspeksi database MySQL, pengujian otomatis PHPUnit (**11 passed, 100 assertions**), pemeriksaan log aplikasi, serta pengujian langsung di browser pada ukuran layar **Desktop `1366x768`** dan **Mobile `360x800`**.

---

## 2. Daftar Periksa Pengujian (18 Poin)

| No | Aspek yang Diperiksa | Metode Pengujian | Hasil |
| --- | --- | --- | :---: |
| 1 | Semua halaman publik dapat dibuka (`/`, `/berita`, `/berita/{slug}`, `/pengumuman`, `/pengumuman/{slug}`, `/portofolio`, `/portofolio/{slug}`, `/admin/login`) | PHPUnit (`PublicPagesTest`) & Browser | **LULUS** |
| 2 | Navbar dan footer berfungsi (seluruh tautan aktif & drawer mobile Alpine.js terbuka dengan 6 menu) | Browser `1366px` & `360px` | **LULUS** |
| 3 | Berita (2 kartu di beranda + daftar & detail) dan Pengumuman (3 kartu di beranda + daftar & detail) tampil | Browser `1366px` | **LULUS** |
| 4 | Program studi (5 jurusan / 19 prodi) dan Fasilitas kampus tampil lengkap | Browser `1366px` | **LULUS** |
| 5 | Daftar portofolio tampil dari database MySQL (`7` proyek di `student_projects`) | MySQL query, PHPUnit, Browser | **LULUS** |
| 6 | Filter tag berfungsi (uji tag `Python`, `Laravel`, dan kombinasi multi-tag `iot` + `laravel`) | PHPUnit & Browser | **LULUS** |
| 7 | Pencarian proyek berdasarkan judul berfungsi (`?q=Barito`, `?q=Sasirangan`) + *empty state* | PHPUnit & Browser | **LULUS** |
| 8 | Halaman detail proyek (`/portofolio/{slug}`) berfungsi (deskripsi lengkap, tag, tautan proyek, proyek terkait) | PHPUnit & Browser | **LULUS** |
| 9 | Admin dapat login dan logout (`/admin/login`, `/admin/logout`) | PHPUnit (`AdminCrudTest`) & Browser | **LULUS** |
| 10 | CRUD proyek berfungsi (tambah dengan tag, tampil di admin & publik, edit judul, hapus dengan modal konfirmasi) | PHPUnit & Browser | **LULUS** |
| 11 | CRUD tag berfungsi (tambah, edit, hapus dengan modal konfirmasi) | PHPUnit & Browser | **LULUS** |
| 12 | Database MySQL tidak mengalami error (`student_projects`: 7, `tags`: 12, `project_tag`: 25) | MySQL CLI & `laravel.log` | **LULUS** |
| 13 | Tidak ada route yang rusak (`26` route terdaftar rapi di `php artisan route:list`) | Artisan & PHPUnit | **LULUS** |
| 14 | Tidak ada error build frontend (`npm run build` selesai `1.15s`, CSS `58.31 kB`, JS `120.11 kB`) | Vite CLI | **LULUS** |
| 15 | Tampilan desktop `1366px` rapi tanpa *horizontal overflow* (`width = 1351px <= 1366px`), 8 gambar tampil | Browser `1366x768` | **LULUS** |
| 16 | Tampilan mobile `360px` rapi tanpa *horizontal overflow* (`width = 345px <= 360px`) di `/` dan `/portofolio` | Browser `360x800` | **LULUS** |
| 17 | Hak akses admin aman (tamu yang mengakses `/admin`, `/admin/projects`, `/admin/tags` dialihkan ke `/admin/login`) | PHPUnit & Browser | **LULUS** |
| 18 | Project dapat dijalankan secara lokal di `http://127.0.0.1:8000` dengan `0` error konsol & `0` request gagal | Browser & Artisan | **LULUS** |

---

## 3. Hasil Pengujian Otomatis (`php artisan test`)

```text
PASS  Tests\Unit\ExampleTest
✓ that true is true

PASS  Tests\Feature\AdminCrudTest
✓ guest cannot access admin routes
✓ admin can login and logout
✓ admin crud for tags
✓ admin crud for student projects with tags and thumbnail

PASS  Tests\Feature\ExampleTest
✓ the application returns a successful response

PASS  Tests\Feature\PublicPagesTest
✓ all public routes return success
✓ portfolio search tag filter pagination and empty states

PASS  Tests\Feature\StudentProjectDatabaseTest
✓ database tables and columns exist
✓ many to many relationship and cascade delete
✓ validation rules for project and tag

Tests:    11 passed (100 assertions)
Duration: 2.79s
```

---

## 4. Temuan & Perbaikan Selama Pengembangan Hingga Audit

Selama proses pengerjaan hingga audit akhir, ditemukan beberapa masalah yang **telah diperbaiki dan diuji ulang**:

1. **Link gambar eksternal dari ekspor Stitch (`lh3.googleusercontent.com/aida/...`) mengembalikan HTML login Google**
   - **Perbaikan:** Seluruh file rusak dihapus dan diganti menggunakan foto lokal di `portal-web/public/images/` (`hero-poliban.jpg`, `sambutan-kampus.jpg`, `berita-expo.jpg`, `berita-mou.jpg`, `fasilitas-lab.jpg`, `proyek-barito.png`, `proyek-jembatan.png`, `proyek-sasirangan.png`).
   - **Hasil uji ulang:** Seluruh 8 gambar mengembalikan `HTTP 200` dengan tipe MIME valid dan tampil di browser.

2. **Ekstensi file gambar ganda/keliru pada file kiriman (`proyek-barito.jpg.png`, `proyek-sasirangan.svg` berisi PNG)**
   - **Perbaikan:** Diperiksa header byte-nya lalu disimpan dengan ekstensi yang benar (`.png`) di `public/images/` dan diperbarui referensinya.
   - **Hasil uji ulang:** Seluruh thumbnail proyek tampil normal di halaman beranda, katalog, dan detail.

3. **Error `SQLSTATE[HY000] [2002]` saat migrasi awal karena layanan MySQL XAMPP belum aktif**
   - **Perbaikan:** Layanan `mysqld.exe` XAMPP dijalankan pada port `3306` dan database `portal_poliban` dibuat (`utf8mb4_unicode_ci`).
   - **Hasil uji ulang:** `php artisan migrate:fresh --seed` berhasil penuh.

4. **`ExampleTest` gagal setelah `HomeController` dihubungkan ke database (`no such table: student_projects` pada SQLite `:memory:`)**
   - **Perbaikan:** Menambahkan `use RefreshDatabase;` pada `tests/Feature/ExampleTest.php` dan `tests/Feature/StudentProjectDatabaseTest.php`.
   - **Hasil uji ulang:** Seluruh 11 test (`100` assertions) lulus tanpa error baru di `storage/logs/laravel.log`.

---

## 5. Catatan Ruang Lingkup & Kondisi Saat Ini

- **Akun Admin:** Akun uji sementara (`audit@poliban.test`) telah dihapus setelah audit selesai sehingga **tidak ada kredensial tetap di database** (`users = 0`). Untuk masuk ke `/admin/login`, jalankan `php artisan admin:create` di folder `portal-web/`.
- **Konten Berita, Pengumuman & Program Studi:** Sesuai tahapan saat ini, database baru diimplementasikan untuk modul khusus **`student_projects`**, **`tags`**, **`project_tag`**, dan **`users`**, sedangkan Berita, Pengumuman, dan Program Studi masih menggunakan `SamplePortalData.php` (siap dimigrasikan ke tabel database jika dilanjutkan ke tahap berikutnya).
- **Lingkungan Produksi:** Pengujian baru dilakukan di lingkungan lokal (MySQL XAMPP). Pengujian koneksi **PostgreSQL Supabase** dan deployment **Vercel** dilakukan pada tahap deployment berikutnya.
