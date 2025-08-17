<?php

namespace App\Traits\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $sort_order
 *
 * @method static Builder|static ordered()
 * @method static Builder|static orderedDesc()
 *
 * @mixin Model
 */
trait Sortable
{
    public function initializeSortable(): void
    {
        $this->mergeFillable(['sort_order']);
        $this->mergeCasts(['sort_order' => 'integer']);
    }

    public static function bootSortable(): void
    {
        static::creating(static function (Model $model): void {
            if (\is_null($model->sort_order)) {
                $maxOrder = static::max('sort_order') ?? 0;
                $model->sort_order = $maxOrder + 1;
            }
        });
    }

    #[Scope]
    public function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    #[Scope]
    public function orderedDesc(Builder $query): Builder
    {
        return $query->orderByDesc('sort_order');
    }
}
