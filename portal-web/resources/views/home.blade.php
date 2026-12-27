@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- 1. Hero Section --}}
    <section id="beranda" class="relative bg-light-primary-container overflow-hidden">
        <div class="relative min-h-[440px] md:min-h-[540px] max-w-[1366px] mx-auto flex items-end">
            <img
                src="{{ asset('images/hero-poliban.jpg') }}"
                alt="Gedung Utama Kampus Politeknik Negeri Banjarmasin"
                class="absolute inset-0 w-full h-full object-cover"
            >
            {{-- Dark Navy Scrim for Contrast --}}
            <div class="absolute inset-0 bg-gradient-to-t from-light-primary via-light-primary/85 md:via-light-primary/80 to-light-primary/35 md:to-light-primary/25"></div>

            <div class="relative z-10 w-full max-w-[1248px] mx-auto px-4 md:px-6 py-8 md:py-16 flex flex-col items-start gap-2 md:gap-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-soft text-on-gold-soft font-label font-medium text-[12px] leading-[14px] tracking-[0.6px]">
                    <span class="md:hidden">VOKASI NEGERI &bull; BANJARMASIN</span>
                    <span class="hidden md:inline">PERGURUAN TINGGI VOKASI NEGERI &bull; BANJARMASIN</span>
                </span>
                <h1 class="font-display font-bold text-[30px] leading-[36px] tracking-[-0.5px] md:text-[48px] md:leading-[56px] md:tracking-[-0.75px] text-light-on-primary max-w-3xl text-balance">
                    Politeknik Negeri Banjarmasin
                </h1>
                <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-primary-container max-w-2xl text-pretty">
                    <span class="md:hidden">Pendidikan tinggi vokasi negeri yang mencetak talenta kompeten dan unggul dalam sains terapan sejak 1987.</span>
                    <span class="hidden md:inline">Mencetak lulusan vokasi yang kompeten, adaptif terhadap perkembangan teknologi industri, dan unggul dalam sains terapan di Kalimantan Selatan sejak 1987.</span>
                </p>
                <div class="pt-1 md:pt-2 w-full md:w-auto flex flex-col md:flex-row md:flex-wrap md:items-center gap-2 md:gap-4">
                    <a
                        href="#profil"
                        class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-[6px] bg-gold text-on-gold font-body font-semibold text-[14px] leading-[20px] tracking-[0.1px] hover:opacity-90 transition-opacity duration-150 whitespace-nowrap"
                    >
                        <span>Jelajahi Kampus</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_downward</span>
                    </a>
                    <a
                        href="{{ route('portfolio.index') }}"
                        class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-[6px] bg-light-surface-container-lowest text-light-primary font-body font-semibold text-[14px] leading-[20px] tracking-[0.1px] hover:bg-light-surface-container-low transition-colors duration-150 whitespace-nowrap"
                    >
                        <span>Portofolio Mahasiswa</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Institusi --}}
    <section id="profil" class="py-10 md:py-16 bg-light-surface-container-lowest border-b border-light-outline-variant scroll-mt-20">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-8 items-center">
            <div class="lg:col-span-5">
                <div class="rounded-[8px] overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img
                        src="{{ asset('images/sambutan-kampus.jpg') }}"
                        alt="Halaman dan Gedung Utama Politeknik Negeri Banjarmasin"
                        loading="lazy"
                        class="w-full aspect-[4/3] object-cover"
                    >
                </div>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-3 md:gap-4">
                <span class="font-label font-medium text-[12px] leading-[16px] tracking-[0.5px] text-light-secondary uppercase">
                    Sambutan Institusi
                </span>
                <h2 class="font-headline font-bold text-[26px] leading-[32px] tracking-[-0.25px] md:text-[32px] md:leading-[40px] text-light-primary text-balance">
                    Membangun Talenta Vokasi Berdaya Saing Industri
                </h2>
                <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-surface-variant text-pretty max-w-prose">
                    Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Sebagai institusi pendidikan tinggi vokasi negeri, kami berkomitmen menyelenggarakan pembelajaran berbasis praktik industri, riset terapan, dan inovasi karya mahasiswa yang memberi dampak nyata bagi pembangunan daerah dan nasional.
                </p>
                <div class="pt-3 border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <p class="font-headline font-semibold text-[16px] text-light-on-surface">Pimpinan Politeknik Negeri Banjarmasin</p>
                        <p class="font-body text-[14px] text-light-on-surface-variant">Direktorat POLIBAN &bull; Kayu Tangi, Banjarmasin</p>
                    </div>
                    <x-tag-chip label="Terakreditasi BAN-PT" class="self-start sm:self-auto" />
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Berita Terbaru & Pengumuman Resmi --}}
    <section id="berita" class="py-10 md:py-16 bg-light-surface border-b border-light-outline-variant scroll-mt-20">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Berita Terbaru (8 cols desktop) --}}
            <div class="lg:col-span-8 flex flex-col gap-4 md:gap-6">
                <div class="flex items-end justify-between gap-2 border-b border-light-outline-variant pb-2 md:pb-4">
                    <div class="flex flex-col gap-1">
                        <span class="hidden md:inline font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">Kabar Kampus</span>
                        <h2 class="font-headline font-bold text-[26px] leading-[32px] md:text-[32px] md:leading-[40px] tracking-[-0.25px] text-light-primary">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1 font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary transition-colors duration-150 whitespace-nowrap">
                        <span class="md:hidden">Semua</span>
                        <span class="hidden md:inline">Semua Berita</span>
                        <span class="material-symbols-outlined hidden md:inline text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 items-stretch">
                    @foreach ($news as $index => $item)
                        <div class="{{ $index > 0 ? 'hidden md:block' : '' }}">
                            <x-news-card
                                :title="$item['title']"
                                :date="$item['date']"
                                :excerpt="$item['excerpt']"
                                :category="$item['category']"
                                :image="asset($item['image'])"
                                :alt="$item['alt']"
                                :href="route('news.show', $item['slug'])"
                            />
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pengumuman Resmi (4 cols desktop) --}}
            <div class="lg:col-span-4 flex flex-col gap-3 md:gap-6">
                <div class="flex items-end justify-between border-b border-light-outline-variant pb-2 md:pb-4 gap-2">
                    <div class="flex flex-col gap-1">
                        <span class="hidden md:inline font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">Informasi Resmi</span>
                        <h2 class="font-headline font-bold text-[20px] leading-[28px] md:text-[32px] md:leading-[40px] tracking-[-0.25px] text-light-primary">
                            <span class="md:hidden">Pengumuman Resmi</span>
                            <span class="hidden md:inline">Pengumuman</span>
                        </h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary transition-colors duration-150 whitespace-nowrap">
                        Semua
                    </a>
                </div>

                <div class="flex flex-col gap-2 md:gap-4">
                    @foreach ($announcements as $index => $item)
                        <div class="{{ $index > 1 ? 'hidden md:block' : '' }}">
                            <x-announcement-card
                                :title="$item['title']"
                                :date="$item['date']"
                                :excerpt="$item['excerpt']"
                                :important="$item['important']"
                                :href="route('announcements.show', $item['slug'])"
                            />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Visi & Misi --}}
    <section id="visi-misi" class="py-10 md:py-16 bg-light-primary-container text-light-on-primary">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-8 items-start">
            <div class="lg:col-span-5 flex flex-col gap-3 md:gap-4">
                <span class="font-label font-medium text-[12px] tracking-[0.5px] text-gold uppercase">Arah Institusi</span>
                <h2 class="font-headline font-bold text-[26px] leading-[32px] md:text-[32px] md:leading-[40px] tracking-[-0.25px] text-light-on-primary">Visi &amp; Misi POLIBAN</h2>
                <div class="p-4 md:p-6 rounded-[8px] border border-light-secondary bg-light-primary flex flex-col gap-1.5 md:gap-2">
                    <span class="font-label font-medium text-[12px] tracking-[0.6px] text-gold uppercase">Visi</span>
                    <p class="font-headline font-semibold text-[16px] leading-[24px] md:text-[18px] md:leading-[26px] text-light-on-primary text-pretty">
                        &ldquo;Menjadi Lembaga Pendidikan Tinggi Vokasi yang Berkualitas dan Unggul Dalam Sains Terapan.&rdquo;
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-3 md:gap-4">
                <span class="hidden md:inline font-label font-medium text-[12px] tracking-[0.6px] text-gold uppercase">Misi Institusi</span>
                <div class="grid grid-cols-1 gap-2 md:gap-4">
                    <div class="p-4 md:p-6 rounded-[8px] bg-light-primary border border-light-secondary/60 flex items-start gap-2 md:gap-4">
                        <span class="material-symbols-outlined text-[18px] md:text-[20px] text-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-primary-container">
                            Menyelenggarakan pendidikan vokasi yang berkualitas dengan didukung oleh suasana akademik yang kondusif bagi peningkatan mutu sumber daya manusia.
                        </p>
                    </div>
                    <div class="p-4 md:p-6 rounded-[8px] bg-light-primary border border-light-secondary/60 flex items-start gap-2 md:gap-4">
                        <span class="material-symbols-outlined text-[18px] md:text-[20px] text-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-primary-container">
                            Melaksanakan penelitian dan pengabdian kepada masyarakat yang memberi kontribusi bagi ilmu pengetahuan dan teknologi serta masyarakat.
                        </p>
                    </div>
                    <div class="p-4 md:p-6 rounded-[8px] bg-light-primary border border-light-secondary/60 flex items-start gap-2 md:gap-4">
                        <span class="material-symbols-outlined text-[18px] md:text-[20px] text-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-primary-container">
                            Melaksanakan tata kelola dan tata pamong yang menjamin peningkatan kualitas perguruan tinggi secara berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Program Studi Unggulan --}}
    <section id="program-studi" class="py-10 md:py-16 bg-light-surface-container-lowest border-b border-light-outline-variant scroll-mt-20">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 flex flex-col gap-4 md:gap-8">
            <div class="flex flex-wrap items-end justify-between gap-2 md:border-b md:border-light-outline-variant md:pb-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">
                        <span class="md:hidden">Akademik</span>
                        <span class="hidden md:inline">Akademik &amp; Jurusan</span>
                    </span>
                    <h2 class="font-headline font-bold text-[26px] leading-[32px] md:text-[32px] md:leading-[40px] tracking-[-0.25px] text-light-primary">
                        <span class="md:hidden">Program Studi</span>
                        <span class="hidden md:inline">Program Studi Unggulan</span>
                    </h2>
                </div>
                <span class="hidden md:inline font-label font-medium text-[12px] text-light-on-surface-variant tabular-nums">
                    5 Jurusan &bull; 19 Program Studi (D3 &amp; D4)
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2 md:gap-6 items-stretch">
                @foreach ($departments as $dept)
                    <x-department-card
                        :name="$dept['name']"
                        :shortName="$dept['shortName']"
                        :icon="$dept['icon']"
                        :programs="$dept['programs']"
                    />
                @endforeach

                {{-- Kartu Sorotan Panduan Akademik (Desktop) --}}
                <div class="hidden md:flex bg-light-primary text-light-on-primary rounded-[8px] p-6 flex-col justify-between h-full border border-light-primary">
                    <div class="flex flex-col gap-1.5">
                        <span class="font-label font-medium text-[12px] tracking-[0.6px] text-gold uppercase">Panduan Akademik</span>
                        <h3 class="font-headline font-semibold text-[18px] leading-[26px] text-light-on-primary">Informasi Kurikulum &amp; Akreditasi</h3>
                        <p class="font-body text-[14px] leading-[22px] text-light-on-primary-container">
                            Seluruh program studi telah mengantongi izin operasional Ditjen Dikti dan akreditasi BAN-PT.
                        </p>
                    </div>
                    <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-1 font-body font-semibold text-[14px] text-gold hover:underline pt-4">
                        <span>Lihat Karya Mahasiswa</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Fasilitas Kampus (Responsif Mobile & Desktop) --}}
    <section id="fasilitas" class="py-10 md:py-16 bg-light-surface border-b border-light-outline-variant scroll-mt-20">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-8 items-center">
            <div class="lg:col-span-6 flex flex-col gap-3 md:gap-4">
                <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">Sarana &amp; Prasarana</span>
                <h2 class="font-headline font-bold text-[26px] leading-[32px] md:text-[32px] md:leading-[40px] tracking-[-0.25px] text-light-primary">Fasilitas Kampus Terpadu</h2>
                <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-surface-variant text-pretty">
                    Berdiri di atas lahan seluas 5,64 hektare di kawasan Kayu Tangi, POLIBAN menyediakan fasilitas praktik vokasi modern untuk mendukung pembelajaran berbasis industri.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 md:gap-4 pt-1">
                    <div class="p-3.5 md:p-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">biotech</span>
                        <span class="font-body font-semibold text-[14px] text-light-on-surface">Laboratorium Terpadu</span>
                    </div>
                    <div class="p-3.5 md:p-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">build</span>
                        <span class="font-body font-semibold text-[14px] text-light-on-surface">Bengkel Rekayasa</span>
                    </div>
                    <div class="p-3.5 md:p-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">local_library</span>
                        <span class="font-body font-semibold text-[14px] text-light-on-surface">Perpustakaan Digital</span>
                    </div>
                    <div class="p-3.5 md:p-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">stadium</span>
                        <span class="font-body font-semibold text-[14px] text-light-on-surface">Gedung Serbaguna</span>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-[8px] overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img
                        src="{{ asset('images/fasilitas-lab.jpg') }}"
                        alt="Laboratorium Rekayasa dan Komputer POLIBAN"
                        loading="lazy"
                        class="w-full h-44 md:h-auto md:aspect-[16/9] object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Preview Portofolio Proyek Mahasiswa --}}
    <section id="portofolio" class="py-10 md:py-16 bg-light-surface md:bg-light-surface-container-lowest scroll-mt-20">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 flex flex-col gap-4 md:gap-8">
            <div class="flex flex-wrap items-end justify-between gap-4 md:border-b md:border-light-outline-variant md:pb-4">
                <div class="flex flex-col gap-1">
                    <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">
                        <span class="md:hidden">Karya Mahasiswa</span>
                        <span class="hidden md:inline">Karya Inovasi Mahasiswa</span>
                    </span>
                    <h2 class="font-headline font-bold text-[26px] leading-[32px] md:text-[32px] md:leading-[40px] tracking-[-0.25px] text-light-primary">
                        <span class="md:hidden">Portofolio Proyek</span>
                        <span class="hidden md:inline">Preview Portofolio Proyek Mahasiswa</span>
                    </h2>
                </div>
                <a
                    href="{{ route('portfolio.index') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-[6px] bg-light-secondary text-light-on-secondary font-body font-semibold text-[14px] hover:bg-light-primary transition-colors duration-150 whitespace-nowrap shrink-0"
                >
                    <span>Lihat Semua Portofolio</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($projects->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 items-stretch">
                    @foreach ($projects as $index => $project)
                        <x-project-card
                            :project="$project"
                            :hideOnMobile="$index === 1"
                        />
                    @endforeach
                </div>
            @else
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-[8px] p-8 text-center">
                    <p class="font-body text-[14px] text-light-on-surface-variant">Belum ada proyek mahasiswa yang tersimpan di database.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
