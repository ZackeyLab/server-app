<x-layouts.app title="ホーム">
<div class="w-full max-w-lg mx-auto flex flex-col gap-4">

    <x-ui.title title="ダッシュボード" icon="gauge" size="lg" />

    @forelse ($servers as $server)
        <x-polling
            :url="route('servers.metrics', $server)"
            :interval="1000"
            :limit="60"
        >
            <x-ui.frame>
                <x-ui.title title="{{ $server->name }}" icon="server">
                    <span x-text="data?.uptime ?? '-'"></span>
                </x-ui.title>

                <x-ui.divider />
                <x-ui.divider line="none"/>

                {{-- CPU メモリ --}}
                <div class="flex items-center justify-between">
                    <div class="px-2 flex flex-col items-start border-l-2 border-accent">
                        <p class="text-xs text-primary-soft">CPU</p>
                        <span class="font-bold" x-text="data?.cpu != null ? data.cpu.toFixed(2) + ' %' : '-'"></span>
                    </div>
                    <div class="px-2 flex flex-col items-end border-r-2 border-accent">
                        <p class="text-xs text-primary-soft">メモリ</p>
                        <span class="font-bold" x-text="data?.memory != null ? data.memory.toFixed(2) + ' %' : '-'"></span>
                    </div>
                </div>
                <x-ui.content title="60sec" size="sm" class="text-primary-soft">100%</x-ui.content>
                <x-ui.graph
                    history="records"
                    first="cpu"
                    second="memory"
                    :max="100"
                />

                <x-ui.divider line="none"/>

                <div class="flex gap-4">
                    <div class="w-full flex flex-col">

                    </div>
                    {{-- ネットワーク --}}
                    <div class="w-full flex flex-col">
                        <div class="flex items-center justify-between">
                            <div class="px-2 flex flex-col items-start border-l-2 border-accent">
                                <p class="text-xs text-primary-soft">ダウンロード</p>
                                <span class="text-sm font-bold" x-text="data?.download != null ? data.download.toFixed(1) + ' Mbps' : '-'"></span>
                            </div>
                            <div class="px-2 flex flex-col items-end border-r-2 border-accent">
                                <p class="text-xs text-primary-soft">アップロード</p>
                                <span class="text-sm font-bold" x-text="data?.upload != null ? data.upload.toFixed(1) + ' Mbps' : '-'"></span>
                            </div>
                        </div>
                        <x-ui.content title="60sec" size="sm" class="text-primary-soft">100Mbps</x-ui.content>
                        <x-ui.graph
                            history="records"
                            first="download"
                            second="upload"
                            :max="100"
                        />
                    </div>
                </div>

                <x-ui.divider line="none"/>

            </x-ui.frame>
        </x-polling>
    @empty
        <p>サーバーが登録されていません</p>
    @endforelse

</div>
</x-layouts.app>
