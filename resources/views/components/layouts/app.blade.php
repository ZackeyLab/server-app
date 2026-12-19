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

    <main class="w-full max-w-7xl mx-auto p-4 flex-1 flex flex-col gap-4">
        <x-layouts.alert />
        {{ $slot }}
    </main>

    <x-layouts.footer />

</body>

</html>