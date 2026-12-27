@props([
    'name',
    'shortName' => null,
    'icon',
    'programs',
    'degree' => 'D3 & D4',
])

<article class="bg-light-surface-container-low border border-light-outline-variant rounded-[8px] p-4 md:p-6 flex flex-col gap-2 h-full">
    {{-- Tampilan Mobile ringkas (sesuai beranda_mobile_360px.html) --}}
    <div class="flex md:hidden items-center justify-between gap-3">
        <span class="font-headline font-semibold text-[16px] leading-[24px] text-light-primary">
            {{ $shortName ?? $name }}
        </span>
        <span class="font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] text-light-secondary shrink-0">
            {{ $degree }}
        </span>
    </div>

    {{-- Tampilan Desktop lengkap (sesuai beranda_desktop_1366px.html) --}}
    <div class="hidden md:flex flex-col gap-2 h-full">
        <div class="flex items-center justify-between gap-2">
            <span class="material-symbols-outlined text-[20px] text-light-primary" aria-hidden="true">{{ $icon }}</span>
            <x-tag-chip :label="$degree" />
        </div>
        <h3 class="font-headline font-semibold text-[18px] leading-[26px] text-light-primary">
            {{ $name }}
        </h3>
        <p class="font-body text-[14px] leading-[22px] text-light-on-surface-variant text-pretty">
            {{ $programs }}
        </p>
    </div>
</article>
