<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Profile\UpdateRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\Profile;
use App\Models\User;

class ProfileController extends Controller
{
    public function update(UpdateRequest $request ,User $user): RedirectResponse
    {
        Gate::authorize('update', $user);
        
        $validated = $request->validated();

        $profile = $user->profile()->firstOrNew();
        $oldPath = $profile->avatar;

        unset($validated['avatar']);

        // 新しい画像を保存
        if ($request->hasFile('avatar')) {
            $newPath = $request->file('avatar')->store('avatars');

            if ($newPath === false) {
                return back()->with('error', '画像の保存に失敗しました。');
            }

            $validated['avatar'] = $newPath;
        }

        // プロフィールを更新
        $profile->fill($validated)->save();

        // 古い画像を削除
        if ($request->hasFile('avatar') && $oldPath) {
            Storage::delete($oldPath);
        }

        return back()->with('success', 'プロフィールを更新しました。');
    }


    public function file(Profile $profile)
    {
        abort_unless($profile->avatar, 404);
        abort_unless(Storage::exists($profile->avatar), 404);

        return Storage::response($profile->avatar);
    }
}
