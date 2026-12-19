<footer class="sticky bottom-0 z-1000 bg-slate-300 border-t border-gray-300 p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between">

        {{-- ロゴ --}}
        <div>
            <img
                src="{{ asset('images/logo.png') }}"
                alt="{{ config('app.name') }}"
                class="w-auto h-10 object-contain"
            >
        </div>

        {{-- ナビゲーションリンク --}}
        <div class="flex gap-8 items-center">

            <a href="{{ route('home') }}">
                <div class="flex flex-col items-center">
                    <x-lucide-gauge class="size-8 text-slate-600" />
                    <p class="text-slate-600 text-xs font-bold">ホーム  </p>
                </div>
            </a>
            <a href="{{ route('container.index') }}">
                <div class="flex flex-col items-center">
                    <x-lucide-container class="size-8 text-slate-600" />
                    <p class="text-slate-600 text-xs font-bold">コンテナ</p>
                </div>
            </a>
            <a href="{{ route('servers.index') }}">
                <div class="flex flex-col items-center">
                    <x-lucide-server class="size-8 text-slate-600" />
                    <p class="text-slate-600 text-xs font-bold">サーバー</p>
                </div>
            </a>
        </div>

    </div>
</footer>
