# Panduan & Prompt Desain Antarmuka

Dokumen ini menjadi panduan visual dan kumpulan **prompt desain siap pakai** untuk seluruh halaman **Portal Politeknik Negeri Banjarmasin (POLIBAN)** — modul khusus **Portofolio Proyek Mahasiswa dengan Tag**. Seluruh token warna, tipografi, spasi, dan gaya komponen mengacu langsung pada [poliban_portal_design_system.md](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/poliban_portal_design_system.md), [beranda_desktop_1366px.html](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/beranda_desktop_1366px.html), dan [beranda_mobile_360px.html](file:///c:/Users/USER/Downloads/folder%20tugas%20IMK/beranda_mobile_360px.html).

---

## 1. Identitas Visual & Prinsip Desain (IMK)

- **Karakter visual:** Resmi, akademik, modern, bersih, dan mudah dipindai (*scannable*).
- **Mode tampilan default:** **Light mode**.
- **Gaya permukaan:** *Flat matte* tanpa bayangan berat (*shadowless*), mengandalkan perbedaan bidang warna halus dan garis tepi tipis `1px` (`#C4C6D0`).
- **Wordmark institusi:** Gunakan wordmark `POLIBAN` dan nama lengkap `Politeknik Negeri Banjarmasin` dengan kotak ikon `school` berbingkai emas (`#C59B27`). Jangan membuat lambang/logo institusi tiruan.
- **Bahasa & nada tulisan:** Bahasa Indonesia baku, lugas, dan informatif. Gunakan kata kerja jelas pada tombol (`Jelajahi Kampus`, `Lihat Detail`, `Reset Filter`, `Simpan Proyek`, `Kembali ke Portofolio`).
- **Format data:** Tanggal Indonesia (`26 Desember 2026`), angka statistik dan jumlah tag menggunakan `tabular-nums`.

---

## 2. Design Tokens Utama

### 2.1 Palet Warna (Light Mode)

| Token | Hex | Penggunaan |
| --- | --- | --- |
| `light-primary` | `#00163C` | Header logo, judul utama, footer, tombol aktif kuat |
| `light-primary-container` | `#0F2B5B` | Hero fallback, band Visi & Misi, sidebar admin |
| `light-secondary` | `#295EA8` | Tautan interaktif, kicker seksi, tombol aksi sekunder, chip aktif |
| `light-secondary-container` | `#D6E3FF` | Latar pill badge prodi & chip tag non-aktif |
| `light-on-secondary-container` | `#002F64` | Teks di dalam pill badge / tag |
| `gold` | `#C59B27` | Aksen emas terbatas (indikator menu aktif, tombol utama hero, garis ikon) |
| `gold-soft` / `on-gold-soft` | `#FFEFD2` / `#3E2E00` | Badge sorotan (`Penting`, kicker hero) |
| `light-background` / `light-surface` | `#F7F9FB` | Latar halaman utama |
| `light-surface-container-lowest` | `#FFFFFF` | Latar kartu, header sticky, input form |
| `light-surface-container-low` | `#F2F4F6` | Footer kartu, kartu jurusan, latar tabel striping |
| `light-on-surface` | `#191C1E` | Teks utama |
| `light-on-surface-variant` | `#44474F` | Teks sekunder / deskripsi |
| `light-outline-variant` | `#C4C6D0` | Garis pemisah & border kartu (`1px`) |
| `success` / `success-soft` | `#15803D` / `#DCFCE7` | Status `Published`, alert sukses |
| `warning` / `warning-soft` | `#B45309` / `#FEF3C7` | Status `Draft`, peringatan |
| `light-error` / `light-error-container` | `#BA1A1A` / `#FFDAD6` | Error validasi form, aksi hapus |

### 2.2 Tipografi

| Peran | Font Family | Ukuran & Bobot (Desktop / Mobile) |
| --- | --- | --- |
| Display Hero | **Red Hat Text** | `48px` Bold (`display-lg`) / `30px` Bold (`display-lg-mobile`) |
| Headline Seksi | **Red Hat Text** | `32px` Bold (`headline-lg`) / `26px` Bold (`display-md-mobile`) |
| Judul Kartu | **Red Hat Text** | `18px` SemiBold (`title-lg`) / `16px` SemiBold (`title-md`) |
| Body / Paragraf | **Instrument Sans** | `16px` (`body-lg`) & `14px` (`body-md`), Regular `400` |
| Navigasi & Tombol | **Instrument Sans** | `14px` SemiBold (`label-lg`) |
| Kicker, Tanggal, Tag, Kode | **Red Hat Mono** | `12px` Medium (`label-md` / `label-sm`) |

**Ikonografi:** **Material Symbols Outlined** (`display: inline-block`, ukuran `1em`, selaras tengah vertikal dengan teks).

### 2.3 Grid, Radius & Transisi

- **Desktop (`1366px`):** container `max-w-[1248px] mx-auto px-6`, grid `12-column` (`gap-6`).
- **Mobile (`360px`):** `px-4`, layout satu kolom vertikal tanpa horizontal overflow.
- **Radius:** kartu & gambar `8px` (`rounded`), tombol & input `6px`, badge & filter chip `9999px` (`rounded-full`).
- **Transisi:** `150ms ease-out` untuk hover/focus (warna, border, opacity); `220ms cubic-bezier(0.2, 0, 0, 1)` untuk kemunculan drawer/modal. Tanpa animasi memantul atau berulang.

---

## 3. Komponen UI Standar

1. **Header Sticky:** tinggi `80px` desktop / `64px` mobile, latar `#FFFFFF`, border bawah `#C4C6D0`. Indikator halaman aktif berupa garis bawah emas `border-b-2 border-gold`. Mobile memakai drawer **Alpine.js** (`x-data="{ open: false }"`, `aria-expanded`).
2. **Tombol:**
   - *Primary (Hero CTA):* `bg-gold text-on-gold` (`#C59B27` / `#191C1E`).
   - *Primary (Aksi Portal/Admin):* `bg-light-primary text-white` atau `bg-light-secondary text-white`.
   - *Secondary / Outline:* `bg-white border border-light-outline-variant text-light-primary`.
   - *Danger (Hapus):* `bg-light-error text-white`.
3. **Kartu Portofolio (`card-action`):** latar putih, border `1px` `#C4C6D0`, thumbnail `aspect-[16/10]` / `h-48 object-cover`, label prodi (`Red Hat Mono`), judul (`Red Hat Text`), nama mahasiswa & tahun, daftar chip tag (`rounded-full`), footer kartu `#F2F4F6` dengan tautan `Lihat Detail →`.
4. **Chip Tag & Filter:**
   - *Non-aktif:* `bg-light-secondary-container text-light-on-secondary-container hover:border-light-secondary`.
   - *Aktif:* `bg-light-primary text-white` (dengan ikon kecil `close` atau `check`).
5. **Form Input & Validasi:** tinggi nyaman (`min-h-[44px]` pada mobile), `<label>` selalu terlihat di atas input, teks error berwarna `#BA1A1A` tepat di bawah field terkait.
6. **Empty State:** kartu berbingkai putus-putus/tipis dengan ikon `search_off`, judul singkat, penjelasan, dan tombol `Reset Filter`.
7. **Modal Konfirmasi Hapus (Alpine.js):** overlay gelap tipis, kartu putih berbingkai tegas, menyebutkan nama item yang akan dihapus, tombol `Batal` dan `Ya, Hapus`.

---

## 4. Prompt Desain per Halaman (Untuk Implementasi Blade & Prototyping)

> Gunakan prompt di bawah ini sebagai instruksi konsisten saat merancang halaman lanjutan yang **belum** dibuat dalam file HTML statis.

### 4.1 Prompt — Halaman Katalog Portofolio Proyek (`/portofolio`)

```text
Desain halaman Katalog Portofolio Proyek Mahasiswa untuk portal resmi Politeknik Negeri Banjarmasin (POLIBAN) mengikuti design system POLIBAN (deep navy #00163C, supporting blue #295EA8, gold accent #C59B27, surface #F7F9FB, white matte cards #FFFFFF dengan border 1px #C4C6D0, font Red Hat Text, Instrument Sans, Red Hat Mono, ikon Material Symbols Outlined).

Target layar: Desktop 1366px (container max-w 1248px) dan Mobile 360px (padding 16px).

Struktur halaman:
1. Sticky Header identik dengan halaman Beranda, menu "Portofolio" aktif dengan border bawah emas.
2. Page Header band ringkas (latar putih, border bawah): breadcrumb "Beranda / Portofolio", kicker mono "KARYA INOVASI MAHASISWA", judul "Portofolio Proyek Mahasiswa", deskripsi 1-2 kalimat, dan ringkasan jumlah proyek (tabular-nums).
3. Bar Pencarian & Filter (latar #F7F9FB):
   - Baris atas: input pencarian kata kunci (judul, mahasiswa, prodi), dropdown Program Studi, dropdown Urutkan (Terbaru, Judul A-Z, Tahun).
   - Baris tag filter: daftar pill chip tag horizontal (wrap rapi di desktop; dapat di-toggle ringkas di mobile 360px) lengkap dengan angka jumlah proyek per tag. Tag aktif berwarna deep navy #00163C teks putih.
   - Bar status filter aktif (muncul jika ada filter): teks "Menampilkan X proyek" dan tombol "Reset Filter".
4. Grid Proyek: 3 kolom di 1366px, 2 kolom di tablet, 1 kolom di 360px. Setiap kartu menggunakan komponen card-action (thumbnail h-48, label prodi mono, judul, nama mahasiswa + tahun, chip tag yang bisa diklik, footer "Lihat Detail →").
5. Empty state yang jelas jika hasil kosong beserta tombol "Reset Filter".
6. Pagination bersih dengan angka tabular-nums dan tombol Sebelumnya/Berikutnya.
7. Institutional Footer identik dengan halaman Beranda.
```

### 4.2 Prompt — Halaman Detail Proyek Mahasiswa (`/portofolio/{slug}`)

```text
Desain halaman Detail Proyek Mahasiswa untuk portal resmi Politeknik Negeri Banjarmasin (POLIBAN) dengan design system POLIBAN (flat matte hairline cards, deep navy #00163C, blue #295EA8, gold #C59B27, surface #F7F9FB).

Target layar: Desktop 1366px dan Mobile 360px.

Struktur halaman:
1. Sticky Header dengan menu "Portofolio" aktif.
2. Breadcrumb "Beranda / Portofolio / [Judul Proyek]" dan tombol teks "← Kembali ke Portofolio".
3. Layout utama 12 kolom di desktop (8 kolom konten kiri, 4 kolom panel metadata kanan; menumpuk vertikal di mobile 360px):
   - Kolom kiri: gambar utama proyek (aspect-video, rounded-lg, border 1px #C4C6D0), judul proyek, ringkasan singkat, bagian "Deskripsi & Latar Belakang Proyek", serta chip tag teknologi yang dapat diklik.
   - Kolom kanan (sticky di desktop): kartu "Informasi Proyek" berisi Nama Mahasiswa, NIM (jika ada), Program Studi, Jurusan, Tahun, Tanggal Publikasi, dan tombol aksi opsional "Buka Live Demo" (primary) serta "Lihat Source Code" (outline).
4. Seksi "Proyek Terkait" (latar #F2F4F6): grid 3 kartu proyek lain yang memiliki tag serupa.
5. Institutional Footer identik dengan halaman Beranda.
```

### 4.3 Prompt — Halaman Berita & Pengumuman (`/berita`, `/pengumuman`)

```text
Desain halaman daftar dan detail Berita & Pengumuman untuk portal Politeknik Negeri Banjarmasin (POLIBAN) mengikuti gaya kartu di Beranda (card-action untuk berita, card-interactive untuk pengumuman, badge gold-soft untuk status "Penting").

Target layar: Desktop 1366px dan Mobile 360px.
- Halaman daftar berita: header ringkas + input pencarian + grid 2-3 kolom kartu berita + pagination.
- Halaman detail berita: container baca terpusat (max-w-3xl), kategori & tanggal Indonesia (Red Hat Mono), judul besar, gambar utama, paragraf nyaman (body-lg, max-w-prose), tombol "← Kembali ke Berita".
- Halaman pengumuman: daftar vertikal rapi dengan badge "Penting" dan tanggal resmi.
```

### 4.4 Prompt — Halaman Login & Admin Panel (`/admin`)

```text
Desain antarmuka Login dan Admin Dashboard yang bersih, konsisten, dan tidak ramai untuk pengelola Portal POLIBAN (light mode default, sidebar deep navy #0F2B5B di desktop, drawer menu di mobile 360px, area konten #F7F9FB, kartu/tabel putih border 1px #C4C6D0).

1. Halaman Login (/admin/login):
   - Satu kartu terpusat (max-w-md), wordmark POLIBAN, judul "Masuk Pengelola Portal", input Email & Password dengan label jelas, pesan error inline merah (#BA1A1A), tombol "Masuk", dan tautan "← Kembali ke Beranda".
2. Layout Admin:
   - Sidebar menu: Dashboard, Portofolio Proyek, Tag, Berita, Pengumuman, Jurusan & Prodi, tautan "Lihat Website", dan tombol Logout.
   - Dashboard (/admin): 4-5 kartu statistik ringkas (tabular-nums) + tabel 5 proyek terbaru dengan badge status Published (hijau lembut) / Draft (kuning lembut).
   - Tabel CRUD (Proyek, Tag, Berita, Pengumuman): bar aksi (pencarian, filter status, tombol "+ Tambah"), tabel responsif (horizontal scroll wrapper di layar kecil), tombol Edit dan Hapus (membuka modal konfirmasi Alpine.js).
   - Form Tambah/Edit Proyek: layout 2 kolom di desktop (kolom kiri: judul, mahasiswa, NIM, prodi, tahun, ringkasan, deskripsi; kolom kanan: preview upload thumbnail, pilihan multi-tag checklist/pill, toggle unggulan, status Draft/Published, tombol "Simpan Proyek").
```

---

## 5. Catatan Aset Gambar

Pada file HTML prototipe awal (`beranda_desktop_1366px.html` dan `beranda_mobile_360px.html`), elemen `<img>` masih menggunakan tautan eksternal `lh3.googleusercontent.com/aida/...`. Saat tahap implementasi Laravel nanti:
- Simpan aset gambar statis kampus (hero, sambutan, fasilitas) secara lokal di `portal-web/public/images/` (atau gunakan gambar yang berhak pakai/diberikan pengguna) agar tidak rusak saat offline atau presentasi UAS.
- Untuk gambar proyek dan berita yang diunggah admin, gunakan `Storage::disk(...)` sehingga aman berpindah dari disk lokal `public` ke **Supabase Storage** saat deploy ke Vercel.
