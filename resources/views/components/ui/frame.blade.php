@props([
    'variant' => 'surface',
    'type' => 'soft',
])

<div {{ $attributes->class(
    "variant-{$variant}-{$type} flex flex-col px-4 py-2 rounded-lg overflow-hidden"
) }}>
    {{ $slot }}
</div>