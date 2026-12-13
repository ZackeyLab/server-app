@props([
    'name',
    'usage' => 0,

])

@php
    $progress = round(max(0, min(100, $usage)), 1);
@endphp

<div {{ $attributes->class('relative w-full') }}>
    <svg viewBox="15 15 170 111" class="block w-full">

        {{-- 背景 --}}
        <path
            d="M 22.73 120.71 A 80 80 0 1 1 177.27 120.71"
            class="fill-none stroke-slate-100"
            stroke-width="8"
            stroke-linecap="round"
        />

        {{-- 進捗 --}}
        @if ($progress > 0)
            <path
                d="M 22.73 120.71 A 80 80 0 1 1 177.27 120.71"
                class="fill-none stroke-blue-400"
                stroke-width="8"
                stroke-linecap="round"
                pathLength="100"
                stroke-dasharray="{{ $progress }} 100"
            />
        @endif

    </svg>

    {{-- 中央の文字 --}}
    <div class="absolute inset-0 flex flex-col items-center justify-end">

        <span class="text-sm text-slate-400">
            {{ $name }}
        </span>

        <span class="text-2xl font-bold text-slate-600">
            {{ $progress }}%
        </span>

    </div>
</div>