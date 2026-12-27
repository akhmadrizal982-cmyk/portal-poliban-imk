@props([
    'title',
    'date',
    'excerpt',
    'category',
    'image',
    'alt',
    'href' => '#berita',
])

<article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] overflow-hidden flex flex-col justify-between h-full">
    <div>
        <img
            src="{{ $image }}"
            alt="{{ $alt }}"
            loading="lazy"
            class="w-full h-44 md:h-48 object-cover border-b border-light-outline-variant bg-light-surface-container-low"
        >
        <div class="p-4 md:p-6 flex flex-col gap-2">
            <span class="font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] text-light-secondary uppercase">
                {{ $date }}
            </span>
            <h3 class="font-headline font-semibold text-[16px] leading-[24px] md:text-[18px] md:leading-[26px] text-light-on-surface">
                {{ $title }}
            </h3>
            <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">
                {{ $excerpt }}
            </p>
        </div>
    </div>
    <footer class="px-4 py-3 md:px-6 md:py-4 border-t border-light-outline-variant bg-light-surface-container-low flex items-center justify-between gap-2">
        <span class="font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] text-light-on-surface-variant">
            {{ $category }}
        </span>
        <a
            href="{{ $href }}"
            class="font-body font-semibold text-[14px] text-light-secondary hover:text-light-primary transition-colors duration-150 whitespace-nowrap"
        >
            Baca Berita
        </a>
    </footer>
</article>
