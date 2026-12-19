<header class="sticky top-0 z-1000 bg-surface text-primary border-b border-border p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between">

        {{-- ロゴ --}}
        <a href="{{ url('/') }}" class="flex gap-2 items-center justify-center">
            <img
                src="{{ asset('images/icon.png') }}?v=2"
                alt="{{ config('app.name') }}"
                class="size-8 object-contain"
            >
            <p class="text-xl font-bold">
                {{ config('app.name') }}
            </p>
        </a>

        {{-- ユーザー情報 --}}
        <div class="flex items-center gap-4">
            @auth
                <div class="flex items-center gap-1">
                    <x-lucide-circle-user-round class="size-4" />
                    <p>{{ auth()->user()->name }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button variant="secondary" type="submit" aria-label="ログアウト">
                        <x-lucide-log-out class="size-6" />
                    </x-ui.button>
                </form>
            @else
                <x-ui.button variant="primary" :href="route('login')" aria-label="ログイン">
                    <x-lucide-log-in class="size-6" />
                </x-ui.button>
            @endauth
        </div>

    </div>
</header>