<x-layouts.app title="サーバー作成">
<div class="max-w-lg mx-auto flex flex-col gap-4">

    <!-- 一覧に戻るリンク -->
    <a href="{{ route('servers.index') }}" class="flex items-center gap-2">
        <x-lucide-undo-2 class="size-4 text-slate-600" />
        <p class="text-slate-600 text-sm">一覧に戻る</p>
    </a>
        
    <!-- タイトル -->
    <h1 class="text-2xl font-bold text-slate-600">サーバー新規登録</h1>

    <form action="{{ route('servers.store') }}" method="POST" class="flex flex-col gap-4">
        @csrf

        <div class="p-4 flex flex-col gap-4 bg-white border border-slate-300 rounded-lg">

            <x-form.input
                name="name"
                label="サーバー名"
                type="text"
            />

            <x-form.input
                name="host"
                label="ホスト"
                type="text"
            />

            <x-form.input
                name="port"
                label="ポート"
                type="number"
                value="9000"
            />

        </div>
        <div class="flex gap-4">
            <x-form.button class="w-full" type="submit">
                作成
            </x-form.button>
        </div>

    </form>

</div>
</x-layouts.app>