@props([
    'name' => 'image',
    'label' => '画像',
    'preview' => null,
])

<div class="flex flex-col"
    x-data="{
        initial: @js($preview),
        selected: null,
        fileName: '',

        select(event) {
            this.clearPreview();

            const file = event.target.files[0];

            if (file) {
                this.selected = URL.createObjectURL(file);
                this.fileName = file.name;
            }
        },

        clearPreview() {
            if (this.selected) {
                URL.revokeObjectURL(this.selected);
            }

            this.selected = null;
            this.fileName = '';
        }
    }">

    <label class="text-sm text-primary-soft">
        {{ $label }}
    </label>

    <input
        type="file"
        id="{{ $name }}"
        name="{{ $name }}"
        accept="image/jpeg,image/png,image/webp,image/gif"
        x-ref="input"
        @change="select($event)"
        {{ $attributes->class('peer sr-only') }}
    />

    {{-- 画像選択エリア --}}
    <label for="{{ $name }}"
        class="flex flex-col items-center justify-center
            border  border-border rounded-lg
            aspect-video overflow-hidden cursor-pointer
            peer-focus-visible:ring-2 peer-focus-visible:ring-accent">

        <template x-if="selected || initial">
            <img
                :src="selected || initial"
                class="w-full h-full object-contain"
                alt="画像プレビュー"
            />
        </template>

        <div x-show="!selected && !initial"
            class="flex flex-col items-center gap-2 text-primary-soft">
            <x-lucide-image-up class="size-10" />
            <span class="text-sm">画像を選択</span>
        </div>
    </label>

    <div x-show="selected" class="flex items-center justify-between gap-2">
        <span class="text-sm truncate" x-text="fileName"></span>

        <button type="button"
            class="text-danger shrink-0"
            @click="$refs.input.value = ''; clearPreview()">
            <x-lucide-x class="size-5" />
        </button>
    </div>

    @error($name)
        <p class="text-sm text-danger">{{ $message }}</p>
    @enderror

</div>