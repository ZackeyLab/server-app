@props([
    'url',
    'interval' => 0,
    'limit' => 0,
])

<div
    x-data="polling(@js($url), @js($interval), @js($limit))"
    {{ $attributes }}
>
    {{ $slot }}
</div>
