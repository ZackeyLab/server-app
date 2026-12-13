<x-layouts.app title="サーバー一覧">
<div class="max-w-lg mx-auto flex flex-col gap-4">

    <!-- 上部セクション（タイトル＋新規作成ボタン） -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-slate-600">サーバー一覧</h1>
        <x-form.button
            type="button"
            color="secondary"
            :href="route('servers.create')"
        >
            サーバー登録
        </x-form.button>
    </div>

    <!-- サーバー一覧 -->
    @forelse ($servers as $server)
        @php
            $status = $statuses[$server->id] ?? false;
        @endphp

        <div class="relative p-4 flex flex-col gap-2 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">

            <!-- 詳細画面へのリンク -->
            <a
                href="{{ route('servers.show', $server) }}"
                class="absolute inset-0 rounded-lg"
                aria-label="{{ $server->name }}の詳細"
            ></a>

            <!-- サーバー名 -->
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <x-lucide-server class="size-6 text-slate-600" />
                    <p class="font-bold text-xl">{{ $server->name }}</p>
                </div>
            </div>

            <!-- 接続情報・接続状態 -->
            <div class="flex justify-between items-center">
                <p class="text-slate-400">
                    {{ $server->host }}:{{ $server->port }}
                </p>

                <div class="flex items-center gap-2">
                    @if ($status)
                        <p class="text-green-600">接続中</p>
                        <x-lucide-wifi class="size-4 text-green-600" />
                    @else
                        <p class="text-red-600">接続不明</p>
                        <x-lucide-wifi-off class="size-4 text-red-600" />
                    @endif
                </div>
            </div>

        </div>
    @empty
        <p>サーバーが存在しません</p>
    @endforelse



</div>
</x-layouts.app>