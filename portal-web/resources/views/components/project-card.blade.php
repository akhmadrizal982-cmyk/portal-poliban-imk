@props([
    'project',
    'hideOnMobile' => false,
])

@php
    $thumbnailPath = $project->thumbnail
        ? (str_starts_with($project->thumbnail, 'http') ? $project->thumbnail : asset($project->thumbnail))
        : asset('images/fasilitas-lab.jpg');
    $detailUrl = route('portfolio.show', $project->slug);
@endphp

<article class="{{ $hideOnMobile ? 'hidden md:flex' : 'flex' }} bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] overflow-hidden flex-col justify-between h-full">
    <div>
        <a href="{{ $detailUrl }}" class="block overflow-hidden border-b border-light-outline-variant bg-light-surface-container-low">
            <img
                src="{{ $thumbnailPath }}"
                alt="Thumbnail proyek {{ $project->title }}"
                loading="lazy"
                class="w-full h-44 md:h-48 object-cover hover:opacity-95 transition-opacity duration-150"
            >
        </a>
        <div class="p-4 md:p-6 flex flex-col gap-2">
            <span class="font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] text-light-secondary uppercase">
                Oleh {{ $project->student_name }}
            </span>
            <h3 class="font-headline font-semibold text-[16px] leading-[24px] md:text-[18px] md:leading-[26px] text-light-on-surface">
                <a href="{{ $detailUrl }}" class="hover:text-light-secondary transition-colors duration-150">
                    {{ $project->title }}
                </a>
            </h3>
            <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">
                {{ \Illuminate\Support\Str::limit($project->description, 115) }}
            </p>
            @if ($project->tags->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach ($project->tags as $tag)
                        <x-tag-chip
                            :label="$tag->name"
                            :href="route('portfolio.index', ['tags' => [$tag->slug]])"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <footer class="px-4 py-3 md:px-6 md:py-4 border-t border-light-outline-variant bg-light-surface-container-low flex items-center justify-end">
        <a
            href="{{ $detailUrl }}"
            class="font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary inline-flex items-center gap-1 transition-colors duration-150"
        >
            <span>Lihat Detail</span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
