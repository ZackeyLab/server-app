<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 | {{ config('app.name') }}</title>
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
        
        <!-- 403 エラーメッセージ -->
        <div class="w-full bg-surface rounded-xl border border-border p-8 flex flex-col items-center gap-4">
            <h2 class="text-4xl font-bold text-primary">
                403
            </h2>
            <p class="text-md text-primary">
                このページを表示する権限がありません。
            </p>
            <x-ui.button href="{{ route('home') }}">
                ホームに戻る
            </x-ui.button>
        </div>

        <!-- フッター -->
        <div class="flex flex-col items-center justify-center">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="{{ config('app.name') }}"
                class="w-auto h-16 object-contain"
            >

            <p class="text-sm text-primary">
                © {{ now()->year }} {{ config('app.name') }}
            </p>
        </div>

        
    </main>

</body>

</html>