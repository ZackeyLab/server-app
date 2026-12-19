@php
    $system = $resources['system'];
    $cpu = $resources['cpu'];
    $memory = $resources['memory'];
    $swap = $resources['swap'];
    $storage = $resources['storage'];
    $number = app(\Illuminate\Support\Number::class);
@endphp

<x-layouts.app title="サーバー詳細">

<!-- 一覧に戻るリンク -->
<a href="{{ route('servers.index') }}" class="flex items-center gap-2">
    <x-lucide-undo-2 class="size-4 text-primary" />
    <p class="text-primary text-sm">一覧に戻る</p>
</a>

<!-- 上部セクション（タイトル＋新規作成ボタン） -->
<x-ui.title title="サーバー詳細" icon="server" size="lg"/>

<div class="w-full max-w-lg mx-auto flex flex-col gap-2">

    <!-- 登録情報 -->
    <x-ui.frame>
        <x-ui.title title="登録情報" icon="info">
            <x-ui.button :href="route('servers.edit', $server)" size="sm">
                編集
            </x-ui.button>
        </x-ui.title>
        <x-ui.divider />
        <x-ui.content title="サーバー名">{{ $server->name }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="ホスト">{{ $server->host }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="ポート">{{ $server->port }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="接続状況">
            @if ($status)
                <p class="text-safe">接続中</p>
                <x-lucide-wifi class="size-4 text-safe" />
            @else
                <p class="text-danger">接続不明</p>
                <x-lucide-wifi-off class="size-4 text-danger" />
            @endif
        </x-ui.content>
    </x-ui.frame>

    <!-- システム -->
    <x-ui.frame>
        <x-ui.title title="システム" icon="monitor"/>
        <x-ui.divider />
        <x-ui.content title="ホスト名">{{ $system ? $system['hostname'] : '-' }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="OS">{{ $system ? $system['os'] : '-' }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="カーネル">{{ $system ? $system['kernel'] : '-' }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="アーキテクチャ">{{ $system ? $system['architecture'] : '-' }}</x-ui.content>
    </x-ui.frame>

    <!-- CPU-->
    <x-ui.frame>
        <x-ui.title title="CPU" icon="cpu"/>
        <x-ui.divider />
        <x-ui.content title="モデル">{{ $cpu ? $cpu['name'] : '-' }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="コア数">{{ $cpu ? $cpu['cores'] . ' コア' : '-' }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="スレッド数">{{ $cpu ? $cpu['threads'] . ' スレッド' : '-' }}</x-ui.content>
        <x-ui.divider />
        <x-ui.content title="クロック周波数">
            {{ isset($cpu['max_frequency']) ? $number->format($cpu['max_frequency'] / 1e9, precision: 2) . ' GHz' : '-' }}
        </x-ui.content>
    </x-ui.frame>

    <!-- Memory/storage-->
    <x-ui.frame>
        <x-ui.title title="メモリ/ストレージ" icon="database"/>
        <x-ui.divider />
        <x-ui.content title="メモリ容量">
            {{ $memory ? $number->fileSize($memory['total'], precision: 2) : '-' }}
        </x-ui.content>
        <x-ui.divider />
        <x-ui.content title="スワップ容量">
            {{ $swap ? $number->fileSize($swap['total'], precision: 2) : '-' }}
        </x-ui.content>
        <x-ui.divider />
        <x-ui.content title="ストレージ容量">
            {{ $storage ? $number->fileSize($storage['total'], precision: 2) : '-' }}
        </x-ui.content>
    </x-ui.frame>

    <!-- サーバー削除フォーム -->
    <div class="flex justify-end">
        <form
            action="{{ route('servers.destroy', $server) }}"
            method="POST"
            onsubmit="return confirm('このサーバーを削除しますか？')"
        >
            @csrf
            @method('DELETE')
            <x-ui.button type="submit" variant="danger" size="lg">
                登録削除
            </x-ui.button>
        </form>
    </div>

</div>
</x-layouts.app>
