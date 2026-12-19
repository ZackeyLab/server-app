@props([
    'line' => 'solid',
])

@php
    $lineClass = match ($line) {
        'solid' => 'border-solid',
        'dashed' => 'border-dashed',
        'none' => 'border-none',
        default => 'border-solid',
    };
@endphp

<hr class="my-2 border-t border-border {{ $lineClass }}" />