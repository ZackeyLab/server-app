<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-dvh bg-primary-bg flex items-center justify-center px-4">

    <main class="w-full max-w-sm flex flex-col items-center gap-8">

        <!-- ロゴとアプリ名 -->
        <div class="flex flex-col items-center justify-center">
            <img
                src="{{ asset('images/icon.png') }}"
                alt="{{ config('app.name') }}"
                class="w-32 h-32 object-contain"
            >

            <h1 class="text-4xl font-bold text-primary">
                {{ config('app.name') }}
            </h1>
        </div>
        
        <!-- ログインフォーム -->
        <div class="w-full bg-white rounded-xl border border-border p-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="flex flex-col gap-4">
                    <x-form.input
                        name="email"
                        label="メールアドレス"
                        type="email"
                        autocomplete="email"
                    />
                    <x-form.input
                        name="password"
                        label="パスワード"
                        type="password"
                        autocomplete="password"
                    />
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="size-4 accent-primary-soft"
                            @checked(old('remember'))
                        />
                        <span class="text-sm">ログイン状態を保持する</span>
                    </label>
                    <x-form.button>
                        ログイン
                    </x-form.button>
                </div>
            </form>
        </div>

        <!-- フッター -->
        <div class="flex flex-col items-center justify-center">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="{{ config('app.name') }}"
                class="w-auto h-16 object-contain"
            >

            <p class="text-sm text-primary">
                © 2026 {{ config('app.name') }}
            </p>
        </div>

        
    </main>

</body>

</html>