<x-layouts.app title="コンテナ一覧">

<!-- 上部セクション（タイトル） -->
<x-ui.title title="コンテナ一覧" icon="container" size="lg"/>

<div class="w-full max-w-lg mx-auto flex flex-col gap-2">

    <!-- サーバー一覧 -->
    @forelse ($servers as $server)
        <x-ui.frame>
            
            <!-- サーバー名 -->
            <x-ui.title title="{{ $server->name }}" icon="server"/>

            <!-- コンテナ -->
            @if (($containers[$server->id] ?? null) === null)
                <!-- 接続失敗 -->
                <x-ui.divider />
                <p>サーバーに接続できません</p>
            @else

                <!-- プロジェクト -->
                @forelse ($containers[$server->id] as $project => $items)

                    <x-ui.divider />
                    <x-ui.content title="{{ $project }}"/>

                    <x-ui.frame variant="primary" type="soft">
                        @foreach ($items as $container)

                            @php
                                $ports = $container['ports'] ?? [];
                                $running = $container['state'] === 'running';
                            @endphp

                            <x-ui.content
                                size="sm"
                                :class="$running ? 'text-safe' : 'text-primary-soft'"
                                :icon="$running ? 'circle-play' : 'circle-stop'"
                                :title="$container['service'] ?? $container['name']"
                            >
                                @if ($running)
                                    @foreach ($ports as $port)
                                        @if ($port['publicPort'] > 0)
                                            <span>{{ $port['publicPort'] }}</span>
                                        @endif
                                    @endforeach
                                @endif
                            </x-ui.content>

                            @unless ($loop->last)
                                <x-ui.divider />
                            @endunless

                        @endforeach
                    </x-ui.frame>

                @empty
                    <x-ui.divider />
                    <p>コンテナはありません</p>
                @endforelse

            @endif

        </x-ui.frame>
    @empty
        <p>サーバーが登録されていません</p>
    @endforelse

</div>
</x-layouts.app>
