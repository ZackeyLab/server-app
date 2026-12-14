@forelse ($servers as $server)
    @php
        $system = $resources[$server->id]['system'];
        $cpu = $resources[$server->id]['cpu'];
        $memory = $resources[$server->id]['memory'];
        $swap = $resources[$server->id]['swap'];
        $storage = $resources[$server->id]['storage'];
        $network = $resources[$server->id]['network'];
        $containers = $resources[$server->id]['containers'];

        $number = app(\Illuminate\Support\Number::class);

        // 容量使用率の算出
        $usage = fn ($capacity) => ($capacity['total'] ?? 0) > 0
            ? round($capacity['used'] / $capacity['total'] * 100, 1)
            : 0;

        // 稼働時間の変換
        $uptime = $system['uptime'] ?? 0;

        $days = intdiv($uptime, 86400);
        $hours = intdiv($uptime % 86400, 3600);
        $minutes = intdiv($uptime % 3600, 60);
        $seconds = $uptime % 60;

        // 通信速度のゲージ上限（1 Gbps）
        $networkMax = 25000000; // max 200 Mbps (25MB/s)

        $rxRate = $network['rx_rate'] ?? 0;
        $txRate = $network['tx_rate'] ?? 0;

        $rxUsage = min(100, $rxRate / $networkMax * 100);
        $txUsage = min(100, $txRate / $networkMax * 100);
    @endphp

    <div class="p-4 flex flex-col gap-2 bg-white border border-slate-300 rounded-lg">

        <!-- サーバー名 + 稼働時間 -->
        <div class="flex justify-between">
            <div class="flex items-center gap-2">
                <x-lucide-server class="size-6 text-slate-600" />
                <p class="font-bold text-xl">{{ $server->name }}</p>
            </div>
            <div class="flex items-center justify-between gap-1">
                <x-lucide-clock class="size-4 text-slate-600" />
                <p class="text-sm text-slate-600">
                    {{ $days }}d {{ $hours }}h {{ $minutes }}m {{ $seconds }}s
                </p>
            </div>
        </div>

        <!-- リソース使用率 -->
        <div class="py-2 grid grid-cols-3 gap-4">
            <x-progress-circle
                name="CPU"
                :usage="$cpu['usage'] ?? 0"
            />
            <x-progress-circle
                name="メモリ"
                :usage="$usage($memory)"
            />
            <x-progress-circle
                name="スワップ"
                :usage="$usage($swap)"
            />
        </div>

        <!-- ネットワーク使用率 -->
        <div class="pb-2 flex gap-4">

            <!-- ダウンロード -->
            <div class="w-full flex flex-col items-center justify-between">
                <div class="w-full flex items-end justify-between">
                    <p class="text-sm text-slate-600">ダウンロード</p>
                    <p class="text-md text-slate-600 font-bold">{{ $number->fileSize($rxRate, precision: 1) ?? 0 }}/s</p>
                </div>
                <x-progress-bar :usage="$rxUsage"/>
            </div>

            <!-- アップロード -->
            <div class="w-full flex flex-col items-center justify-between">
                <div class="w-full flex items-end justify-between">
                    <p class="text-sm text-slate-600">アップロード</p>
                    <p class="text-md text-slate-600 font-bold">{{ $number->fileSize($txRate, precision: 1) ?? 0 }}/s</p>
                </div>
                <x-progress-bar :usage="$txUsage"/>
            </div>

        </div>


        <!-- ストレージ -->
        <div class="p-2 flex flex-col items-center justify-between  border border-slate-300 rounded-lg">

            <!-- ストレージ使用率 -->
            <div class="w-full flex items-end justify-between">
                <p class="text-sm text-slate-600">ストレージ使用率</p>
                <div class="flex items-end gap-2">
                    <p class="block text-md text-slate-600 font-bold">
                        {{ $number->fileSize($storage['used'], precision: 2) ?? 0 }}
                    </p>
                    <p class="text-sm text-slate-600">
                        / {{ $number->fileSize($storage['total'], precision: 2) ?? 0 }}
                    </p>
                </div>

            </div>
            <x-progress-bar :usage="$usage($storage)"/>

        </div>

        <!-- コンテナ -->
        <div class="p-2 flex flex-col gap-2 border border-slate-300 rounded-lg">
        @forelse ($containers as $project => $items)
            <div class="flex rounded-lg items-center bg-blue-50">
                <div class="w-full px-2">
                    <p class="text-medium text-blue-400 font-bold line-clamp-1">{{ $project }}</p>
                </div>

                <div class="w-full flex flex-col gap-2 p-2 rounded-lg">
                    @foreach ($items as $container)
                        @php
                            $ports = $container['ports'] ?? [];
                        @endphp

                        <div class="flex items-center justify-between">
                            <p class="text-sm text-slate-600 line-clamp-1">
                                {{ $container['service'] ?? $container['name'] }}
                            </p>

                            @foreach ($ports as $port)
                                @if ($port['publicPort'] > 0)
                                    <span class="text-sm text-slate-600">
                                        {{ $port['publicPort'] }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-medium text-slate-600">
                コンテナは存在しません
            </p>
        @endforelse
        </div>

    </div>
@empty
    <p>接続可能なサーバーがありません</p>
@endforelse
