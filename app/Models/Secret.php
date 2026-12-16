<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Model;

/** @property int $use_count */
class Secret extends Model
{
    use HasVersion4Uuids;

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
}
