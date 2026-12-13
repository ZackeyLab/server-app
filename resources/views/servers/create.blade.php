<x-layouts.app title="サーバー作成">
<div class="max-w-lg mx-auto flex flex-col gap-4">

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
            <x-form.button class="w-full" type="button" color="secondary" onclick="location.href='{{ route('servers.index') }}'">
                キャンセル
            </x-form.button>
            <x-form.button class="w-full" type="submit">
                作成
            </x-form.button>
        </div>

    </form>

</div>
</x-layouts.app>