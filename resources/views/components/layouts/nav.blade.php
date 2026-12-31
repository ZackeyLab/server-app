@php
    $items = [
        ['label' => 'ホーム', 'route' => 'home', 'icon' => 'home'],
        ['label' => 'ユーザー', 'route' => 'users.index', 'icon' => 'users'],
        ['label' => 'コンテナ', 'route' => 'container.index', 'icon' => 'container'],
        ['label' => 'サーバー', 'route' => 'servers.index', 'icon' => 'server'],
    ];
@endphp

<nav {{ $attributes->class('items-center justify-between gap-1') }}>

    @foreach ($items as $item)
        @php
            $route = $item['route'];
            $enabled = Route::has($route);
            $prefix = str($route)->beforeLast('.index')->toString();
            $active = $enabled && request()->routeIs($route, $prefix . '.*');
        @endphp

        <a
            @if ($enabled)
                href="{{ route($route) }}"
            @else
                aria-disabled="true"
            @endif

            @if ($active)
                aria-current="{{ request()->routeIs($route) ? 'page' : 'location' }}"
            @endif

            @class([
                'flex flex-1 mobile:flex-none flex-col mobile:flex-row items-center justify-center gap-1 px-2 py-1.5 rounded-lg',
                'variant-primary-soft mobile:variant-primary-fill' => $active,
                'text-primary'      => $enabled && !$active,
                'text-primary-soft' => !$enabled,
            ])
        >
            <x-dynamic-component :component="'lucide-' . $item['icon']" class="size-8 mobile:size-4 shrink-0" />
            <span class="text-[12px] mobile:text-sm whitespace-nowrap">{{ $item['label'] }}</span>
        </a>
    @endforeach

</nav>