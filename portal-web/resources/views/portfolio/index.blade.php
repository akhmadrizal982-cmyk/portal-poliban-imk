@extends('layouts.app')

@section('title', 'Portofolio Proyek Mahasiswa')

@section('content')
    {{-- Page Header --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 py-8 md:py-12 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="font-label font-medium text-[12px] text-light-on-surface-variant flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary">Portofolio</span>
            </nav>
            <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">
                Karya Inovasi Mahasiswa
            </span>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-2 max-w-2xl">
                    <h1 class="font-display font-bold text-[28px] leading-[34px] md:text-[36px] md:leading-[44px] tracking-[-0.5px] text-light-primary">
                        Portofolio Proyek Mahasiswa
                    </h1>
                    <p class="font-body text-[14px] leading-[22px] md:text-[16px] md:leading-[26px] text-light-on-surface-variant">
                        Telusuri karya terapan mahasiswa Politeknik Negeri Banjarmasin langsung dari database berdasarkan judul proyek atau kombinasi tag teknologi.
                    </p>
                </div>
                <span class="font-label font-medium text-[12px] px-3 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container tabular-nums">
                    {{ $projects->total() }} proyek ditemukan
                </span>
            </div>
        </div>
    </section>

    {{-- Filter & Katalog Proyek --}}
    <section class="py-8 md:py-12 bg-light-surface">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 flex flex-col gap-6" x-data="{ showFilters: true }">
            <form method="GET" action="{{ route('portfolio.index') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-4 md:p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between md:hidden">
                    <span class="font-body font-semibold text-[14px] text-light-primary">Pencarian &amp; Filter Tag</span>
                    <button
                        type="button"
                        @click="showFilters = !showFilters"
                        :aria-expanded="showFilters.toString()"
                        class="inline-flex items-center gap-1 font-label font-medium text-[12px] text-light-secondary"
                    >
                        <span x-text="showFilters ? 'Sembunyikan' : 'Tampilkan'">Sembunyikan</span>
                        <span class="material-symbols-outlined text-[16px]" x-text="showFilters ? 'expand_less' : 'expand_more'" aria-hidden="true">expand_less</span>
                    </button>
                </div>

                <div x-show="showFilters" x-transition.opacity.duration.150ms class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-4">
                        <div class="md:col-span-8 flex flex-col gap-1.5">
                            <label for="search-q" class="font-body font-semibold text-[14px] text-light-on-surface">Cari Judul Proyek</label>
                            <input
                                id="search-q"
                                name="q"
                                type="search"
                                value="{{ $query }}"
                                placeholder="Masukkan kata kunci judul proyek..."
                                class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-secondary focus:border-light-secondary"
                            >
                        </div>
                        <div class="md:col-span-4 flex flex-col gap-1.5">
                            <label for="filter-sort" class="font-body font-semibold text-[14px] text-light-on-surface">Urutkan</label>
                            <select
                                id="filter-sort"
                                name="sort"
                                class="w-full min-h-[44px] px-3.5 py-2 rounded-[6px] border border-light-outline-variant bg-white font-body text-[14px] text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-secondary focus:border-light-secondary"
                            >
                                <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                                <option value="title" @selected($sort === 'title')>Judul A–Z</option>
                                <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
                            </select>
                        </div>
                    </div>

                    {{-- Filter Multi-Tag dari Database --}}
                    <div class="flex flex-col gap-2 pt-2 border-t border-light-outline-variant">
                        <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-on-surface-variant uppercase">
                            Filter Berdasarkan Tag (klik untuk memilih / melepas)
                        </span>
                        @if ($allTags->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach ($allTags as $tag)
                                    @php
                                        $isSelected = in_array($tag->slug, $selectedTags, true);
                                        $nextTags = $isSelected
                                            ? array_values(array_diff($selectedTags, [$tag->slug]))
                                            : array_values(array_unique([...$selectedTags, $tag->slug]));
                                        $tagUrl = route('portfolio.index', array_filter([
                                            'q' => $query !== '' ? $query : null,
                                            'sort' => $sort !== 'latest' ? $sort : null,
                                            'tags' => count($nextTags) > 0 ? $nextTags : null,
                                        ]));
                                    @endphp
                                    <a
                                        href="{{ $tagUrl }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border font-label font-medium text-[12px] transition-colors duration-150 {{ $isSelected ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-secondary-container text-light-on-secondary-container border-transparent hover:border-light-secondary' }}"
                                    >
                                        <span>{{ $tag->name }}</span>
                                        <span class="tabular-nums opacity-80">({{ $tag->student_projects_count }})</span>
                                        @if ($isSelected)
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">close</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="font-body text-[14px] text-light-on-surface-variant">Belum ada tag tersedia.</p>
                        @endif
                    </div>

                    @foreach ($selectedTags as $activeTag)
                        <input type="hidden" name="tags[]" value="{{ $activeTag }}">
                    @endforeach

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[6px] bg-light-primary text-light-on-primary font-body font-semibold text-[14px] hover:bg-light-secondary transition-colors duration-150">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                            <span>Terapkan Filter</span>
                        </button>
                        @if ($query !== '' || count($selectedTags) > 0 || $sort !== 'latest')
                            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[6px] border border-light-outline-variant bg-white text-light-primary font-body font-semibold text-[14px] hover:bg-light-surface-container-low transition-colors duration-150">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                                <span>Reset Filter</span>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Info Filter Aktif --}}
            @if ($query !== '' || count($selectedTags) > 0)
                <div class="flex flex-wrap items-center gap-2 text-[14px] text-light-on-surface-variant">
                    <span>Menampilkan <strong class="text-light-primary tabular-nums">{{ $projects->total() }}</strong> proyek</span>
                    @if ($query !== '')
                        <span>untuk kata kunci <strong class="text-light-primary">&ldquo;{{ $query }}&rdquo;</strong></span>
                    @endif
                    @if (count($selectedTags) > 0)
                        <span>dengan tag: <strong class="text-light-primary">{{ implode(', ', $selectedTags) }}</strong></span>
                    @endif
                </div>
            @endif

            {{-- Grid Proyek atau Empty State --}}
            @if ($projects->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 items-stretch">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($projects->hasPages())
                    <div class="pt-4">
                        {{ $projects->links() }}
                    </div>
                @endif
            @else
                <div class="bg-light-surface-container-lowest border border-dashed border-light-outline-variant rounded-[8px] p-10 flex flex-col items-center text-center gap-3">
                    <span class="material-symbols-outlined text-[36px] text-light-on-surface-variant" aria-hidden="true">folder_off</span>
                    @if ($query !== '' || count($selectedTags) > 0)
                        <h2 class="font-headline font-semibold text-[20px] text-light-primary">Proyek tidak ditemukan</h2>
                        <p class="font-body text-[14px] text-light-on-surface-variant max-w-md">
                            Tidak ada karya mahasiswa yang cocok dengan kombinasi kata kunci atau tag yang dipilih.
                        </p>
                        <a href="{{ route('portfolio.index') }}" class="mt-1 inline-flex items-center gap-2 px-5 py-2.5 rounded-[6px] bg-light-secondary text-light-on-secondary font-body font-semibold text-[14px] hover:bg-light-primary transition-colors duration-150">
                            <span>Reset Filter</span>
                        </a>
                    @else
                        <h2 class="font-headline font-semibold text-[20px] text-light-primary">Belum ada proyek mahasiswa</h2>
                        <p class="font-body text-[14px] text-light-on-surface-variant max-w-md">
                            Saat ini belum ada data portofolio proyek mahasiswa yang tersimpan di database.
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
