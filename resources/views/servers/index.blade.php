<x-layouts.app title="サーバー一覧">

<!-- 上部セクション（タイトル＋新規作成ボタン） -->
<x-ui.title title="サーバー一覧" icon="server" size="lg">
    <x-ui.button :href="route('servers.create')" size="lg">
        サーバー登録
    </x-ui.button>
</x-ui.title>

<div class="w-full max-w-lg mx-auto flex flex-col gap-2">

    <!-- サーバー一覧 -->
    @forelse ($servers as $server)

        @php
            $status = $statuses[$server->id] ?? false;
        @endphp

        <x-ui.frame>
            <!-- サーバー名 -->
            <x-ui.title title="{{ $server->name }}" icon="server">
                <x-ui.button :href="route('servers.show', $server)" size="sm">
                    詳細
                </x-ui.button>
            </x-ui.title>

            <x-ui.divider />

            <!-- 接続情報 -->
            <x-ui.content title="{{ $server->host }}:{{ $server->port }}" class="text-primary-soft">
                @if ($status)
                    <p class="text-safe">接続中</p>
                    <x-lucide-wifi class="size-4 text-safe" />
                @else
                    <p class="text-danger">接続不明</p>
                    <x-lucide-wifi-off class="size-4 text-danger" />
                @endif
            </x-ui.content>
        </x-ui.frame>

    @empty
        <p>サーバーが登録されていません</p>
    @endforelse

</div>

</x-layouts.app>