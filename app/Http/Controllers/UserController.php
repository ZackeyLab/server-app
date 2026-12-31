<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UpdateRequest;
use App\Http\Requests\User\StoreRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);
        $profile = $user->profile()->firstOrNew();
        return view('users.show', compact('user', 'profile'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        Gate::authorize('store', User::class);

        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $user = User::create($validated);
            $user->profile()->create();
            return $user;
        });

        return redirect()->route('users.show', $user)
            ->with('success', 'ユーザーを作成しました。');
    }

    public function update(UpdateRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validated();

        // パスワードが未入力の場合は更新対象から除外
        if (!$request->filled('password')) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.show', $user)
            ->with('success', 'ユーザー情報を更新しました。');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'ユーザーを削除しました。');
    }
}
