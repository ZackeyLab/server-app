@forelse ($servers as $server)
    <div class="p-4 flex flex-col gap-2 bg-white border border-slate-300 rounded-lg">

        @php
            $cpu = $resources[$server->id]['cpu'];
            $memory = $resources[$server->id]['memory'];
            $number = app(\Illuminate\Support\Number::class);
        @endphp

        <p class="font-bold">{{ $server->name }}</p>
        <p class="text-sm text-slate-600">
            {{ $cpu ? $cpu['name'] : '-' }}
        </p>

        <div class="flex gap-4">
            <x-progress-circle
                :name="'CPU稼働率'"
                :usage="$cpu ? round($cpu['usage'], 1) : 0"
                :sub="$cpu ? $cpu['cores']. ' コア' : '-'"
            />
            <x-progress-circle
                :name="'メモリ稼働率'"
                :usage="$memory ? round($memory['usage'], 1) : 0"
                :sub="$memory ? $number->fileSize($memory['total'], precision: 2) : '-'"
            />
        </div>

    </div>
@empty
    <p>サーバーが登録されていません</p>
@endforelse