<?php

namespace App\Traits\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Ramsey\Uuid\UuidInterface;

/**
 * @property string $uuid
 *
 * @mixin Model
 */
trait HasUUID
{
    public static function bootHasUuid(): void
    {
        static::creating(
            static fn (Model $model): UuidInterface => $model->uuid = Str::uuid(),
        );
    }
}
