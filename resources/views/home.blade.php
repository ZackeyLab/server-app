<x-layouts.app title="ホーム">
    <div x-data="dashboard" class="max-w-lg mx-auto flex flex-col gap-4">

        <!-- 上部セクション -->
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-slate-600">
                サーバー稼働状況
            </h1>
        </div>

        <!-- サーバー一覧 -->
        <template
            x-for="server in servers.filter(item => item.status)"
            :key="server.id"
        >
            <div class="p-4 flex flex-col gap-4 bg-white border border-slate-300 rounded-lg">

                <!-- サーバー名 + 稼働時間 -->
                <div class="flex justify-between border-b border-slate-300 pb-2">
                    <div class="flex items-center gap-2">
                        <x-lucide-server class="size-6 text-slate-600" />
                        <p class="font-bold text-xl" x-text="server.name"></p>
                    </div>

                    <div class="flex items-center gap-1">
                        <x-lucide-clock class="size-4 text-slate-600" />
                        <p
                            class="text-sm text-slate-600"
                            x-text="uptime(server.status.system.uptime)"
                        ></p>
                    </div>
                </div>

                <!-- CPU・メモリ -->
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between text-sm">
                        <p class="text-blue-500">CPU</p>
                        <p class="text-green-500">メモリ</p>
                    </div>

                    <x-line-chart
                        history="server.history"
                        first="cpu"
                        second="memory"
                        :max="100"
                    />
                </div>

                <!-- ディスク -->
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between text-sm">
                        <p class="text-blue-500">読み込み</p>
                        <p class="text-green-500">書き込み</p>
                    </div>

                    <x-line-chart
                        history="server.history"
                        first="read"
                        second="write"
                        :min="1000000"
                    />
                </div>

                <!-- ネットワーク -->
                <div class="flex flex-col gap-1">
                    <div class="flex justify-between text-sm">
                        <p class="text-blue-500">ダウンロード</p>
                        <p class="text-green-500">アップロード</p>
                    </div>

                    <x-line-chart
                        history="server.history"
                        first="download"
                        second="upload"
                        :min="1250000"
                    />
                </div>

                <!-- ストレージ使用率 -->
                <div class="p-2 flex flex-col gap-2 border border-slate-300 rounded-lg">
                    <div class="flex items-end justify-between">
                        <p class="text-sm">ストレージ使用率</p>

                        <p
                            class="text-sm font-bold"
                            x-text="formatBytes(server.status.storage.used)
                                + ' / '
                                + formatBytes(server.status.storage.total)"
                        ></p>
                    </div>

                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                        <div
                            class="h-full bg-blue-500 rounded-full"
                            x-bind:style="{
                                width: usage(server.status.storage) + '%'
                            }"
                        ></div>
                    </div>
                </div>

            </div>
        </template>

        <!-- 未接続 -->
        <p
            x-show="!servers.some(server => server.status)"
            class="text-slate-600"
        >
            接続可能なサーバーがありません
        </p>

    </div>

    <!-- test -->
    <div class="variant-primary-fill">
        test
    </div>

</x-layouts.app>
