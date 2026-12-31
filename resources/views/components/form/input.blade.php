@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
])

<div class="flex flex-col">
    <label for="{{ $name }}"
        class="block text-sm text-primary-soft">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value ?? request($name)) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' => 'w-full px-3 py-1 rounded-lg border border-border text-base'
        ]) }}
    >
    {{-- エラー --}}
    @error($name)
        <p class="text-sm text-danger">
            {{ $message }}
        </p>
    @enderror
</div>
