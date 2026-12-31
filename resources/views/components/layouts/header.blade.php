<header class="sticky top-0 z-1000 bg-surface text-primary border-b border-border p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-2">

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

        
        <div class="flex items-center">

            {{-- ナビゲーション --}}
            <x-layouts.nav class="hidden mobile:flex border-r border-border pr-4 mr-4" />

            {{-- ユーザー情報 --}}
            @auth
                @php
                    $user = auth()->user();
                    $profile = $user->profile;
                @endphp
                <div x-data="{ open: false }" class="relative">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex items-center"
                    >
                        @if ($profile?->url())
                            <img
                                src="{{ $profile->url() }}"
                                alt="{{ $user->name }}"
                                class="size-8 object-cover rounded-full border border-border"
                            >
                        @else
                            <x-lucide-circle-user-round class="size-8" />
                        @endif
                    </button>
                    <div
                        x-show="open"
                        x-cloak
                        @click.outside="open = false"
                        class="absolute right-0 top-full z-50 min-w-48 variant-surface-fill rounded-lg flex flex-col gap-2 px-4 py-2"
                    >
                        <p>{{ $user->name }}</p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button
                                type="submit"
                                class="w-full flex justify-center items-center gap-2 px-3 py-1 variant-primary-fill rounded-lg"
                            >
                                <x-lucide-log-out class="size-4" />
                                ログアウト
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <x-ui.button :href="route('login')" variant="surface">
                    ログイン
                </x-ui.button>
            @endauth
        </div>

    </div>
</header>
