@props([
    'name' => 'media_id',
    'label' => '画像',
    'items',
    'value' => null,
])

@php
    $options = $items->map(fn ($media) => [
        'id' => $media->id,
        'name' => $media->name,
        'url' => $media->url(),
    ])->values();
@endphp

<div class="flex flex-col min-w-0"
    x-data="{
        items: @js($options),
        selectedId: @js(old($name, $value) ?? ''),

        get selected() {
            return this.items.find(item => item.id === this.selectedId);
        }
    }">

    <label class="text-sm text-primary-soft">{{ $label }}</label>

    <input type="hidden" name="{{ $name }}" :value="selectedId">

    {{-- 選択中の画像 --}}
    <button
        type="button"
        @click="$refs.dialog.showModal()"
        class="w-full aspect-video rounded-lg border border-border
            bg-primary-bg overflow-hidden"
    >
        <template x-if="selected">
            <img
                :src="selected.url"
                :alt="selected.name"
                class="w-full h-full object-cover"
            />
        </template>

        <div x-show="!selected"
            class="flex flex-col items-center justify-center gap-2">
            <x-lucide-images class="size-8" />
            <span class="text-sm">画像を選択</span>
        </div>
    </button>

    {{-- 選択解除 --}}
    <div x-show="selected"
        class="flex items-center justify-between gap-2">

        <span class="text-sm truncate" x-text="selected?.name"></span>

        <button type="button"
            @click="selectedId = ''"
            class="text-danger shrink-0">
            <x-lucide-x class="size-5" />
        </button>
    </div>

    {{-- 選択モーダル --}}
    <dialog
        x-ref="dialog"
        class="fixed inset-0 m-auto w-11/12 max-w-4xl
            max-h-[85dvh] overflow-y-auto
            p-4 rounded-lg border border-border
            bg-surface text-primary backdrop:bg-black/50"
    >
        <div class="flex flex-col gap-4">

            <x-ui.title title="画像を選択" size="md" icon="images">
                <button type="button" @click="$refs.dialog.close()">
                    <x-lucide-x class="size-6" />
                </button>
            </x-ui.title>

            <div class="grid grid-cols-2 mobile:grid-cols-3
                wide:grid-cols-4 gap-2">

                <template x-for="item in items" :key="item.id">
                    <button
                        type="button"
                        @click="
                            selectedId = item.id;
                            $refs.dialog.close();
                        "
                        class="flex flex-col gap-2 p-2 rounded-lg
                            border min-w-0"
                        :class="selectedId === item.id
                            ? 'border-accent bg-accent-bg'
                            : 'border-border'"
                    >
                        <div class="w-full aspect-video overflow-hidden
                            bg-primary-bg rounded-md">
                            <img
                                :src="item.url"
                                :alt="item.name"
                                loading="lazy"
                                class="w-full h-full object-contain"
                            />
                        </div>

                        <span class="text-sm truncate w-full"
                            x-text="item.name">
                        </span>
                    </button>
                </template>

            </div>

            <p x-show="items.length === 0"
                class="text-sm text-primary-soft">
                画像が登録されていません。
            </p>

        </div>
    </dialog>

    @error($name)
        <p class="text-sm text-danger">{{ $message }}</p>
    @enderror

</div>