<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasUlids;

    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'avatar',
        'bio',
        'github_username',
    ];

    // ================================================================
    // リレーション
    // ================================================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ================================================================
    // 画像
    // ================================================================

    public function url(): ?string
    {
        return $this->avatar
            ? route('profile.file', $this)
            : null;
    }
}
