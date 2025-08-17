<?php

namespace App\Traits\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property bool $is_active
 *
 * @method static Builder|static active()
 * @method static Builder|static inactive()
 * @method static |$this activate()
 * @method static |$this deactivate()
 * @method static |$this toggleActive()
 *
 * @mixin Model
 */
trait HasActiveStatus
{
    public function initializeHasActive(): void
    {
        $this->mergeFillable(['is_active']);
        $this->mergeCasts(['is_active' => 'boolean']);
    }

    #[Scope]
    public function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    public function inactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    public function activate(): static
    {
        $this->update(['is_active' => true]);

        return $this;
    }

    public function deactivate(): static
    {
        $this->update(['is_active' => false]);

        return $this;
    }

    public function toggleActive(): static
    {
        $this->update(['is_active' => ! $this->is_active]);

        return $this;
    }
}
