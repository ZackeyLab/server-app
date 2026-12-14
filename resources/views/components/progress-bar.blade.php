@props([
    'usage' => 0,
])

@php
    $progress = round(max(0, min(100, $usage)), 1);
@endphp

<div {{ $attributes->class('flex flex-col gap-1 w-full') }}>
    {{-- プログレスバー --}}
    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
        <div
            class="h-full bg-blue-400 rounded-full"
            style="width: {{ $progress }}%"
        ></div>
    </div>
</div>
