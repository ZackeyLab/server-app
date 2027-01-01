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
    <x-ui.title title="稼働中のサーバーのステータス" icon="gauge" size="md"/>
    <x-ui.divider />
    @forelse ($servers as $server)
        <p class="text-base font-bold">{{ $server->name }}</p>
        <x-ui.frame variant="primary"  type="soft"
            class="gap-4"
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

            {{-- 読み書き --}}
            <div class="flex flex-col">
                <div class="flex items-center justify-between">
                    <div class="px-2 flex flex-col items-start border-l-2 border-safe">
                        <p class="text-xs text-primary-soft">読み込み</p>
                        <span class="font-bold" x-text="data?.read != null ? data.read.toFixed(2) + ' MB/s' : '-'"></span>
                    </div>
                    <div class="px-2 flex flex-col items-end border-r-2 border-caution">
                        <p class="text-xs text-primary-soft">書き込み</p>
                        <span class="font-bold" x-text="data?.write != null ? data.write.toFixed(2) + ' MB/s' : '-'"></span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-primary-soft">60sec</span>
                    <span class="text-sm text-primary-soft">100MB/s</span>
                </div>
                <x-ui.graph
                    history="records"
                    first="read"
                    second="write"
                    :max="100"
                />
            </div>

            {{-- ネットワーク --}}
            <div class="flex flex-col">
                <div class="flex items-center justify-between">
                    <div class="px-2 flex flex-col items-start border-l-2 border-safe">
                        <p class="text-xs text-primary-soft">受信</p>
                        <span class="font-bold" x-text="data?.download != null ? data.download.toFixed(2) + ' Mbps' : '-'"></span>
                    </div>
                    <div class="px-2 flex flex-col items-end border-r-2 border-caution">
                        <p class="text-xs text-primary-soft">送信</p>
                        <span class="font-bold" x-text="data?.upload != null ? data.upload.toFixed(2) + ' Mbps' : '-'"></span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-primary-soft">60sec</span>
                    <span class="text-sm text-primary-soft">100Mbps</span>
                </div>
                <x-ui.graph
                    history="records"
                    first="download"
                    second="upload"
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
    <x-ui.title title="稼働中のサーバーのコンテナ" icon="container" size="md"/>
    <x-ui.divider />
    @forelse ($servers as $server)
        <p class="text-base font-bold">{{ $server->name }}</p>
        <x-ui.frame variant="primary" type="soft"
            x-data="polling('{{ route('servers.containers', $server) }}', 5000)"
        >
            <template
                x-for="(containers, project) in data ?? {}"
                :key="project"
            >
                <div
                    x-show="containers.some(c => c.state === 'running')"
                    class="flex items-center justify-between gap-2"
                >
                    <span
                        class="text-sm truncate text-safe"
                        x-text="project"
                    ></span>
                    <span
                        class="text-sm shrink-0 text-safe"
                        x-text="[
                            ...new Set(
                                containers
                                    .filter(c => c.state === 'running')
                                    .flatMap(c => c.ports ?? [])
                                    .map(p => p.publicPort)
                                    .filter(p => p > 0)
                            )
                        ].sort((a, b) => a - b).join(', ') || '-'"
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
