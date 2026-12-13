<header class="sticky top-0 z-1000 bg-white border-b border-slate-300 p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between">

        {{-- ロゴ --}}
        <a href="{{ url('/') }}"
            class="flex gap-2 items-center justify-center"
        >
            <img
                src="{{ asset('images/icon.png') }}?v=2"
                alt="{{ config('app.name') }}"
                class="w-8 h-8 object-contain"
            >
            <p class="text-slate-600 text-xl font-bold">
                {{ config('app.name') }}
            </p>
        </a>

        {{-- ユーザー情報 --}}
        <div class="flex items-center gap-4">
            @auth
                <p class="text-slate-600 font-medium">
                    {{ auth()->user()->name }}
                </p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-form.button color="secondary" type="submit">
                        ログアウト
                    </x-form.button>
                </form>
            @else
                <x-form.button href="{{ route('login') }}">
                    ログイン
                </x-form.button>
            @endauth
        </div>
        
    </div>
</header>