<x-layouts.app title="サーバー編集">
<div class="max-w-lg mx-auto flex flex-col gap-4">

    <!-- 詳細に戻るリンク -->
    <a href="{{ route('servers.show', $server) }}" class="flex items-center gap-2">
        <x-lucide-undo-2 class="size-4 text-slate-600" />
        <p class="text-slate-600 text-sm">詳細に戻る</p>
    </a>

    <!-- タイトル -->
    <h1 class="text-2xl font-bold text-slate-600">サーバー編集</h1>

    <form action="{{ route('servers.update', $server) }}" method="POST" class="flex flex-col gap-4">
        @csrf
        @method('PUT')

        <div class="p-4 flex flex-col gap-4 bg-white border border-slate-300 rounded-lg">

            <x-form.input
                name="name"
                label="サーバー名"
                type="text"
                value="{{ old('name', $server->name) }}"
            />

            <x-form.input
                name="host"
                label="ホスト"
                type="text"
                value="{{ old('host', $server->host) }}"
            />

            <x-form.input
                name="port"
                label="ポート"
                type="number"
                value="{{ old('port', $server->port) }}"
            />

        </div>
        <div class="flex gap-4">
            <x-form.button
                class="w-full"
                type="button"
                color="secondary"
                :href="route('servers.show', $server)"
            >
                キャンセル
            </x-form.button>
            <x-form.button class="w-full" type="submit">
                更新
            </x-form.button>
        </div>

    </form>



</div>
</x-layouts.app>