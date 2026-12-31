@props([
    'name' => 'search',
    'label' => 'キーワード検索',
    'value' => null,
    'placeholder' => '',
])

<div class="flex flex-col">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm text-primary-soft">
            {{ $label }}
        </label>
    @endif

    <div class="flex gap-2">
        <input
            type="search"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value ?? request($name)) }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->class(
                'flex-1 min-w-0 px-3 py-1 rounded-lg border border-border text-base'
            ) }}
        >

        <x-form.button type="submit" variant="primary" class="shrink-0">
            検索
        </x-form.button>
    </div>

    @error($name)
        <p class="text-sm text-danger">
            {{ $message }}
        </p>
    @enderror
</div>
