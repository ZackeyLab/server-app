<div class="fixed top-20 right-4 z-100 flex flex-col items-end gap-2 max-w-[calc(100%-2rem)]">

    @if ($errors->any())
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            role="alert"
            class="w-fit max-w-full px-4 py-2 rounded-lg border border-red-600 bg-red-50 text-red-600 text-sm shadow-md"
        >
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            role="status"
            class="w-fit max-w-full px-4 py-2 rounded-lg border border-green-600 bg-green-50 text-green-600 text-sm shadow-md"
        >
            {{ session('success') }}
        </div>
    @endif

</div>