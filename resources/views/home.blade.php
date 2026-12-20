<x-layouts.app title="ホーム">
    <div class="w-full max-w-lg mx-auto flex flex-col gap-4">

        <x-ui.title title="ダッシュボード" icon="gauge" size="lg" />

        @forelse ($servers as $server)
            <x-polling
                :url="route('servers.metrics', $server)"
                :interval="5000"
            >
                <x-ui.frame>
                    <x-ui.title title="{{ $server->name }}" icon="server">
                        <x-ui.button :href="route('servers.show', $server)">
                            詳細へ
                        </x-ui.button>
                    </x-ui.title>

                    <x-ui.divider />

                    {{-- CPU --}}
                    <x-ui.content title="CPU">
                        <span x-text="data?.cpu?.usage != null
                            ? data.cpu.usage + '%'
                            : ''"></span>
                    </x-ui.content>

                    <div class="h-2 rounded-full bg-primary-bg overflow-hidden">
                        <div
                            class="h-full rounded-full bg-accent transition-all"
                            :style="{ width: (data?.cpu?.usage ?? 0) + '%' }"
                        ></div>
                    </div>

                    <x-ui.divider />

                    {{-- メモリ --}}
                    <x-ui.content title="メモリ">
                        <span x-text="data?.memory?.usage != null
                            ? data.memory.usage + '%'
                            : ''"></span>
                    </x-ui.content>

                    <div class="h-2 rounded-full bg-primary-bg overflow-hidden">
                        <div
                            class="h-full rounded-full bg-accent transition-all"
                            :style="{ width: (data?.memory?.usage ?? 0) + '%' }"
                        ></div>
                    </div>

                </x-ui.frame>
            </x-polling>
        @empty
            <p>サーバーが登録されていません</p>
        @endforelse

    </div>
</x-layouts.app>
