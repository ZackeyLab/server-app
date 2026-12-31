@props([
    'title',
])

<div class="flex flex-col min-w-0">
    <span class="text-sm text-primary-soft">
        {{ $title }}
    </span>
    <div {{ $attributes->class('text-base text-primary') }}>
        {{ $slot }}
    </div>
</div>