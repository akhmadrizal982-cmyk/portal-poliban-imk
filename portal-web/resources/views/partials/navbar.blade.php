@php
    $isHome = request()->routeIs('home');
    $isNews = request()->routeIs('news.*', 'announcements.*');
    $isPortfolio = request()->routeIs('portfolio.*');
    $isAdminLogin = request()->routeIs('admin.login');

    $navLinkClass = fn (bool $active) => $active
        ? 'font-body font-semibold text-[14px] leading-[20px] tracking-[0.1px] text-light-primary border-b-2 border-gold py-1 whitespace-nowrap'
        : 'font-body font-semibold text-[14px] leading-[20px] tracking-[0.1px] text-light-on-surface-variant hover:text-light-primary py-1 transition-colors duration-150 whitespace-nowrap';

    $mobileLinkClass = fn (bool $active) => $active
        ? 'font-body font-semibold text-[14px] text-light-primary py-2.5 border-b border-light-outline-variant/50'
        : 'font-body font-semibold text-[14px] text-light-on-surface-variant hover:text-light-primary py-2.5 border-b border-light-outline-variant/50';
@endphp

{{-- Sticky Header sesuai desain Stitch Desktop (1366px) & Mobile (360px) --}}
<header x-data="{ menuOpen: false }" class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-[1248px] mx-auto px-4 md:px-6 min-h-16 md:min-h-20 py-2 flex items-center justify-between gap-4">
        {{-- Brand Wordmark Resmi POLIBAN (tanpa logo tiruan) --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 md:gap-3.5 min-w-0">
            <div class="w-9 h-9 md:w-10 md:h-10 rounded-[8px] bg-light-primary text-light-on-primary flex items-center justify-center border border-gold shrink-0">
                <span class="material-symbols-outlined text-[18px] md:text-[20px] text-gold" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline font-semibold text-[16px] leading-tight text-light-primary">POLIBAN</span>
                <span class="font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] text-light-on-surface-variant truncate">Politeknik Negeri Banjarmasin</span>
            </div>
        </a>

        {{-- Navigasi Desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-x-6">
            <a href="{{ route('home') }}" class="{{ $navLinkClass($isHome) }}">Beranda</a>
            <a href="{{ route('home') }}#profil" class="{{ $navLinkClass(false) }}">Profil</a>
            <a href="{{ route('home') }}#program-studi" class="{{ $navLinkClass(false) }}">Program Studi</a>
            <a href="{{ route('news.index') }}" class="{{ $navLinkClass($isNews) }}">Berita</a>
            <a href="{{ route('portfolio.index') }}" class="{{ $navLinkClass($isPortfolio) }}">Portofolio</a>
            <a
                href="{{ route('admin.login') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[6px] border {{ $isAdminLogin ? 'bg-light-primary text-light-on-primary border-light-primary' : 'border-light-primary text-light-primary hover:bg-light-primary hover:text-light-on-primary' }} font-body font-semibold text-[14px] leading-[20px] transition-colors duration-150 whitespace-nowrap"
            >
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">login</span>
                <span>Login Admin</span>
            </a>
        </nav>

        {{-- Tombol Drawer Menu Mobile & Tablet (Alpine.js) --}}
        <button
            type="button"
            @click="menuOpen = !menuOpen"
            :aria-expanded="menuOpen.toString()"
            aria-controls="mobile-menu-drawer"
            aria-label="Buka atau tutup menu navigasi"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-[6px] border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low focus:outline-none focus:ring-2 focus:ring-light-secondary shrink-0"
        >
            <span class="material-symbols-outlined text-[20px]" x-text="menuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
        </button>
    </div>

    {{-- Drawer Navigasi Mobile & Tablet --}}
    <nav
        id="mobile-menu-drawer"
        x-show="menuOpen"
        x-cloak
        x-transition.opacity.duration.150ms
        aria-label="Navigasi Mobile"
        class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-3 flex flex-col"
    >
        <a @click="menuOpen = false" href="{{ route('home') }}" class="{{ $mobileLinkClass($isHome) }}">Beranda</a>
        <a @click="menuOpen = false" href="{{ route('home') }}#profil" class="{{ $mobileLinkClass(false) }}">Profil</a>
        <a @click="menuOpen = false" href="{{ route('home') }}#program-studi" class="{{ $mobileLinkClass(false) }}">Program Studi</a>
        <a @click="menuOpen = false" href="{{ route('news.index') }}" class="{{ $mobileLinkClass($isNews) }}">Berita</a>
        <a @click="menuOpen = false" href="{{ route('portfolio.index') }}" class="{{ $mobileLinkClass($isPortfolio) }}">Portofolio</a>
        <div class="pt-3 pb-1">
            <a
                @click="menuOpen = false"
                href="{{ route('admin.login') }}"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-[6px] bg-light-primary text-light-on-primary font-body font-semibold text-[14px]"
            >
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                <span>Login Admin</span>
            </a>
        </div>
    </nav>
</header>
