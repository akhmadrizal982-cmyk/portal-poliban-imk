{{-- Institutional Footer sesuai desain Stitch --}}
<footer class="bg-light-primary text-light-on-primary border-t border-light-secondary/40">
    <div class="max-w-[1248px] mx-auto px-4 md:px-6 py-8 md:py-10 grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8">
        <div class="md:col-span-5 flex flex-col gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 md:w-9 md:h-9 rounded-[8px] bg-light-primary-container border border-gold flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px] text-gold" aria-hidden="true">school</span>
                </div>
                <span class="font-headline font-semibold text-[16px] md:text-[18px] text-light-on-primary">Politeknik Negeri Banjarmasin</span>
            </div>
            <p class="font-body text-[14px] leading-[22px] text-light-on-primary-container max-w-sm">
                Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin Utara, Kalimantan Selatan 70123.
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
            <span class="font-label font-medium text-[12px] tracking-[0.6px] text-gold uppercase">Navigasi</span>
            <a href="{{ route('home') }}" class="font-body text-[14px] text-light-on-primary-container hover:text-white transition-colors duration-150">Beranda</a>
            <a href="{{ route('home') }}#profil" class="font-body text-[14px] text-light-on-primary-container hover:text-white transition-colors duration-150">Profil Kampus</a>
            <a href="{{ route('home') }}#program-studi" class="font-body text-[14px] text-light-on-primary-container hover:text-white transition-colors duration-150">Program Studi</a>
            <a href="{{ route('news.index') }}" class="font-body text-[14px] text-light-on-primary-container hover:text-white transition-colors duration-150">Berita</a>
            <a href="{{ route('announcements.index') }}" class="font-body text-[14px] text-light-on-primary-container hover:text-white transition-colors duration-150">Pengumuman</a>
            <a href="{{ route('portfolio.index') }}" class="font-body text-[14px] text-light-on-primary-container hover:text-white transition-colors duration-150">Portofolio Mahasiswa</a>
        </div>

        <div class="md:col-span-4 flex flex-col gap-2">
            <span class="font-label font-medium text-[12px] tracking-[0.6px] text-gold uppercase">Kontak Resmi</span>
            <p class="font-body text-[14px] text-light-on-primary-container">Email: info@poliban.ac.id</p>
            <p class="font-body text-[14px] text-light-on-primary-container tabular-nums">Telepon: (0511) 3305052</p>
            <div class="pt-2">
                <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 font-body font-semibold text-[14px] text-gold hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">admin_panel_settings</span>
                    <span>Akses Pengelola (Login Admin)</span>
                </a>
            </div>
        </div>
    </div>
    <div class="border-t border-light-secondary/30">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 py-4 flex flex-wrap items-center justify-between gap-2">
            <p class="font-label font-medium text-[12px] text-light-on-primary-container">
                &copy; 2026 Politeknik Negeri Banjarmasin (POLIBAN). Seluruh hak cipta dilindungi.
            </p>
            <span class="hidden md:inline font-label font-medium text-[12px] text-gold">Portal Resmi Perguruan Tinggi Vokasi</span>
        </div>
    </div>
</footer>
