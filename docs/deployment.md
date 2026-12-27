# Panduan Deployment Online (`docs/deployment.md`)

> **Project:** Portal Politeknik Negeri Banjarmasin (POLIBAN) — Modul Portofolio Proyek Mahasiswa dengan Tag  
> **Target Database Produksi:** PostgreSQL (**Supabase**)  
> **Target Hosting:** **Vercel**  
> **Status Saat Ini:** Siap konfigurasi deployment (**belum di-deploy ke server produksi online**)

---

## 1. Pemeriksaan Kompatibilitas

| Komponen | Kondisi Saat Ini | Kompatibilitas Supabase & Vercel |
| --- | --- | --- |
| **Laravel & PHP** | Laravel `13.49.0`, PHP `8.4.29` | Siap dijalankan di Vercel dengan runtime `vercel-php@0.8.0` (atau container Docker/FrankenPHP). |
| **Migrations** | 6 file migrasi Schema Builder standar (tanpa `ENUM` atau raw SQL spesifik MySQL) | **Kompatibel 100%** dengan PostgreSQL Supabase. |
| **Pencarian Teks** | `StudentProject::scopeSearch()` & `PortfolioController` memeriksa `DB::getDriverName() === 'pgsql'` untuk memakai `ILIKE` | **Kompatibel** dengan MySQL (`LIKE`) dan PostgreSQL (`ILIKE`). |
| **Koneksi Database Lokal** | `.env` lokal tetap memakai `mysql` (`portal_poliban`) | **Tidak terganggu** oleh konfigurasi Vercel (`VERCEL` env hanya aktif di cloud). |
| **Keamanan Secret** | `.gitignore` mengabaikan `.env`; `.env.example` hanya berisi placeholder | **Aman** untuk di-push ke GitHub. |

---

## 2. Keterbatasan Laravel di Vercel & Solusinya

Vercel dirancang untuk arsitektur *serverless* Node.js, sehingga ada **4 keterbatasan penting** saat menjalankan Laravel 13 yang wajib diketahui:

1. **Filesystem Bersifat Read-Only (kecuali `/tmp`):**
   - Laravel tidak bisa menulis cache, view terkompilasi, atau log ke folder `storage/` bawaan.
   - **Solusi yang sudah disiapkan:** [api/index.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/api/index.php) dan [bootstrap/app.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/bootstrap/app.php) otomatis mengarahkan `storage` dan cache ke `/tmp/storage` saat `VERCEL` aktif, serta gunakan `LOG_CHANNEL=stderr` di Vercel.
2. **Session & Cache Driver:**
   - `SESSION_DRIVER=file` tidak bertahan antar-request *serverless*.
   - **Solusi:** Di Vercel Environment Variables, gunakan **`SESSION_DRIVER=database`** (setelah migrasi tabel `sessions` dijalankan di Supabase) atau **`SESSION_DRIVER=cookie`**, dan **`CACHE_STORE=array`** atau **`database`**.
3. **Upload Gambar Thumbnail (`storage/app/public`):**
   - File yang diunggah ke disk lokal di Vercel hanya tersimpan sementara di `/tmp` dan akan hilang saat fungsi *serverless* restart.
   - **Solusi:** Gunakan **Supabase Storage** (atau S3-compatible object storage) untuk upload baru di produksi, sedangkan 8 gambar bawaan di `public/images/` aman karena ikut ter-deploy sebagai aset statis.
4. **Runtime PHP 8.4 Komunitas (`vercel-php`):**
   - File [vercel.json](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/vercel.json) menggunakan runtime komunitas `vercel-php@0.8.0`. Jika pada saat build di Vercel terjadi kendala versi PHP/ekstensi pada runtime komunitas tersebut, opsi yang sepenuhnya stabil adalah:
     - Menggunakan **Dockerfile (FrankenPHP / PHP 8.4)**, atau
     - Menghosting backend Laravel di platform ramah PHP/Laravel (seperti **Railway**, **Render**, atau **Fly.io**) sambil tetap memakai database **PostgreSQL Supabase**.

---

## 3. File Konfigurasi yang Sudah Disiapkan

1. [portal-web/api/index.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/api/index.php) — *Entry point serverless* Vercel yang menyiapkan direktori `/tmp/storage/*` lalu meneruskan request ke `public/index.php`.
2. [portal-web/vercel.json](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/vercel.json) — Mengarahkan aset statis (`/build/*`, `/images/*`, `/favicon.ico`) ke `public/`, menjalankan `npm run build`, dan meneruskan route dinamis ke `/api/index.php`.
3. [portal-web/bootstrap/app.php](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/bootstrap/app.php) — Mengaktifkan `$app->useStoragePath('/tmp/storage')` khusus saat berjalan di Vercel.
4. [portal-web/.env.example](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/.env.example) — Contoh variabel lingkungan aman (MySQL lokal + komentar placeholder PostgreSQL Supabase, **tanpa password/key asli**).
5. [.gitignore](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/.gitignore) & [portal-web/.gitignore](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/portal-web/.gitignore) — Memastikan `.env`, `vendor/`, `node_modules/`, dan log tidak pernah masuk ke Git.

---

## 4. Langkah Manual yang Harus Kamu Lakukan

### Langkah A — Buat Database PostgreSQL di Supabase
1. Daftar/masuk ke **https://supabase.com**, lalu klik **New Project**.
2. Isi nama project (mis. `portal-poliban`), buat **Database Password** yang kuat (simpan baik-baik), pilih region terdekat (mis. **Singapore / `ap-southeast-1`**), lalu tunggu hingga project aktif.
3. Di dashboard Supabase, klik tombol **Connect** (atau masuk ke **Project Settings → Database**).
4. Pilih metode koneksi **Session Pooler** (port **`5432`** — direkomendasikan agar kompatibel penuh dengan PDO Laravel). Catat nilai berikut:
   - `Host` (contoh pola: `aws-0-ap-southeast-1.pooler.supabase.com`)
   - `Port` (`5432`)
   - `Database` (`postgres`)
   - `User` (contoh pola: `postgres.<project-ref>`)
   - `Password` (password database yang kamu buat di langkah 2)

### Langkah B — Jalankan Migrasi & Buat Admin ke Supabase (dari Komputer Lokal)
> **Penting:** Jangan mengubah `.env` lokal secara permanen jika kamu masih ingin memakai MySQL lokal. Kamu bisa mengisi koneksi Supabase sementara di terminal PowerShell hanya untuk menjalankan migrasi:

```powershell
cd "c:\Users\USER\Downloads\folder tugas IMK\portal-web"

# Uji & jalankan migrasi + seeder ke Supabase (ganti placeholder dengan data asli dari Supabase)
$env:DB_CONNECTION="pgsql"
$env:DB_HOST="HOST_SUPABASE_KAMU"
$env:DB_PORT="5432"
$env:DB_DATABASE="postgres"
$env:DB_USERNAME="USER_SUPABASE_KAMU"
$env:DB_PASSWORD="PASSWORD_SUPABASE_KAMU"
$env:DB_SSLMODE="require"

php artisan migrate --seed --force
php artisan admin:create
```
*(Setelah selesai, tutup terminal tersebut agar variabel sementara hilang dan `.env` lokal tetap terhubung ke MySQL XAMPP.)*

### Langkah C — Push Project ke GitHub
1. Buat repository baru di **GitHub** (mis. `portal-poliban-imk`).
2. Pastikan `.env` **tidak ikut ter-commit** (`git status` tidak boleh menampilkan `.env`):
   ```powershell
   cd "c:\Users\USER\Downloads\folder tugas IMK"
   git init
   git status
   git add .
   git commit -m "Initial commit Portal POLIBAN Laravel 13"
   git branch -M main
   git remote add origin https://github.com/USERNAME_KAMU/portal-poliban-imk.git
   git push -u origin main
   ```

### Langkah D — Deploy ke Vercel
1. Masuk ke **https://vercel.com** menggunakan akun GitHub.
2. Klik **Add New... → Project**, lalu pilih repository `portal-poliban-imk`.
3. Pada bagian **Root Directory**, klik **Edit** dan pilih **`portal-web`** (sangat penting karena project Laravel berada di dalam subfolder `portal-web/`).
4. Buka bagian **Environment Variables** dan masukkan variabel berikut satu per satu:
   - `APP_NAME` = `Portal POLIBAN`
   - `APP_ENV` = `production`
   - `APP_DEBUG` = `false`
   - `APP_KEY` = *(jalankan `php artisan key:generate --show` di lokal lalu salin hasilnya ke sini)*
   - `APP_URL` = `https://nama-project-kamu.vercel.app` *(perbarui setelah URL Vercel jadi)*
   - `APP_LOCALE` = `id`
   - `LOG_CHANNEL` = `stderr`
   - `SESSION_DRIVER` = `database` *(atau `cookie`)*
   - `CACHE_STORE` = `database`
   - `DB_CONNECTION` = `pgsql`
   - `DB_HOST` = *(Host Session Pooler Supabase)*
   - `DB_PORT` = `5432`
   - `DB_DATABASE` = `postgres`
   - `DB_USERNAME` = *(User Supabase)*
   - `DB_PASSWORD` = *(Password Supabase)*
   - `DB_SSLMODE` = `require`
5. Klik **Deploy** dan tunggu proses build selesai.

### Langkah E — Verifikasi Setelah Deploy
Setelah Vercel memberikan URL live (`https://....vercel.app`), periksa:
- Halaman `/` tampil lengkap beserta gambar & CSS Vite.
- Halaman `/portofolio` menampilkan 7 proyek dari Supabase, filter tag & pencarian bekerja.
- Halaman `/admin/login` dapat dimasuki menggunakan akun admin yang dibuat di Langkah B.
