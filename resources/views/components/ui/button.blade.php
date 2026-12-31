@props([
    'variant' => 'primary',
    'size' => 'lg',
    'href' => null,
])

@php
    $sizeClass = match ($size) {
        'sm' => 'px-3 py-0.5 text-sm',
        'lg' => 'px-3 py-1 text-base',
        default => 'px-3 py-1 text-base',
    };
    $buttonClass = "variant-{$variant}-fill font-bold inline-flex items-center justify-center gap-2 {$sizeClass} rounded-lg cursor-pointer";
@endphp

@if($href !== null)
    <a href="{{ $href }}" {{ $attributes->class($buttonClass) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->class($buttonClass)->merge(['type' => 'button']) }}>
        {{ $slot }}
    </button>
@endif
