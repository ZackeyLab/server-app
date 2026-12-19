@props([
    'title' => '',
    'size' => 'lg',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'text-sm',
        'lg' => 'text-base',
        default => 'text-base',
    };

@endphp

<div {{ $attributes->class(
    "flex items-center justify-between {$sizeClass}"
) }}>
    <p>{{ $title }}</p>
    <div class="flex items-center gap-2">
        {{ $slot }}
    </div>
</div>