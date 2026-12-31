<x-layouts.app title="ホーム">

{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>
    <x-ui.title title="ホーム" icon="home" size="lg" />
</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}
<div class="grid grid-cols-1 @wide:grid-cols-2 mobile:gap-2">

<x-ui.frame mobile>
    <x-ui.title title="稼働中のサーバー" icon="gauge" size="md"/>
    <x-ui.divider />
    @forelse ($servers as $server)
        <p class="text-base font-bold">{{ $server->name }}</p>
        <x-ui.frame variant="primary"  type="soft" 
            class="w-full flex flex-col gap-1"
            x-data="polling('{{ route('servers.metrics', $server) }}', 1000, 60)"
        >

            {{-- CPU メモリ --}}
            <div class="flex flex-col">
                <div class="flex items-center justify-between">
                    <div class="px-2 flex flex-col items-start border-l-2 border-safe">
                        <p class="text-xs text-primary-soft">CPU</p>
                        <span class="font-bold" x-text="data?.cpu != null ? data.cpu.toFixed(2) + ' %' : '-'"></span>
                    </div>
                    <div class="px-2 flex flex-col items-end border-r-2 border-caution">
                        <p class="text-xs text-primary-soft">メモリ</p>
                        <span class="font-bold" x-text="data?.memory != null ? data.memory.toFixed(2) + ' %' : '-'"></span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-primary-soft">60sec</span>
                    <span class="text-sm text-primary-soft">100%</span>
                </div>
                <x-ui.graph
                    history="records"
                    first="cpu"
                    second="memory"
                    :max="100"
                />
            </div>

        </x-ui.frame>
    @empty
        <p>サーバーが登録されていません</p>
    @endforelse
</x-ui.frame>


{{-- 稼働中のコンテナ --}}
<x-ui.frame mobile>
    <x-ui.title title="稼働中のコンテナ" icon="container" size="md"/>
    <x-ui.divider />
    @forelse ($servers as $server)
        <p class="text-base font-bold">{{ $server->name }}</p>
        <x-ui.frame variant="primary"  type="soft" 
            class="w-full flex flex-col gap-1"
            x-data="polling('{{ route('servers.containers', $server) }}', 5000)"
        >
            <template
                x-for="container in Object.values(data ?? {})
                    .flat()
                    .filter(c => c.state === 'running')"
                :key="container.id"
            >
                <div class="flex items-center justify-between gap-2">
                    <span
                        class="text-sm truncate text-safe"
                        x-text="container.project + '-' + container.name"
                    ></span>
                    <span
                        class="text-sm shrink-0 text-safe"
                        x-text="[
                            ...new Set(
                                container.ports
                                    .map(p => p.publicPort)
                                    .filter(p => p != null)
                            )
                        ].join(', ') || '-'"
                    ></span>
                </div>
            </template>
        </x-ui.frame>
    @empty
        <p>サーバーが登録されていません</p>
    @endforelse
</x-ui.frame>

</div>
{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
