@props([
    'variant' => 'surface',
    'type' => 'fill',
    'mobile' => false,
])

<div {{ $attributes->class([
    'flex flex-col gap-2 p-4 rounded-lg overflow-hidden',
    "variant-{$variant}-{$type}",
    'max-mobile:rounded-none max-mobile:border-x-0 max-mobile:border-t-0' => $mobile,
]) }}>
    {{ $slot }}
</div>
