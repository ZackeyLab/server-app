@props([
    'title' => '',
    'size' => 'lg',
    'icon' => null,
])

@php
    $titleClass = match ($size) {
        'sm' => 'text-base font-medium',
        'md' => 'text-lg font-bold',
        'lg' => 'text-2xl font-bold',
        default => 'text-2xl font-bold',
    };
    $iconClass = match ($size) {
        'sm' => 'size-4',
        'md' => 'size-6',
        'lg' => 'size-8',
        default => 'size-8',
    };
@endphp

<div class="flex items-center justify-between gap-2">

    <div class="flex items-center gap-2 min-w-0">
        @if ($icon)
            <x-dynamic-component
                :component="'lucide-' . $icon"
                class="{{ $iconClass }} shrink-0"
            />
        @endif

        <h1 class="{{ $titleClass }} truncate">
            {{ $title }}
        </h1>
    </div>

    @if ($slot->isNotEmpty())
        <div {{ $attributes->class('flex items-center gap-2 shrink-0') }}>
            {{ $slot }}
        </div>
    @endif

</div>