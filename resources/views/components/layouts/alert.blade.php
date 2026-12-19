<div class="fixed top-20 right-4 z-100 flex flex-col items-end gap-2 max-w-[calc(100%-2rem)]">

    @if ($errors->any())
        <x-ui.frame
            variant="danger"
            type="line"
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            role="alert"
            class="w-fit max-w-full text-sm shadow-md"
        >
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </x-ui.frame>
    @endif

    @if (session('success'))
        <x-ui.frame
            variant="safe"
            type="line"
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 5000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            role="status"
            class="w-fit max-w-full text-sm shadow-md"
        >
            {{ session('success') }}
        </x-ui.frame>
    @endif

</div>