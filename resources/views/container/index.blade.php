<x-layouts.app title="コンテナ一覧">
    <div class="max-w-lg mx-auto flex flex-col gap-4">

        <!-- タイトル -->
        <h1 class="text-2xl font-bold text-slate-600">
            コンテナ情報
        </h1>

        @forelse ($servers as $server)

            <!-- サーバー -->
            <div class="p-4 flex flex-col gap-2 bg-white border border-slate-300 rounded-lg">


                <!-- サーバー名 -->
                <div class="flex justify-between border-b border-slate-300 pb-2">
                    <div class="flex items-center gap-2">
                        <x-lucide-server class="size-6 text-slate-600" />
                        <p class="font-bold text-xl">{{ $server->name }}</p>
                    </div>
                    <div class="">
                    </div>
                </div>

                @if (($containers[$server->id] ?? null) === null)
                    <!-- 接続失敗 -->
                    <p class="text-sm text-slate-400">
                        サーバーに接続できません
                    </p>
                @else

                    <!-- プロジェクト -->
                    @forelse ($containers[$server->id] as $project => $items)
                        <div class="flex flex-col gap-2">

                            <p class="text-medium text-slate-600 line-clamp-1">
                                {{ $project }}
                            </p>

                            <div class="px-4 py-2 flex flex-col gap-2 bg-slate-50 rounded-lg">

                                @foreach ($items as $container)
                                    @php
                                        $ports = $container['ports'] ?? [];
                                        $running = $container['state'] === 'running';
                                    @endphp

                                    <div class="flex items-center justify-between gap-2">

                                        <div @class([
                                            'flex items-center gap-1 min-w-0',
                                            'text-green-600' => $running,
                                            'text-slate-400' => !$running,
                                        ])>
                                            @if ($running)
                                                <x-lucide-circle-play class="size-4 shrink-0" />
                                            @else
                                                <x-lucide-circle-stop class="size-4 shrink-0" />
                                            @endif

                                            <p class="text-sm truncate">
                                                {{ $container['service'] ?? $container['name'] }}
                                            </p>
                                        </div>

                                        @if ($running)
                                            <div class="flex items-center gap-2">
                                                @foreach ($ports as $port)
                                                    @if ($port['publicPort'] > 0)
                                                        <span class="text-sm text-green-600">
                                                            {{ $port['publicPort'] }}
                                                        </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endif

                                    </div>
                                @endforeach

                            </div>
                        </div>
                    @empty
                        <p class="py-2 border-t border-slate-300 text-medium text-slate-600">
                            コンテナはありません
                        </p>
                    @endforelse

                @endif

            </div>

        @empty
            <p class="text-slate-600">
                サーバーが登録されていません
            </p>
        @endforelse

    </div>
</x-layouts.app>
