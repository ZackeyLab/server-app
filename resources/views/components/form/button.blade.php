@props([
    'type' => 'submit',
    'color' => 'primary',
    'href' => null,
])

@php
    $colors = [
        'primary' => 'bg-slate-600 text-white',
        'secondary' => 'bg-white border border-slate-300 text-slate-600',
        'danger' => 'bg-red-600 text-white',
    ];

    $classes = 'inline-flex items-center justify-center gap-2 rounded-lg px-3 py-1 text-base font-semibold transition cursor-pointer '
        . $colors[$color];
@endphp

@if ($href !== null)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </button>
@endif