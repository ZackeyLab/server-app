@props([
    'variant' => 'primary',
    'type' => 'submit',
])

<button {{ $attributes->class(
        "inline-flex items-center justify-center rounded-lg px-3 py-1 text-base font-bold variant-{$variant}-fill"
    ) }}
    type="{{ $type }}"
    >
    {{ $slot }}
</button>
