<x-layouts.app title="サーバー詳細">

{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>
    <a href="{{ route('servers.index') }}"
        class="flex justify-center items-center gap-2 text-primary-soft mr-auto">
        <x-lucide-chevron-left class="size-4" />
        <p>一覧に戻る</p>
    </a>
    <x-ui.title title="サーバー詳細" icon="server" size="lg"/>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 更新操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="サーバー情報" size="md" icon="info" />
        <form action="{{ route('servers.update', $server) }}"
            method="POST"
            class="flex flex-col gap-2"
            onsubmit="return confirm('更新してもよろしいですか？')"
        >
            @csrf
            @method('PUT')
            <x-form.input
                name="name"
                label="サーバー名"
                :value="$server->name"
            />
            <x-form.input
                name="host"
                label="ホスト"
                :value="$server->host"
            />
            <x-form.input
                name="port"
                label="ポート"
                type="number"
                :value="$server->port"
            />
            <x-form.button variant="primary">更新する</x-form.button>
        </form>
    </x-ui.frame>

    <!-- サーバー削除操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="サーバーの削除" size="md" icon="trash"/>
        <form action="{{ route('servers.destroy', $server) }}"
            method="POST"
            class="flex flex-col gap-2"
            onsubmit="return confirm('削除してもよろしいですか？')"
        >
            @csrf
            @method('DELETE')
            <x-form.button variant="danger">削除する</x-form.button>
        </form>
        <p class="text-sm text-primary-soft">削除すると元に戻せません。</p>
    </x-ui.frame>

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

{{-- システム --}}
<x-ui.frame mobile x-data="polling('{{ route('servers.system', $server) }}', 0)">
    <x-ui.title title="システム" size="md" icon="monitor" />
    <x-ui.content title="ホスト名">
        <span x-text="data?.system?.hostname ?? '-'"></span>
    </x-ui.content>
    <div class="grid grid-cols-2 @wide:grid-cols-4 gap-2">
        <x-ui.content title="OS">
            <span x-text="data?.system?.os ?? '-'"></span>
        </x-ui.content>
        <x-ui.content title="カーネル">
            <span x-text="data?.system?.kernel ?? '-'"></span>
        </x-ui.content>
        <x-ui.content title="アーキテクチャ">
            <span x-text="data?.system?.architecture ?? '-'"></span>
        </x-ui.content>
    </div>
</x-ui.frame>

{{-- CPU --}}
<x-ui.frame mobile x-data="polling('{{ route('servers.system', $server) }}', 0)">
    <x-ui.title title="CPU" size="md" icon="cpu" />
    <x-ui.content title="モデル">
        <span x-text="data?.cpu?.name ?? '-'"></span>
    </x-ui.content>
    <div class="grid grid-cols-2 @wide:grid-cols-4 gap-2">
        <x-ui.content title="コア数">
            <span x-text="data?.cpu?.cores != null ? data.cpu.cores + ' コア' : '-'"></span>
        </x-ui.content>
        <x-ui.content title="スレッド数">
            <span x-text="data?.cpu?.threads != null ? data.cpu.threads + ' スレッド' : '-'"></span>
        </x-ui.content>
        <x-ui.content title="クロック周波数">
            <span x-text="data?.cpu?.max_frequency != null ? (data.cpu.max_frequency / 1e9).toFixed(2) + ' GHz' : '-'"></span>
        </x-ui.content>
        <x-ui.content title="温度">
            <span x-text="data?.cpu?.temperature != null ? data.cpu.temperature + ' °C' : '-'"></span>
        </x-ui.content>
    </div>

</x-ui.frame>

{{-- メモリ / ストレージ --}}
<x-ui.frame mobile x-data="polling('{{ route('servers.system', $server) }}', 0)">
    <x-ui.title title="メモリ / ストレージ" size="md" icon="database" />

    <div class="grid grid-cols-2 @wide:grid-cols-4 gap-2">
        <x-ui.content title="メモリ容量">
            <span x-text="data?.memory?.total != null ? (data.memory.total / 1024 ** 3).toFixed(2) + ' GiB' : '-'"></span>
        </x-ui.content>
        <x-ui.content title="スワップ容量">
            <span x-text="data?.swap?.total != null  ? (data.swap.total / 1024 ** 3).toFixed(2) + ' GiB' : '-'"></span>
        </x-ui.content>
        <div class="flex flex-col col-span-2">
            <x-ui.content title="ストレージ容量">
                <span x-text="data?.storage?.total != null ?
                    (data.storage.used / 1024 ** 3).toFixed(2) + ' / ' + (data.storage.total / 1024 ** 3).toFixed(2) + ' GiB'
                : '-'"></span>
            </x-ui.content>
            <x-ui.gauge usage="(data?.storage?.used ?? 0) / (data?.storage?.total || 1) * 100" />
        </div>
    </div>

</x-ui.frame>

{{-- コンテナ --}}
<x-ui.frame mobile x-data="polling('{{ route('servers.containers', $server) }}', 0)">
    <x-ui.title title="コンテナ" size="md" icon="container" />

    {{-- 読み込み中 --}}
    <div x-show="loading" class="flex items-center justify-center gap-2 p-4">
        <x-lucide-loader-circle class="size-4 animate-spin" />
        <p>取得中</p>
    </div>
    {{-- 接続エラー --}}
    <p x-show="!loading && error" x-cloak class="text-danger">
        コンテナ情報を取得できませんでした。
    </p>
    {{-- コンテナなし --}}
    <p x-show="!loading && !error && Object.keys(data ?? {}).length === 0" x-cloak>
        コンテナが存在しません。
    </p>

    {{-- プロジェクト一覧 --}}
    <template x-for="(containers, project) in data ?? {}" :key="project">
        <x-ui.frame variant="primary" type="soft">

            {{-- プロジェクト名 --}}
            <p class="font-bold shrink-0 truncate" x-text="project"></p>

            {{-- コンテナ一覧 --}}
            <template x-for="container in containers" :key="container.id">
                <x-ui.frame variant="surface" type="soft">
                    <div class="w-full flex items-center justify-between gap-2">
                         <div class="w-full grid grid-cols-1 @wide:grid-cols-2">
                            <p class="text-sm font-medium truncate" x-text="container.name"></p>
                            <p class="text-sm text-primary-soft truncate" x-text="container.image"></p>
                         </div>
                        <span
                            class="text-sm shrink-0"
                            :class="container.state === 'running'
                                ? 'text-safe' : 'text-primary-soft'"
                            x-text="container.state === 'running' ? '稼働中' : '停止中'"
                        ></span>
                    </div>
                </x-ui.frame>
            </template>

        </x-ui.frame>
    </template>
</x-ui.frame>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
