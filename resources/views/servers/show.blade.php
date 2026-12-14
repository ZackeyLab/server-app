@php
    $system = $resources['system'];
    $cpu = $resources['cpu'];
    $memory = $resources['memory'];
    $swap = $resources['swap'];
    $storage = $resources['storage'];
    $containers = $resources['containers'];

    $number = app(\Illuminate\Support\Number::class);
@endphp

<x-layouts.app title="サーバー詳細">
<div class="max-w-lg mx-auto flex flex-col gap-4">

    <!-- 一覧に戻るリンク -->
    <a href="{{ route('servers.index') }}" class="flex items-center gap-2">
        <x-lucide-undo-2 class="size-4 text-slate-600" />
        <p class="text-slate-600 text-sm">一覧に戻る</p>
    </a>

    <!-- 上部セクション（タイトル＋新規作成ボタン） -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-slate-600">サーバー詳細</h1>
        <div class="flex gap-2">
            <form
                action="{{ route('servers.destroy', $server) }}"
                method="POST"
                class="max-w-md"
                onsubmit="return confirm('このサーバーを削除しますか？')"
            >
                @csrf
                @method('DELETE')
                <x-form.button type="submit" color="danger">
                    削除
                </x-form.button>
            </form>
            <x-form.button
                class="relative z-10"
                type="button"
                color="primary"
                :href="route('servers.edit', $server)"
            >
                編集
            </x-form.button>
        </div>
    </div>

    <!-- 登録情報 -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-server class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                登録情報
            </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">サーバー名</p>
            <p class="text-medium text-slate-600">{{ $server->name }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">ホスト</p>
            <p class="text-medium text-slate-600">{{ $server->host }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">ポート</p>
            <p class="text-medium text-slate-600">{{ $server->port }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">接続状況</p>
            <p class="text-medium text-slate-600">{{ $status ? '接続中' : '未接続' }}</p>
        </div>
    </div>

    <!-- SYSTEM -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-monitor class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                システム
            </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">ホスト名</p>
            <p class="text-medium text-slate-600">{{ $system ? $system['hostname'] : '-' }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">ＯＳ</p>
            <p class="text-medium text-slate-600">{{ $system ? $system['os'] : '-' }} </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">カーネル</p>
            <p class="text-medium text-slate-600">{{ $system ? $system['kernel'] : '-' }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">アーキテクチャ</p>
            <p class="text-medium text-slate-600">{{ $system ? $system['architecture'] : '-' }}</p>
        </div>
    </div>

    <!-- CPU -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-cpu class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                CPU
            </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">モデル</p>
            <p class="text-medium text-slate-600">{{ $cpu ? $cpu['name'] : '-' }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">コア数</p>
            <p class="text-medium text-slate-600">{{ $cpu ? $cpu['cores'].' コア' : '-' }} </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">スレッド数</p>
            <p class="text-medium text-slate-600">{{ $cpu ? $cpu['threads'] . ' スレッド' : '-' }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">最大周波数</p>
            <p class="text-medium text-slate-600">{{ isset($cpu['max_frequency']) ? $number->format($cpu['max_frequency'] / 1e9, precision: 2) . ' GHz' : '-' }}</p>
        </div>
    </div>

    <!-- メモリ -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-memory-stick class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                メモリ
            </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">合計容量</p>
            <p class="text-medium text-slate-600">{{ $memory ? $number->fileSize($memory['total'], precision: 2) : '-' }}</p>
        </div>
    </div>

    <!-- スワップ -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-memory-stick class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                スワップ
            </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">合計容量</p>
            <p class="text-medium text-slate-600">{{ $swap ? $number->fileSize($swap['total'], precision: 2) : '-' }}</p>
        </div>
    </div>

    <!-- ストレージ -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-hard-drive class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                ストレージ
            </p>
        </div>
        <div class="flex items-center justify-between border-t border-slate-300 py-2">
            <p class="text-medium text-slate-600">合計容量</p>
            <p class="text-medium text-slate-600">{{ $storage ? $number->fileSize($storage['total'], precision: 2) : '-' }}</p>
        </div>
    </div>

    <!-- コンテナ -->
    <div class="px-4 flex flex-col bg-white border border-slate-300 rounded-lg">
        <div class="flex items-center gap-1 py-2">
            <x-lucide-container class="size-6 text-slate-600" />
            <p class="text-xl text-slate-600 font-bold">
                コンテナ
            </p>
        </div>

        @forelse ($containers as $project => $items)
            <div class="py-2 flex flex-col gap-2 border-t border-slate-300">
                <p class="text-medium text-slate-600 line-clamp-1">{{ $project }}</p>
                <div class="px-4 py-2 flex flex-col gap-2 bg-slate-50 rounded-lg">
                @foreach ($items as $container)
                    @php
                        $ports = $container['ports'] ?? [];
                    @endphp

                    <div class="flex items-center justify-between">
                        @if ($container['state'] === 'running')
                            <div class="flex items-center gap-1">
                                <x-lucide-circle-play class="size-4 text-green-600" />
                                <p class="text-sm text-green-600 line-clamp-1">{{ $container['service'] ?? $container['name'] }}</p>
                            </div>
                                @foreach ($ports as $port)
                                    @if ($port['publicPort'] > 0)
                                        <span class="text-sm text-green-600">
                                            {{ $port['publicPort'] }}
                                        </span>
                                    @endif
                                @endforeach
                            @else
                            <div class="flex items-center gap-1">
                                <x-lucide-circle-stop class="size-4 text-slate-400" />
                                <p class="text-sm text-slate-400 line-clamp-1">{{ $container['service'] ?? $container['name'] }}</p>
                            </div>
                        @endif
                    </div>

                @endforeach
                </div>
            </div>
        @empty
            <p class="py-2 border-t border-slate-300 text-medium text-slate-600">コンテナはありません</p>
        @endforelse

    </div>




</div>
</x-layouts.app>
