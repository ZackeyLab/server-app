<?php

namespace App\Http\Requests\Server;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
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
            'name' => ['required', 'string', 'max:50'],
            'host' => ['required', 'string', 'regex:/^[a-zA-Z0-9.-]+$/', 'max:50'],
            'port' => ['required', 'integer', 'min:1', 'max:65535',
                Rule::unique('servers', 'port')
                    ->where('host', $this->input('host'))
                    ->ignore($this->route('server')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'サーバー名は必須です。',
            'name.string' => 'サーバー名は文字列である必要があります。',
            'name.max' => 'サーバー名は50文字以内で入力してください。',
            'host.required' => 'ホストは必須です。',
            'host.string' => 'ホストは文字列である必要があります。',
            'host.ipv4' => 'ホストは有効なIPv4アドレスである必要があります。',
            'host.regex' => 'ホストはIPアドレスまたはホスト名の形式で入力してください。',
            'host.max' => 'ホストは50文字以内で入力してください。',
            'port.required' => 'ポートは必須です。',
            'port.integer' => 'ポートは整数である必要があります。',
            'port.min' => 'ポートは1以上である必要があります。',
            'port.max' => 'ポートは65535以下である必要があります。',
            'port.unique' => '指定されたホストとポートの組み合わせは既に存在します。',
        ];
    }
}
