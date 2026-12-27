<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Panel Pengelola POLIBAN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&family=Red+Hat+Mono:wght@500&family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col lg:flex-row" x-data="{ sidebarOpen: false }">

    {{-- Sidebar Desktop (Deep Navy POLIBAN) --}}
    <aside class="hidden lg:flex lg:w-64 lg:shrink-0 bg-light-primary-container text-light-on-primary flex-col justify-between border-r border-light-primary">
        <div class="p-5 flex flex-col gap-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 pb-4 border-b border-light-secondary/40">
                <div class="w-9 h-9 rounded-[8px] bg-light-primary border border-gold flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-gold" aria-hidden="true">admin_panel_settings</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline font-semibold text-[15px] text-white leading-tight">Panel Admin</span>
                    <span class="font-label text-[11px] text-light-on-primary-container truncate">Portal POLIBAN</span>
                </div>
            </a>

            <nav aria-label="Menu Admin" class="flex flex-col gap-1.5">
                @php
                    $itemClass = fn (bool $active) => $active
                        ? 'flex items-center gap-3 px-3.5 py-2.5 rounded-[6px] bg-light-primary text-gold font-semibold text-[14px]'
                        : 'flex items-center gap-3 px-3.5 py-2.5 rounded-[6px] text-light-on-primary-container hover:bg-light-primary/60 hover:text-white font-semibold text-[14px] transition-colors duration-150';
                @endphp

                <a href="{{ route('admin.dashboard') }}" class="{{ $itemClass(request()->routeIs('admin.dashboard')) }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.projects.index') }}" class="{{ $itemClass(request()->routeIs('admin.projects.*')) }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">folder_managed</span>
                    <span>Portofolio Proyek</span>
                </a>
                <a href="{{ route('admin.tags.index') }}" class="{{ $itemClass(request()->routeIs('admin.tags.*')) }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">sell</span>
                    <span>Manajemen Tag</span>
                </a>
            </nav>
        </div>

        <div class="p-5 border-t border-light-secondary/40 flex flex-col gap-3">
            <a href="{{ route('portfolio.index') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-[13px] font-semibold text-light-on-primary-container hover:text-white">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                <span>Lihat Website Publik</span>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-[6px] bg-light-primary border border-light-secondary/60 text-white font-semibold text-[13px] hover:border-gold transition-colors duration-150">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Topbar Mobile & Tablet + Drawer --}}
    <header class="lg:hidden sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="px-4 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-[8px] bg-light-primary border border-gold flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px] text-gold" aria-hidden="true">admin_panel_settings</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline font-semibold text-[15px] text-light-primary leading-tight">Panel Admin</span>
                    <span class="font-label text-[11px] text-light-on-surface-variant truncate">{{ auth()->user()?->name }}</span>
                </div>
            </a>

            <button
                type="button"
                @click="sidebarOpen = !sidebarOpen"
                :aria-expanded="sidebarOpen.toString()"
                aria-label="Buka menu admin"
                class="inline-flex items-center justify-center w-10 h-10 rounded-[6px] border border-light-outline-variant bg-white text-light-primary"
            >
                <span class="material-symbols-outlined text-[20px]" x-text="sidebarOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>

        <nav x-show="sidebarOpen" x-cloak x-transition.opacity.duration.150ms class="border-t border-light-outline-variant bg-white px-4 py-3 flex flex-col gap-1">
            <a href="{{ route('admin.dashboard') }}" class="py-2 font-semibold text-[14px] text-light-primary border-b border-light-outline-variant/50">Dashboard</a>
            <a href="{{ route('admin.projects.index') }}" class="py-2 font-semibold text-[14px] text-light-primary border-b border-light-outline-variant/50">Portofolio Proyek</a>
            <a href="{{ route('admin.tags.index') }}" class="py-2 font-semibold text-[14px] text-light-primary border-b border-light-outline-variant/50">Manajemen Tag</a>
            <a href="{{ route('portfolio.index') }}" class="py-2 font-semibold text-[14px] text-light-secondary border-b border-light-outline-variant/50">Lihat Website Publik</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-[6px] bg-light-primary text-white font-semibold text-[14px]">Keluar (Logout)</button>
            </form>
        </nav>
    </header>

    {{-- Konten Utama Admin --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Desktop --}}
        <div class="hidden lg:flex items-center justify-between px-8 h-16 bg-light-surface-container-lowest border-b border-light-outline-variant">
            <h1 class="font-headline font-semibold text-[18px] text-light-primary">@yield('page_title', 'Dashboard Admin')</h1>
            <div class="flex items-center gap-3 text-[13px]">
                <span class="font-label text-light-on-surface-variant">{{ auth()->user()?->email }}</span>
                <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label font-medium text-[12px]">
                    {{ auth()->user()?->name }}
                </span>
            </div>
        </div>

        <main class="flex-1 p-4 md:p-8 max-w-6xl w-full mx-auto flex flex-col gap-6">
            {{-- Flash Message Sukses / Status --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.150ms class="bg-success-soft border border-success/30 text-on-success-soft rounded-[8px] p-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-success" aria-hidden="true">check_circle</span>
                        <span class="font-body font-semibold text-[14px]">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" aria-label="Tutup pesan" class="text-on-success-soft hover:opacity-75">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
