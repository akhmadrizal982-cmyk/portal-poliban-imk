@props([
    'label',
    'href' => null,
    'active' => false,
    'variant' => 'default', // default | gold
])

@php
    $classes = 'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label font-medium text-[12px] leading-[14px] tracking-[0.6px] transition-colors duration-150 ';

    if ($variant === 'gold') {
        $classes .= 'bg-gold-soft text-on-gold-soft';
    } elseif ($active) {
        $classes .= 'bg-light-primary text-light-on-primary';
    } else {
        $classes .= 'bg-light-secondary-container text-light-on-secondary-container';
        if ($href) {
            $classes .= ' hover:bg-light-secondary hover:text-light-on-secondary';
        }
    }
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $label }}
    </a>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>
        {{ $label }}
    </span>
@endif
