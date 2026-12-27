@props([
    'title',
    'date',
    'excerpt' => null,
    'important' => false,
    'href' => '#berita',
])

<a
    href="{{ $href }}"
    class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[8px] p-4 flex flex-col gap-1.5 hover:border-light-secondary focus:outline-none focus:ring-2 focus:ring-light-secondary transition-colors duration-150"
>
    <div class="flex items-center justify-between gap-2">
        <span class="font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] text-light-secondary uppercase">
            {{ $date }}
        </span>
        @if ($important)
            <x-tag-chip label="Penting" variant="gold" />
        @endif
    </div>
    <h3 class="font-headline font-semibold text-[16px] leading-[24px] text-light-on-surface text-balance">
        {{ $title }}
    </h3>
    @if ($excerpt)
        <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant">
            {{ $excerpt }}
        </p>
    @endif
</a>
