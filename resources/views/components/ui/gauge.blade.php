@props([
    'variant' => 'primary',
    'usage' => '0',
])

<div {{ $attributes->class('flex flex-col gap-1 w-full') }}>
    {{-- プログレスバー --}}
    <div class="h-2 bg-border rounded-full overflow-hidden">
        <div
            class="h-full variant-{{ $variant }}-fill rounded-full"
            :style="{ width: Math.min(100, Math.max(0, ({{ $usage }}))) + '%' }"
        ></div>
    </div>
</div>
