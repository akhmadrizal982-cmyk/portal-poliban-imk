# AGENTS.md — Panduan Kerja Agen & Pengembang

> **Project:** Portal Institut Informatika (Identitas Institusi: **Politeknik Negeri Banjarmasin / POLIBAN**)  
> **Modul Khusus:** Portofolio Proyek Mahasiswa dengan Tag  
> **Konteks:** Tugas UAS Mata Kuliah Interaksi Manusia dan Komputer (IMK)  
> **Status Saat Ini:** Tahap Dokumentasi Awal (belum membuat aplikasi web Laravel)

File ini berisi aturan wajib yang **harus dipatuhi** oleh siapa pun (pengembang maupun AI assistant) yang mengerjakan repository ini.

---

## 1. Stack Teknologi Wajib

Gunakan hanya stack teknologi berikut sesuai rencana project:

1. **Backend Framework:** **Laravel 13** (PHP minimal `8.3`; komputer lokal saat ini menggunakan **PHP 8.4.29** di `C:\php84`).
2. **Template Engine:** **Blade** (`.blade.php`) dengan pemisahan layout, partial, dan komponen Blade yang rapi.
3. **Styling:** **Tailwind CSS** (terintegrasi via Vite, bukan CDN pada hasil produksi) dengan design token resmi dari `poliban_portal_design_system.md`.
4. **Interaksi Ringan:** **Alpine.js** untuk interaksi sisi klien yang ringan (drawer menu mobile, modal konfirmasi hapus, toggle filter/search mobile, notifikasi toast/dismissible alert). Hindari menambah framework JavaScript besar (React/Vue/Angular) tanpa persetujuan.
5. **Database Pengembangan Lokal:** **MySQL / MariaDB lokal** (XAMPP MariaDB `10.4.32`).
6. **Database Produksi:** **PostgreSQL (Supabase)** — kode dan migrasi wajib kompatibel dengan keduanya sejak awal.
7. **Deployment Target:** **Vercel** (memerlukan konfigurasi khusus `api/index.php` dan `vercel.json` atau container runtime pada tahap deployment).

---

## 2. Aturan Kualitas Kode & Struktur

- Buat kode yang **terstruktur, bersih, konsisten, dan mudah dipahami mahasiswa**.
- Gunakan pola **MVC Laravel standar** (`routes/web.php` → `Controller` → `FormRequest` → `Model` → `Blade View`).
- Hindari *over-engineering* atau pola abstraksi yang rumit jika tidak dibutuhkan oleh fitur di `docs/PRD.md`.
- Berikan nama class, method, route, tabel, kolom, dan variabel yang jelas serta konsisten.
- Gunakan Bahasa Indonesia yang baku dan jelas pada teks antarmuka (UI), label form, pesan validasi, dan dokumentasi.
- Gunakan komentar singkat pada bagian logika penting (misalnya query filter multi-tag atau penyesuaian kompatibilitas PostgreSQL) agar mudah dipelajari.

---

## 3. Aturan Kompatibilitas Database (MySQL Lokal ↔ PostgreSQL Supabase)

- **Wajib** menggunakan **Laravel Migration Schema Builder** dan **Eloquent ORM**; hindari raw SQL khusus MySQL atau PostgreSQL.
- **Jangan** menggunakan tipe kolom `ENUM` mentah di database; gunakan `string` dengan validasi aplikasi agar migrasi aman di MySQL maupun PostgreSQL.
- Untuk pencarian teks (*case-insensitive*), perhatikan perbedaan `LIKE` (MySQL) vs `ILIKE` (PostgreSQL). Gunakan pendekatan aman sesuai driver koneksi (`DB::getDriverName()`) atau normalisasi query yang teruji di kedua database.
- Gunakan `foreignId()->constrained()` dengan `onDelete` yang eksplisit (`cascadeOnDelete()` / `nullOnDelete()`).
- Pastikan seluruh koneksi database, kunci aplikasi, dan kredensial produksi dibaca dari environment variable (`.env`), **bukan** ditulis langsung (*hardcoded*) di kode.
- Perhatikan aturan penyimpanan file: filesystem Vercel bersifat *read-only* (kecuali `/tmp`). Gunakan abstraksi Laravel Storage (`Storage::disk(...)`) agar mudah beralih dari disk lokal (`public`) saat dev ke **Supabase Storage** / object storage saat deploy.

---

## 4. Batasan Wajib & Keselamatan File

- **Jangan membuat fitur yang tidak tercantum dalam `docs/PRD.md` tanpa persetujuan pengguna terlebih dahulu.**
- **Jangan menggunakan data atau kredensial palsu sebagai konfigurasi produksi.** Nilai contoh hanya boleh berada di `.env.example` dengan placeholder jelas (tanpa password/token asli).
- **Jangan pernah meng-commit file `.env`** atau kredensial Supabase/database ke Git.
- **Jangan menghapus, memindahkan, atau menimpa file project yang sudah ada tanpa persetujuan.** File berikut adalah bagian dari hasil pengerjaan pengguna dan wajib dijaga utuh:
  - `beranda_desktop_1366px.html`
  - `beranda_mobile_360px.html`
  - `poliban_portal_design_system.md`
- **Jangan mengklaim sebuah fitur berhasil sebelum benar-benar diuji** (menjalankan migrasi, build aset, membuka route, memeriksa error log, atau menguji tampilan). Jika ada pengujian yang belum bisa dijalankan, sebutkan secara jujur.

---

## 5. Aturan Desain, IMK & Responsivitas

- Ikuti identitas visual **POLIBAN** (Pilihan A yang disetujui) dan seluruh aturan di `poliban_portal_design_system.md` serta `docs/prompt-desain.md`.
- **Wajib responsif pada kedua ukuran target utama:**
  - **Mobile:** `360px` (tanpa horizontal overflow, navigasi drawer berfungsi, target sentuh nyaman).
  - **Desktop:** `1366px` (container terpusat `max-w-[1248px]`, grid 12-kolom proporsional).
- Gunakan **semantic HTML**, label form yang jelas (`<label for="...">`), atribut `alt` pada gambar, kontras warna memadai, indikator fokus keyboard, serta `aria-label` / `aria-expanded` pada kontrol interaktif.
- Sediakan feedback yang jelas untuk setiap aksi pengguna: pesan sukses, pesan error validasi, *empty state* ketika filter/pencarian tidak menemukan proyek, serta modal konfirmasi sebelum menghapus data.

---

## 6. Referensi Dokumen Project

Baca dokumen terkait sebelum mulai membuat kode atau mengubah arsitektur:

| Dokumen | Fungsi |
| --- | --- |
| `docs/PRD.md` | Kebutuhan produk, daftar fitur resmi, hak akses, skema database, dan kriteria keberhasilan |
| `docs/prompt-desain.md` | Token desain, komponen UI, aturan responsivitas `360px`/`1366px`, dan prompt desain halaman |
| `docs/struktur-project.md` | Struktur folder tugas, rencana struktur Laravel 13 (`portal-web/`), dan alur arsitektur |
| `poliban_portal_design_system.md` | Spesifikasi asli warna, tipografi, spacing, shape, dan motion |
| `beranda_desktop_1366px.html` | Rancangan tampilan Beranda versi desktop (`1366px`) |
| `beranda_mobile_360px.html` | Rancangan tampilan Beranda versi mobile (`360px`) |

---

## 7. Lingkungan Pengembangan Terverifikasi

Diperiksa pada `27 Desember 2026`:

- **OS:** Windows 11 64-bit (`NT 10.0.26300.0`)
- **PHP:** `8.4.29` (`C:\php84\php.exe`, ekstensi aktif: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `json`, `mbstring`, `openssl`, `PDO`, `pdo_mysql`, `pdo_pgsql`, `pdo_sqlite`, `pgsql`, `tokenizer`, `xml`, `zip`)
- **Composer:** `2.11.4` (`C:\php84\composer.bat`)
- **Node.js / NPM:** `v24.19.0` / `11.17.0`
- **Git:** `2.56.0.windows.2`
- **Database Lokal:** MariaDB `10.4.32` (melalui XAMPP Control Panel → Start MySQL)

---

## 8. Daftar Periksa Sebelum Menyatakan Selesai

Setiap kali mengimplementasikan fitur di tahap berikutnya, pastikan:

1. Fitur sesuai dengan ruang lingkup di `docs/PRD.md`.
2. Migrasi dan seeder (jika berubah) berhasil dijalankan tanpa error.
3. Aset Tailwind CSS & Alpine.js berhasil di-build via Vite (`npm run build`).
4. Halaman terkait sudah diuji di ukuran layar `360px` dan `1366px`.
5. Tidak ada file lama milik pengguna yang terhapus atau tertimpa.
6. Laporkan secara jujur apa yang sudah diuji dan apa yang masih perlu dicek.
