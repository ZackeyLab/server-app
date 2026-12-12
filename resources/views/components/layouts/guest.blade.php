@props([
    'title' => config('app.name'),
])

<x-layouts.app :title="$title">
    <main class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>
</x-layouts.app>