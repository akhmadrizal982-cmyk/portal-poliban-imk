@extends('layouts.app')

@section('title', $project->title)

@php
    $thumbnailPath = $project->thumbnail
        ? (str_starts_with($project->thumbnail, 'http') ? $project->thumbnail : asset($project->thumbnail))
        : asset('images/fasilitas-lab.jpg');
@endphp

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 py-6 md:py-8 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="font-label font-medium text-[12px] text-light-on-surface-variant flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('portfolio.index') }}" class="hover:text-light-primary">Portofolio</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-primary truncate">{{ $project->title }}</span>
            </nav>
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-1 font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary self-start">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Portofolio</span>
            </a>
        </div>
    </section>

    <section class="py-8 md:py-12 bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1248px] mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-start">
            {{-- Konten Utama (8 kolom) --}}
            <article class="lg:col-span-8 flex flex-col gap-6">
                <div class="rounded-[8px] overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img
                        src="{{ $thumbnailPath }}"
                        alt="Thumbnail proyek {{ $project->title }}"
                        class="w-full aspect-video object-cover"
                    >
                </div>

                <div class="flex flex-col gap-2">
                    <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">
                        Portofolio Proyek Mahasiswa
                    </span>
                    <h1 class="font-display font-bold text-[26px] leading-[32px] md:text-[36px] md:leading-[44px] tracking-[-0.5px] text-light-primary text-balance">
                        {{ $project->title }}
                    </h1>
                </div>

                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 md:p-8 flex flex-col gap-3">
                    <h2 class="font-headline font-semibold text-[20px] leading-[28px] text-light-primary">
                        Deskripsi Proyek
                    </h2>
                    <div class="font-body text-[15px] leading-[26px] text-light-on-surface-variant max-w-prose whitespace-pre-line">{{ $project->description }}</div>
                </div>

                @if ($project->tags->isNotEmpty())
                    <div class="flex flex-col gap-2">
                        <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-on-surface-variant uppercase">
                            Tag Teknologi &amp; Topik
                        </span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($project->tags as $tag)
                                <x-tag-chip :label="$tag->name" :href="route('portfolio.index', ['tags' => [$tag->slug]])" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            {{-- Panel Metadata (4 kolom) --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-5 md:p-6 flex flex-col gap-4">
                <h2 class="font-headline font-semibold text-[18px] text-light-primary border-b border-light-outline-variant pb-3">
                    Informasi Proyek
                </h2>
                <dl class="flex flex-col gap-3 text-[14px]">
                    <div class="flex flex-col gap-0.5">
                        <dt class="font-label font-medium text-[12px] text-light-on-surface-variant uppercase">Nama Mahasiswa</dt>
                        <dd class="font-body font-semibold text-light-on-surface">{{ $project->student_name }}</dd>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <dt class="font-label font-medium text-[12px] text-light-on-surface-variant uppercase">Tanggal Dibuat</dt>
                        <dd class="font-body font-semibold text-light-on-surface">
                            {{ $project->created_at?->translatedFormat('d F Y') ?? '-' }}
                        </dd>
                    </div>
                    <div class="flex flex-col gap-0.5">
                        <dt class="font-label font-medium text-[12px] text-light-on-surface-variant uppercase">Jumlah Tag</dt>
                        <dd class="font-body font-semibold text-light-on-surface tabular-nums">{{ $project->tags->count() }} tag</dd>
                    </div>
                </dl>

                @if ($project->project_url)
                    <div class="pt-3 border-t border-light-outline-variant flex flex-col gap-2">
                        <a
                            href="{{ $project->project_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-[6px] bg-light-primary text-light-on-primary font-body font-semibold text-[14px] hover:bg-light-secondary transition-colors duration-150"
                        >
                            <span>Buka Tautan Proyek</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                        </a>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    {{-- Proyek Terkait --}}
    @if ($relatedProjects->isNotEmpty())
        <section class="py-10 md:py-14 bg-light-surface-container-low">
            <div class="max-w-[1248px] mx-auto px-4 md:px-6 flex flex-col gap-6">
                <div class="flex items-end justify-between gap-2 border-b border-light-outline-variant pb-3">
                    <div class="flex flex-col gap-1">
                        <span class="font-label font-medium text-[12px] tracking-[0.5px] text-light-secondary uppercase">Berdasarkan Tag Serupa</span>
                        <h2 class="font-headline font-bold text-[24px] leading-[32px] text-light-primary">Proyek Terkait</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 items-stretch">
                    @foreach ($relatedProjects as $related)
                        <x-project-card :project="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
