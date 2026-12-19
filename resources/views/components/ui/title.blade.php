@props([
    'title' => '',
    'size' => 'sm',
    'icon' => null,
])

@php
    $titleClass = match ($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        default => 'text-lg',
    };
    $iconClass = match ($size) {
        'sm' => 'size-6',
        'lg' => 'size-8',
        default => 'size-6',
    };
@endphp

<div class="flex items-center justify-between">
    <div class="flex items-center gap-2">
        @if($icon)
            <x-dynamic-component :component="'lucide-' . $icon" class="{{ $iconClass }}" />
        @endif
        <h1 class="{{ $titleClass }} font-bold">{{ $title }}</h1>
    </div>
    <div class="flex items-center gap-2">
        {{ $slot }}
    </div>
</div>