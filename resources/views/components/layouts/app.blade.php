<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-dvh flex flex-col bg-primary-bg text-primary">

    <x-layouts.header />

    <main class="w-full max-w-7xl mx-auto flex-1 flex flex-col mobile:p-4 mobile:gap-4">

        <x-layouts.alert />

        @isset($top)
            <div class="w-full flex flex-col gap-2 p-4 mobile:p-0">
                {{ $top }}
            </div>
        @endisset

        <div class="w-full flex flex-col-reverse wide:flex-row gap-4 items-start">

            {{-- Main --}}
            <div class="@container w-full flex-1 min-w-0 flex flex-col mobile:gap-2">
                {{ $slot }}
            </div>

            {{-- Side --}}
            @isset($side)
                <aside class="@container
                    w-full wide:w-xs shrink-0 flex flex-col mobile:gap-2
                    wide:sticky wide:top-20 wide:self-start
                ">
                    {{ $side }}
                </aside>
            @endisset

        </div>

    </main>

    <x-layouts.footer />

    {{-- モバイルナビ --}}
    <div class="w-full h-20 shrink-0 mobile:hidden">
        <x-layouts.nav class="fixed inset-x-0 bottom-0 z-30 h-20 flex  bg-primary-soft p-2" />
    </div>
    
</body>

</html>
