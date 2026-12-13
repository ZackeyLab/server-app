@forelse ($servers as $server)
    <div class="p-4 flex flex-col gap-2 bg-white border border-slate-300 rounded-lg">

        @php
            $cpu = $resources[$server->id]['cpu'];
            $memory = $resources[$server->id]['memory'];
            $storage = $resources[$server->id]['storage'];
            $containers = $resources[$server->id]['containers'];
            $number = app(\Illuminate\Support\Number::class);
        @endphp

        <!-- サーバー名 -->
        <div class="flex items-center gap-2">
            <x-lucide-server class="size-6 text-slate-600" />
            <p class="font-bold text-xl">{{ $server->name }}</p>
        </div>

        <!-- 起動ステータス -->
        <div class="py-2 flex gap-4">
            <x-progress-circle
                :name="'CPU'"
                :usage="$cpu ? round($cpu['usage'], 1) : 0"
            />
            <x-progress-circle
                :name="'メモリ'"
                :usage="$memory ? round($memory['usage'], 1) : 0"
            />
            <x-progress-circle
                :name="'ストレージ'"
                :usage="$storage ? round($storage['usage'], 1) : 0"
            />
        </div>

        <!-- コンテナ -->
        @forelse ($containers as $project => $items)
            <div class="p-2 flex flex-col gap-2 border border-slate-300 rounded-lg">
                <p class="text-medium text-slate-600 font-bold line-clamp-1">{{ $project }}</p>
                <div class="flex flex-col gap-2 bg-slate-50 p-2 rounded-lg">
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
            <p class="text-medium text-slate-600">コンテナは存在しません</p>
        @endforelse

    </div>
@empty
    <p>サーバーが登録されていません</p>
@endforelse