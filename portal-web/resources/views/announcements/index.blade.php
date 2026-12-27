@extends('layouts.app')

@section('title', 'Pengumuman Resmi')

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 py-8 md:py-12 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="font-label font-medium text-[12px] text-light-on-surface-variant flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary">Pengumuman</span>
            </nav>
            <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">Informasi Resmi</span>
            <h1 class="font-display font-bold text-[28px] leading-[34px] md:text-[36px] md:leading-[44px] tracking-[-0.5px] text-light-primary">
                Pengumuman Akademik &amp; Kampus
            </h1>
        </div>
    </section>

    <section class="py-8 md:py-12 bg-light-surface">
        <div class="max-w-4xl mx-auto px-4 md:px-6 flex flex-col gap-4">
            @foreach ($announcements as $item)
                <x-announcement-card
                    :title="$item['title']"
                    :date="$item['date']"
                    :excerpt="$item['excerpt']"
                    :important="$item['important']"
                    :href="route('announcements.show', $item['slug'])"
                />
            @endforeach
        </div>
    </section>
@endsection
