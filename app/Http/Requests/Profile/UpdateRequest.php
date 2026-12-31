<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bio' => ['nullable', 'string', 'max:200'],
            'github_username' => ['nullable', 'string', 'max:39', 'regex:/^[a-zA-Z0-9-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.image' => 'アバターは画像ファイルである必要があります。',
            'avatar.mimes' => 'アバターはjpg、jpeg、png、webp形式である必要があります。',
            'avatar.max' => 'アバターは2MB以内でアップロードしてください。',
            'bio.string' => '自己紹介は文字列である必要があります。',
            'bio.max' => '自己紹介は200文字以内で入力してください。',
            'github_username.string' => 'GitHubユーザー名は文字列である必要があります。',
            'github_username.max' => 'GitHubユーザー名は39文字以内で入力してください。',
            'github_username.regex' => 'GitHubユーザー名は英数字とハイフンのみで入力してください。',
        ];
    }
}
