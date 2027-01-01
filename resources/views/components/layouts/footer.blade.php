<footer class="text-primary bg-primary-bg p-4">
    <div class="w-full max-w-7xl mx-auto flex items-center justify-between gap-2">

        {{-- ロゴ --}}
        <img
            src="{{ asset('images/logo.png') }}"
            alt="{{ config('app.name') }}"
            class="w-auto h-8 mobile:h-10 object-contain"
        >

        {{-- コピーライト --}}
        <span class="text-sm text-primary-soft">
            &copy; {{ now()->year }} ZackeyLab
        </span>

    </div>
</footer>
