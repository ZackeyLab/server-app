<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    // 一覧
    public function viewAny(User $user): bool
    {
        return true;
    }

    // 詳細
    public function view(User $user, User $model): bool
    {
        return true;
    }

    // 登録：管理者のみ
    public function store(User $user): bool
    {
        return $user->is_admin;
    }

    // 更新：管理者または本人
    public function update(User $user, User $model): bool
    {
        return $user->is_admin || $user->id === $model->id;
    }

    // 削除：管理者のみ
    public function delete(User $user, User $model): bool
    {
        return $user->is_admin && $user->id !== $model->id;
    }
}
