@props([
    'name',
    'label' => null,
    'value' => [],
    'options' => [],
])

@php
    $selected = array_map('strval', (array) old($name, $value));
@endphp

<div class="flex flex-col min-w-0"
    x-data="{
        selected: @js($selected),
        options: @js($options)
    }">

    @if ($label)
        <span class="text-sm text-primary-soft">
            {{ $label }}
        </span>
    @endif

    <input type="hidden" name="{{ $name }}_present" value="1">

    <details class="relative">
        <summary class="flex items-center justify-between gap-2 px-3 py-1 rounded-lg border border-border cursor-pointer list-none">

            <span class="truncate"
                x-text="selected.length
                    ? selected.map(id => options[id]).join('、')
                    : '未選択'">
            </span>

            <x-lucide-chevron-down class="size-4 shrink-0" />
        </summary>

        <div class="flex flex-col gap-2 p-2 mt-1 max-h-48 overflow-y-auto border border-border rounded-lg bg-surface">
            @foreach ($options as $key => $text)
                <label class="flex items-center gap-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="{{ $name }}[]"
                        value="{{ $key }}"
                        x-model="selected"
                    >
                    <span>{{ $text }}</span>
                </label>
            @endforeach
        </div>
    </details>

    @error($name)
        <p class="text-sm text-danger">{{ $message }}</p>
    @enderror

</div>