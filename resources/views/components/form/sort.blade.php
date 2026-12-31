@props([
    'action',
    'options',
    'default' => 'created_at',
    'preserve' => [],
])

@php
    $orderOptions = [
        'asc' => '昇順',
        'desc' => '降順',
    ];
@endphp

<form
    action="{{ $action }}"
    method="GET"
    {{ $attributes->class('grid grid-cols-2 gap-2') }}
>
    <!-- フィルタ条件の保持 -->
    @foreach ($preserve as $name)
        <input
            type="hidden"
            name="{{ $name }}"
            value="{{ request()->query($name) }}"
        >
    @endforeach

    <!-- ソート対象 -->
    <x-form.select
        name="sort_by"
        aria-label="並び替え対象"
        :options="$options"
        :value="request('sort_by', $default)"
        :instant="true"
    />

    <!-- 昇順・降順 -->
    <x-form.select
        name="sort_order"
        aria-label="並び順"
        :options="$orderOptions"
        :value="request('sort_order', 'desc')"
        :instant="true"
    />
</form>