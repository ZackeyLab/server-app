@props([
    'url',
    'interval' => 0,
])

<div
    x-data="polling(@js($url), @js($interval))"
    {{ $attributes }}
>
    {{ $slot }}
</div>
