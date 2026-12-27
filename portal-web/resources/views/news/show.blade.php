@extends('layouts.app')

@section('title', $article['title'])

@section('content')
    <section class="py-8 md:py-12 bg-light-surface">
        <div class="max-w-3xl mx-auto px-4 md:px-6 flex flex-col gap-6">
            <nav aria-label="Breadcrumb" class="font-label font-medium text-[12px] text-light-on-surface-variant flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-light-primary">Berita</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary truncate">{{ $article['category'] }}</span>
            </nav>

            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1 font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary self-start">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Berita</span>
            </a>

            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] overflow-hidden">
                <img
                    src="{{ asset($article['image']) }}"
                    alt="{{ $article['alt'] }}"
                    class="w-full aspect-video object-cover border-b border-light-outline-variant"
                >
                <div class="p-5 md:p-8 flex flex-col gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-tag-chip :label="$article['category']" />
                        <span class="font-label font-medium text-[12px] text-light-on-surface-variant uppercase">{{ $article['date'] }}</span>
                    </div>
                    <h1 class="font-display font-bold text-[24px] leading-[32px] md:text-[32px] md:leading-[40px] text-light-primary text-balance">
                        {{ $article['title'] }}
                    </h1>
                    <div class="pt-2 border-t border-light-outline-variant flex flex-col gap-4">
                        @foreach ($article['content'] as $paragraph)
                            <p class="font-body text-[15px] leading-[26px] text-light-on-surface-variant">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
