<x-layouts.app title="サーバー編集">

<!-- 詳細に戻るリンク -->
<a href="{{ route('servers.show', $server) }}" class="flex items-center gap-2">
    <x-lucide-undo-2 class="size-4 text-slate-600" />
    <p class="text-slate-600 text-sm">詳細に戻る</p>
</a>

<!-- タイトル -->
<x-ui.title title="サーバー編集" icon="server" size="lg"/>

<div class="w-full max-w-lg mx-auto flex flex-col gap-2">
    <form action="{{ route('servers.update', $server) }}" method="POST" class="flex flex-col gap-2">
        @csrf
        @method('PUT')

        <x-ui.frame>
            <x-form.input
                name="name"
                label="サーバー名"
                type="text"
                value="{{ old('name', $server->name) }}"
            />
            <x-ui.divider line="none" />
            <x-form.input
                name="host"
                label="ホスト"
                type="text"
                value="{{ old('host', $server->host) }}"
            />
            <x-ui.divider line="none" />
            <x-form.input
                name="port"
                label="ポート"
                type="number"
                value="{{ old('port', $server->port) }}"
            />
        </x-ui.frame>

        <div class="flex justify-end">
            <x-ui.button
                variant="primary"
                size="lg"
                type="submit"
            >
                登録更新
            </x-ui.button>
        </div>

    </form>
</div>

</x-layouts.app>