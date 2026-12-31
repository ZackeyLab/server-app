<x-layouts.app title="ユーザー詳細">

{{-- ======================================== --}}
{{-- Top --}}
{{-- ======================================== --}}
<x-slot:top>
    <a href="{{ route('users.index') }}" 
        class="flex justify-center items-center gap-2 text-primary-soft mr-auto">
        <x-lucide-chevron-left class="size-4" />
        <p>一覧に戻る</p>
    </a>
    <x-ui.title title="ユーザー詳細" icon="user-round" size="lg"/>

</x-slot>
{{-- ======================================== --}}
{{-- Side --}}
{{-- ======================================== --}}
<x-slot:side>

    <!-- 更新操作 -->
    <x-ui.frame mobile>
        <x-ui.title title="ユーザー情報" size="md" icon="info" />

        @can('update', $user)
            <form action="{{ route('users.update', $user) }}" 
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('更新してもよろしいですか？')"
            >
                @csrf
                @method('PUT')
                <x-form.input
                    name="name"
                    label="名前"
                    :value="$user->name"
                />
                <x-form.input
                    name="email"
                    label="メールアドレス"
                    :value="$user->email"
                />
                <x-form.input
                    name="password"
                    label="新しいパスワード"
                    type="password"
                    autocomplete="new-password"
                    placeholder="変更する場合のみ入力"
                />
                <x-form.input
                    name="password_confirmation"
                    label="パスワード確認"
                    type="password"
                    autocomplete="new-password"
                />
                <x-form.button variant="primary">更新する</x-form.button>
            </form>
        @else
            <x-ui.content title="名前">
                {{ $user->name }}
            </x-ui.content>
            <x-ui.content title="メールアドレス">
                {{ $user->email }}
            </x-ui.content>
        @endcan

        <x-ui.divider />
        {{-- 基本情報 --}}
        <div class="grid grid-cols-1 @wide:grid-cols-2 gap-2">
            <x-ui.content title="作成日時">
                {{ $user->created_at->format('Y/m/d H:i') }}
            </x-ui.content>
            <x-ui.content title="更新日時">
                {{ $user->updated_at->format('Y/m/d H:i') }}
            </x-ui.content>
        </div>

    </x-ui.frame>

    <!-- ログアウト -->
    @if (auth()->id() === $user->id)
        <x-ui.frame mobile>
            <x-ui.title title="ログアウト" size="md" icon="log-out"/>
            <form action="{{ route('logout') }}" method="POST" class="flex flex-col gap-2">
                @csrf
                <x-form.button>ログアウト</x-form.button>
            </form>
        </x-ui.frame>
    @endif


    <!-- 削除操作 -->
    @can('delete', $user)
        <x-ui.frame mobile>
            <x-ui.title title="ユーザーの削除" size="md" icon="trash"/>
            <form action="{{ route('users.destroy', $user) }}"
                method="POST"
                class="flex flex-col gap-2"
                onsubmit="return confirm('削除してもよろしいですか？')"
            >
                @csrf
                @method('DELETE')
                <x-form.button variant="danger">削除する</x-form.button>
            </form>
            <p class="text-sm text-primary-soft">削除すると元に戻せません。</p>
        </x-ui.frame>
    @endcan

</x-slot>
{{-- ======================================== --}}
{{-- Main --}}
{{-- ======================================== --}}

<x-ui.frame mobile>
    <x-ui.title title="プロフィール設定" size="md" icon="user" />

    @can('update', $user)
        <form
            method="POST"
            action="{{ route('profile.update', $user) }}"
            enctype="multipart/form-data"
            class="flex flex-col gap-2"
        >
            @csrf
            @method('PATCH')

            <x-form.image
                name="avatar"
                label="プロフィール画像"
                :preview="$profile->url()"
            />

            <x-form.input
                name="bio"
                label="ひとこと"
                :value="old('bio', $profile->bio)"
                maxlength="200"
            />

            <x-form.input
                name="github_username"
                label="GitHubアカウント"
                :value="old('github_username', $profile->github_username)"
                placeholder="username"
            />

            <x-ui.button type="submit">
                保存
            </x-ui.button>
        </form>
    @else
        <div class="flex flex-col gap-2">
            <div class="flex flex-col gap-1">
                <p class="text-sm text-primary-soft">
                    プロフィール画像
                </p>

                @if ($profile->url())
                    <img
                        src="{{ $profile->url() }}"
                        alt="{{ $user->name }}"
                        class="size-32 object-cover rounded-full border border-border"
                    >
                @else
                    <x-lucide-circle-user-round class="size-32" />
                @endif
            </div>

            <x-ui.content title="ひとこと">
                {{ $profile->bio ?: '未設定' }}
            </x-ui.content>

            <x-ui.content title="GitHubアカウント">
                {{ $profile->github_username ?: '未設定' }}
            </x-ui.content>
        </div>
    @endcan
</x-ui.frame>

{{-- ======================================== --}}
{{-- ここまで --}}
{{-- ======================================== --}}
</x-layouts.app>
