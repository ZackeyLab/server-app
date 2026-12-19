<x-layouts.app title="サーバー作成">

<!-- 一覧に戻るリンク -->
<a href="{{ route('servers.index') }}" class="flex items-center gap-2">
    <x-lucide-undo-2 class="size-4 text-slate-600" />
    <p class="text-slate-600 text-sm">一覧に戻る</p>
</a>
    
<!-- タイトル -->
<x-ui.title title="サーバー新規登録" icon="server" size="lg"/>

<div class="w-full max-w-lg mx-auto flex flex-col gap-2">
    <form action="{{ route('servers.store') }}" method="POST" class="flex flex-col gap-2">
        @csrf

        <x-ui.frame>
            <x-form.input
                name="name"
                label="サーバー名"
                type="text"
            />
            <x-ui.divider line="none" />
            <x-form.input
                name="host"
                label="ホスト"
                type="text"
            />
            <x-ui.divider line="none" />
            <x-form.input
                name="port"
                label="ポート"
                type="number"
                value="9000"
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