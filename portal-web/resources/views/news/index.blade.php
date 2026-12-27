@extends('layouts.app')

@section('title', 'Berita Kampus')

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 py-8 md:py-12 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="font-label font-medium text-[12px] text-light-on-surface-variant flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary">Berita</span>
            </nav>
            <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">Kabar Kampus</span>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h1 class="font-display font-bold text-[28px] leading-[34px] md:text-[36px] md:leading-[44px] tracking-[-0.5px] text-light-primary">
                    Berita Terbaru POLIBAN
                </h1>
                <a href="{{ route('announcements.index') }}" class="font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary inline-flex items-center gap-1">
                    <span>Lihat Pengumuman Resmi</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <section class="py-8 md:py-12 bg-light-surface">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 flex flex-col gap-6">
            <form method="GET" action="{{ route('news.index') }}" class="flex flex-col sm:flex-row gap-3">
                <label for="news-q" class="sr-only">Cari berita</label>
                <input
                    id="news-q"
                    name="q"
                    type="search"
                    value="{{ $query }}"
                    placeholder="Cari judul atau kategori berita..."
                    class="w-full sm:max-w-md min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-secondary"
                >
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[6px] bg-light-primary text-light-on-primary font-body font-semibold text-[14px] hover:bg-light-secondary transition-colors duration-150">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                    <span>Cari Berita</span>
                </button>
                @if ($query !== '')
                    <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-[6px] border border-light-outline-variant bg-white text-light-primary font-body font-semibold text-[14px]">
                        Reset
                    </a>
                @endif
            </form>

            @if (count($news) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 items-stretch">
                    @foreach ($news as $item)
                        <x-news-card
                            :title="$item['title']"
                            :date="$item['date']"
                            :excerpt="$item['excerpt']"
                            :category="$item['category']"
                            :image="asset($item['image'])"
                            :alt="$item['alt']"
                            :href="route('news.show', $item['slug'])"
                        />
                    @endforeach
                </div>
            @else
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-[8px] p-10 text-center flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-[32px] text-light-on-surface-variant" aria-hidden="true">search_off</span>
                    <p class="font-body text-[14px] text-light-on-surface-variant">Tidak ada berita yang cocok dengan kata kunci tersebut.</p>
                    <a href="{{ route('news.index') }}" class="font-body font-semibold text-[14px] text-light-secondary hover:underline">Tampilkan semua berita</a>
                </div>
            @endif
        </div>
    </section>
@endsection
