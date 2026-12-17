<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/** @property int $use_count */
class Secret extends Model
{
    use HasVersion4Uuids, MassPrunable;

    protected $fillable = [
        'ciphertext',
        'iv',
        'max_uses',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function prunable(): EloquentBuilder
    {
        return static::query()->where('expires_at', '<=', now());
    }
}
