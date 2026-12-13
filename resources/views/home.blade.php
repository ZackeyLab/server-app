<x-layouts.app title="ホーム">
<div class="max-w-lg mx-auto flex flex-col gap-4">

    <!-- 上部セクション（タイトル＋新規作成ボタン） -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-slate-600">サーバー稼働状況</h1>
        <x-form.button
            type="button"
            color="secondary"
            :href="route('servers.index')"
        >
            サーバー一覧
        </x-form.button>
    </div>

    <!-- サーバー一覧 -->
    <div
        x-data="{
            timer: null,
            updating: false,

            init() {
                this.timer = setInterval(() => this.refresh(), 1000);
            },

            destroy() {
                clearInterval(this.timer);
            },

            async refresh() {
                if (this.updating) return;

                this.updating = true;

                try {
                    const response = await fetch('?partial=1', {
                        cache: 'no-store'
                    });

                    if (response.ok && !response.redirected) {
                        this.$refs.resources.innerHTML = await response.text();
                    }
                } catch (error) {
                    console.error(error);
                } finally {
                    this.updating = false;
                }
            }
        }"
    >
        <div x-ref="resources" class="flex flex-col gap-4">
            @include('partials.server-resources')
        </div>
    </div>




</div>
</x-layouts.app>