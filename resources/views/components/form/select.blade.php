@props([
    'name',
    'label' => null,
    'value' => null,
    'options' => null,
    'instant' => false,
])

<div class="flex flex-col min-w-0">

    @if ($label)
        <label for="{{ $name }}" class="block text-sm text-primary-soft">
            {{ $label }}
        </label>
    @endif

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->class(
            'w-full min-w-0 px-3 py-1 rounded-lg border border-border text-base'
        )->merge($instant ? [
            'onchange' => 'this.form.requestSubmit()'
        ] : []) }}
    >
        @if ($options !== null)
            @foreach ($options as $key => $text)
                <option
                    value="{{ $key }}"
                    @selected((string) $key === (string) old($name, $value))
                >
                    {{ $text }}
                </option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

    @error($name)
        <p class="text-sm text-danger">
            {{ $message }}
        </p>
    @enderror

</div>