<x-layouts.app title="サーバー一覧">
    
{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>

    <x-ui.title title="サーバー一覧" icon="server" size="lg"/>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 登録操作 -->

    <x-ui.frame mobile>
        <x-ui.title title="サーバーの登録" size="md" icon="plus" />
        <form action="{{ route('servers.store') }}"
            method="POST"
            class="flex flex-col gap-2"
            onsubmit="return confirm('登録してもよろしいですか？')"
        >
            @csrf
            <x-form.input name="name" label="名前" />
            <x-form.input name="host" label="ホスト" value="127.0.0.1" />
            <x-form.input name="port" label="ポート" type="number" value="9000" />
            <x-form.button variant="primary">登録する</x-form.button>
        </form>
    </x-ui.frame>

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile variant="secondary" type="fill">

    <x-ui.title title="ページネーション" size="md">
        全 {{ $servers->total() }} 件
    </x-ui.title>
    
</x-ui.frame>

<div class="grid grid-cols-1 @wide:grid-cols-2 mobile:gap-2">

    @forelse ($servers as $server)

        @php
            $status = $statuses[$server->id] ?? false;
        @endphp

        <x-ui.frame mobile>
            <!-- サーバー名 -->
            <x-ui.title title="{{ $server->name }}" size="md" >
                <a href="{{ route('servers.show', $server) }}">
                    <x-lucide-chevron-right class="size-6" />
                </a>
            </x-ui.title>
            <!-- 接続情報 -->
            <div class="flex items-center justify-between gap-2">
                <span class="text-primary">{{ $server->host }}:{{ $server->port }}</span>
                <div
                    x-data="polling('{{ route('servers.health', $server) }}')"
                    class="flex items-center gap-2"
                >
                    <div x-show="loading" class="flex items-center gap-2">
                        <p>確認中</p>
                        <x-lucide-loader-circle class="size-4 animate-spin" />
                    </div>

                    <div
                        x-show="!loading && !error && data?.status"
                        x-cloak
                        class="flex items-center gap-2 text-safe"
                    >
                        <p>接続中</p>
                        <x-lucide-wifi class="size-4" />
                    </div>

                    <div
                        x-show="!loading && (error || !data?.status)"
                        x-cloak
                        class="flex items-center gap-2 text-danger"
                    >
                        <p>接続不明</p>
                        <x-lucide-wifi-off class="size-4" />
                    </div>
                </div>
            </div>
        </x-ui.frame>

    @empty
        <div class="w-full p-4">
            <p>サーバーが存在しません。新しく登録してください。</p>
        </div>
    @endforelse

</div>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>